<?php
namespace App\Services;

use App\Models\KmeansHasilTahun;
use App\Models\KmeansProses;
use App\Models\KmeansUnitAnalisis;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class KMeansService
{
    /**
     * Kode unit DIBI yang benar-benar terbentuk dari sumber pada eksekusi ini.
     * Mencegah unit lama yang sudah tidak ada di sumber ikut diproses kembali.
     */
    private array $kodeUnitDibiAktif = [];

/**
 * Proses K-Means secara independen untuk setiap tahun.
 * Setiap perhitungan disimpan sebagai versi baru.
 */
    public function proses(string $namaProses): array
    {
        $namaProses = trim($namaProses);

        if ($namaProses === '') {
            throw new RuntimeException(
                'Nama proses K-Means wajib diisi.'
            );
        }

        $this->siapkanUnitAnalisisDibi();

        $dataTahun = $this->ambilData();

        $tahunValid         = [];
        $tahunKurangData    = [];
        $tahunKurangVariasi = [];

        foreach ($dataTahun as $tahun => $data) {
            if (count($data) < 3) {
                $tahunKurangData[] = (int) $tahun;
                continue;
            }

            // Validasi sebelum transaksi agar kegagalan satu tahun
            // tidak baru diketahui setelah proses penyimpanan dimulai.
            $dataNormal          = $this->normalisasi($data);
            $jumlahKombinasiUnik = $this->hitungKombinasiNormalisasiUnik(
                $dataNormal
            );

            if ($jumlahKombinasiUnik < 3) {
                $tahunKurangVariasi[] = (int) $tahun;
                continue;
            }

            $tahunValid[$tahun] = $data;
        }

        if (! empty($tahunKurangVariasi)) {
            throw new RuntimeException(
                'K-Means 3 cluster tidak dapat dijalankan karena tahun berikut '
                . 'memiliki kurang dari 3 kombinasi fitur berbeda setelah '
                . 'normalisasi: ' . implode(', ', $tahunKurangVariasi) . '.'
            );
        }

        if (empty($tahunValid)) {
            $pesan = 'Tidak ada tahun yang memiliki minimal 3 data lengkap.';

            if (! empty($tahunKurangData)) {
                $pesan .= ' Tahun dengan data kurang dari 3: '
                . implode(', ', $tahunKurangData) . '.';
            }

            throw new RuntimeException($pesan);
        }

// Membuat proses baru dengan nomor versi unik.
        $proses = $this->buatProsesDenganVersi($namaProses);

        try {
            $hasilAkhir = DB::transaction(function () use (
                $tahunValid,
                $proses
            ) {
                $hasilTahun   = [];
                $totalSSE     = 0;
                $totalData    = 0;
                $totalIterasi = 0;
                $maksIterasi  = 0;

                foreach ($tahunValid as $tahun => $data) {

                    $hasil = $this->prosesPerTahun(
                        (int) $tahun,
                        $data,
                        $proses->id
                    );

                    $hasilTahun[$tahun] = $hasil;

                    // Simpan ringkasan hasil per tahun.
                    KmeansHasilTahun::create([
                        'kmeans_proses_id' => $proses->id,
                        'tahun'            => $hasil['tahun'],
                        'jumlah_data'      => $hasil['jumlah_data'],
                        'iterasi'          => $hasil['iterasi'],
                        'konvergen'        => $hasil['konvergen'],
                        'sse'              => $hasil['sse'],
                    ]);

                    $totalSSE     += $hasil['sse'];
                    $totalData    += $hasil['jumlah_data'];
                    $totalIterasi += $hasil['iterasi'];

                    $maksIterasi = max(
                        $maksIterasi,
                        $hasil['iterasi']
                    );
                } // penutup foreach

                // Tandai proses berhasil dalam transaksi.
                $proses->update([
                    'status'          => 'berhasil',
                    'jumlah_data'     => $totalData,
                    'total_iterasi'   => $totalIterasi,
                    'total_sse'       => $totalSSE,
                    'tanggal_selesai' => now(),
                ]);

                return [
                    'iterasi'       => $maksIterasi,
                    'total_iterasi' => $totalIterasi,
                    'sse'           => $totalSSE,
                    'sse_per_tahun' => array_column(
                        $hasilTahun,
                        'sse',
                        'tahun'
                    ),
                    'detail_tahun'  => $hasilTahun,
                    'jumlah_data'   => $totalData,
                ];
            });

            return array_merge($hasilAkhir, [
                'proses_id'   => $proses->id,
                'versi'       => $proses->versi,
                'nama_proses' => $proses->nama_proses,
                'status'      => 'berhasil',
            ]);

        } catch (Throwable $e) {

            // Catat kegagalan tanpa menghapus riwayat versi sebelumnya.
            $proses->update([
                'status'          => 'gagal',
                'tanggal_selesai' => now(),
            ]);

            throw $e;
        }
    }

/**
 * Membuat proses baru dengan nomor versi unik.
 * Jika terjadi benturan nomor versi, sistem akan mencoba kembali.
 */
    private function buatProsesDenganVersi(string $namaProses): KmeansProses
    {
        $maksPercobaan = 5;

        for ($percobaan = 1; $percobaan <= $maksPercobaan; $percobaan++) {

            $versiBaru = ((int) KmeansProses::max('versi')) + 1;

            try {
                return KmeansProses::create([
                    'versi'         => $versiBaru,
                    'nama_proses'   => $namaProses,
                    'jenis_dataset' => 'DIBI',
                    'status'        => 'berjalan',
                    'jumlah_data'   => 0,
                    'total_iterasi' => 0,
                    'total_sse'     => null,
                    'tanggal_mulai' => now(),
                ]);

            } catch (QueryException $e) {

                $sqlState  = $e->errorInfo[0] ?? null;
                $errorCode = $e->errorInfo[1] ?? null;

                // Hanya ulangi jika terjadi pelanggaran UNIQUE.
                $duplikasi =
                    $sqlState === '23000' && $errorCode === 1062;

                if (! $duplikasi) {
                    throw $e;
                }

                if ($percobaan === $maksPercobaan) {
                    throw new RuntimeException(
                        'Gagal membuat nomor versi K-Means yang unik setelah '
                        . $maksPercobaan . ' percobaan.',
                        0,
                        $e
                    );
                }
            }
        }

        throw new RuntimeException(
            'Gagal membuat proses K-Means.'
        );
    }

/**
 * Membentuk unit analisis DIBI berdasarkan kabupaten/kota dan tahun.
 * Setiap unit menyimpan agregasi tiga fitur dan relasi data sumber.
 */
    private function siapkanUnitAnalisisDibi(): void
    {
        $rows = DB::table('wilayahs_import_raw')
            ->where('sumber_data', 'DIBI BNPB 2008-2026')
            ->orderBy('id_data')
            ->get();

        $kelompok      = [];
        $kodeUnitAktif = [];

        foreach ($rows as $row) {
            $tahunRaw  = trim((string) $row->tahun);
            $kabupaten = trim((string) $row->kabupaten_kota);

            if (
                $tahunRaw === '' ||
                ! is_numeric($tahunRaw) ||
                $kabupaten === ''
            ) {
                continue;
            }

            $tahunFloat = (float) $tahunRaw;

            if (
                $tahunFloat <= 0 ||
                $tahunFloat != floor($tahunFloat)
            ) {
                continue;
            }

            $tahun = (int) $tahunFloat;

            $nilaiTerdampak  = trim((string) $row->terdampak_mengungsi);
            $nilaiTerendam   = trim((string) $row->rumah_terendam);
            $nilaiRusakBerat = trim((string) $row->rumah_rusak_berat);

            if (
                $nilaiTerdampak === '' ||
                $nilaiTerendam === '' ||
                $nilaiRusakBerat === '' ||
                ! is_numeric($nilaiTerdampak) ||
                ! is_numeric($nilaiTerendam) ||
                ! is_numeric($nilaiRusakBerat)
            ) {
                continue;
            }

            $nilaiTerdampakFloat  = (float) $nilaiTerdampak;
            $nilaiTerendamFloat   = (float) $nilaiTerendam;
            $nilaiRusakBeratFloat = (float) $nilaiRusakBerat;

            if (
                ! is_finite($nilaiTerdampakFloat) ||
                ! is_finite($nilaiTerendamFloat) ||
                ! is_finite($nilaiRusakBeratFloat)
            ) {
                continue;
            }

            $kunci = $tahun . '|' . mb_strtolower($kabupaten);

            if (! isset($kelompok[$kunci])) {
                $kelompok[$kunci] = [
                    'tahun'          => $tahun,
                    'kabupaten_kota' => $kabupaten,
                    'fitur_1'        => 0,
                    'fitur_2'        => 0,
                    'fitur_3'        => 0,
                    'id_data'        => [],
                ];
            }

            $kelompok[$kunci]['fitur_1']   += $nilaiTerdampakFloat;
            $kelompok[$kunci]['fitur_2']   += $nilaiTerendamFloat;
            $kelompok[$kunci]['fitur_3']   += $nilaiRusakBeratFloat;
            $kelompok[$kunci]['id_data'][]  = (int) $row->id_data;
        }

        foreach ($kelompok as $unit) {
            $kodeUnitAktif[] = 'DIBI-' . $unit['tahun'] . '-'
            . substr(
                hash('sha256', mb_strtolower($unit['kabupaten_kota'])),
                0,
                16
            );
        }

        $this->kodeUnitDibiAktif = $kodeUnitAktif;

        DB::transaction(function () use ($kelompok) {
            foreach ($kelompok as $unit) {
                $kodeUnit = 'DIBI-' . $unit['tahun'] . '-'
                . substr(
                    hash(
                        'sha256',
                        mb_strtolower($unit['kabupaten_kota'])
                    ),
                    0,
                    16
                );

                $model = KmeansUnitAnalisis::updateOrCreate(
                    [
                        'kode_unit' => $kodeUnit,
                    ],
                    [
                        'jenis_dataset'       => 'DIBI',
                        'tahun'               => $unit['tahun'],
                        'kabupaten_kota'      => $unit['kabupaten_kota'],
                        'kecamatan'           => null,
                        'kelurahan'           => null,
                        'fitur_1'             => $unit['fitur_1'],
                        'fitur_2'             => $unit['fitur_2'],
                        'fitur_3'             => $unit['fitur_3'],
                        'jumlah_data_sumber'  => count($unit['id_data']),
                        'status_validasi'     => 'tervalidasi',
                        'keterangan_validasi' =>
                        'Agregasi DIBI berdasarkan kabupaten/kota dan tahun.',
                    ]
                );

                $relasiLama = DB::table('kmeans_unit_analisis_sumber')
                    ->where('kmeans_unit_analisis_id', $model->id)
                    ->pluck('id_data')
                    ->map(fn($id) => (int) $id)
                    ->all();

                $relasiBaru = $unit['id_data'];

                sort($relasiLama);
                sort($relasiBaru);

                if ($relasiLama !== $relasiBaru) {
                    DB::table('kmeans_unit_analisis_sumber')
                        ->where('kmeans_unit_analisis_id', $model->id)
                        ->delete();

                    $batch = [];

                    foreach ($unit['id_data'] as $idData) {
                        $batch[] = [
                            'kmeans_unit_analisis_id' => $model->id,
                            'id_data'                 => $idData,
                            'created_at'              => now(),
                            'updated_at'              => now(),
                        ];
                    }

                    foreach (array_chunk($batch, 500) as $potongan) {
                        DB::table('kmeans_unit_analisis_sumber')
                            ->insert($potongan);
                    }
                }
            }
        });
    }

    /**
     * Mengambil data lengkap dan mengelompokkannya berdasarkan tahun.
     */

    private function ambilData(): array
    {
        if (empty($this->kodeUnitDibiAktif)) {
            return [];
        }

        $rows = KmeansUnitAnalisis::where('jenis_dataset', 'DIBI')
            ->where('status_validasi', 'tervalidasi')
            ->whereIn('kode_unit', $this->kodeUnitDibiAktif)
            ->whereNotNull('fitur_1')
            ->whereNotNull('fitur_2')
            ->whereNotNull('fitur_3')
            ->orderBy('tahun')
            ->orderBy('kabupaten_kota')
            ->get();

        $hasil = [];

        foreach ($rows as $row) {
            $tahun = (int) $row->tahun;

            $hasil[$tahun][] = [
                'id'             => $row->id,
                'tahun'          => $tahun,
                'kabupaten_kota' => $row->kabupaten_kota,
                'fitur_1'        => (float) $row->fitur_1,
                'fitur_2'        => (float) $row->fitur_2,
                'fitur_3'        => (float) $row->fitur_3,
                'cluster'        => null,
                'jarak'          => [],
            ];
        }

        return $hasil;
    }

/**
 * Menjalankan seluruh tahapan K-Means untuk satu tahun.
 */
    private function prosesPerTahun(
        int $tahun,
        array $data,
        int $kmeansProsesId
    ): array {

// Normalisasi hanya menggunakan data tahun tersebut.
        $data = $this->normalisasi($data);

// Simpan hasil normalisasi berdasarkan versi proses.
        $normalisasiBatch = [];

        foreach ($data as $row) {
            $normalisasiBatch[] = [
                'kmeans_proses_id'        => $kmeansProsesId,
                'kmeans_unit_analisis_id' => $row['id'],
                'wilayah_id'              => null,
                'tahun'                   => $tahun,

                // Kolom lama untuk kompatibilitas.
                'tinggi_air_normal'       => $row['fitur_1_normal'],
                'kk_normal'               => $row['fitur_2_normal'],
                'jiwa_normal'             => $row['fitur_3_normal'],

                // Kolom fitur baru.
                'fitur_1_normal'          => $row['fitur_1_normal'],
                'fitur_2_normal'          => $row['fitur_2_normal'],
                'fitur_3_normal'          => $row['fitur_3_normal'],

                'created_at'              => now(),
                'updated_at'              => now(),
            ];
        }

        foreach (array_chunk($normalisasiBatch, 500) as $batch) {
            DB::table('kmeans_normalisasis')->insert($batch);
        }

        // Centroid awal.
        $centroidAwal = $this->inisialisasiCentroid($data);
        $centroid     = $centroidAwal;

        $riwayat      = [];
        $jarakIterasi = [];

        $iterasi    = 0;
        $maxIterasi = 100;
        $konvergen  = false;

        // Menyimpan keanggotaan cluster sebelumnya.
        $clusterSebelumnya = null;

        do {
            $iterasi++;

// Simpan centroid yang digunakan pada iterasi ini.
            $centroidDigunakan = $centroid;

// Hitung jarak ke centroid saat ini.
            $dataIterasi = $this->hitungJarakEuclidean(
                $data,
                $centroidDigunakan
            );
            // Tentukan cluster berdasarkan jarak terkecil.
            $dataIterasi = $this->tentukanCluster(
                $dataIterasi
            );

            // Catat keanggotaan setiap data.
            $clusterSaatIni = [];

            foreach ($dataIterasi as $row) {
                $clusterSaatIni[$row['id']] = $row['cluster'];
            }

            ksort($clusterSaatIni);

            // Periksa apakah seluruh cluster memiliki anggota.
            $jumlahAnggotaCluster = array_count_values(
                $clusterSaatIni
            );

            $semuaClusterTerisi = true;

            for ($i = 1; $i <= 3; $i++) {
                if (($jumlahAnggotaCluster[$i] ?? 0) === 0) {
                    $semuaClusterTerisi = false;
                    break;
                }
            }

            // Periksa kestabilan keanggotaan cluster.
            $keanggotaanStabil =
                $clusterSebelumnya !== null
                && $clusterSaatIni === $clusterSebelumnya;

            // Simpan jarak dan keanggotaan iterasi.
            $jarakIterasi[$iterasi] = $dataIterasi;

            // Hitung centroid baru.
            $centroidBaru = $this->hitungCentroidBaru(
                $dataIterasi,
                $centroid
            );

            $riwayat[$iterasi] = $centroidDigunakan;

            // Periksa perubahan posisi centroid.
            $centroidStabil = $this->sudahKonvergen(
                $centroid,
                $centroidBaru
            );

            // Konvergen jika centroid dan keanggotaan stabil.
            $konvergen =
                $centroidStabil
                && $keanggotaanStabil
                && $semuaClusterTerisi;

            // Perbarui centroid dan keanggotaan sebelumnya.
            $centroid          = $centroidBaru;
            $clusterSebelumnya = $clusterSaatIni;

        } while (! $konvergen && $iterasi < $maxIterasi);

        // Hentikan proses jika belum mencapai konvergensi.
        if (! $konvergen) {
            throw new RuntimeException(
                "Proses K-Means tahun {$tahun} belum konvergen "
                . "setelah {$maxIterasi} iterasi."
            );
        }

        // Hitung ulang jarak menggunakan centroid terakhir.
        $dataAkhir = $this->hitungJarakEuclidean(
            $data,
            $centroid
        );

        $dataAkhir = $this->tentukanCluster($dataAkhir);

        // Periksa kesesuaian keanggotaan akhir.
        $clusterAkhir = [];

        foreach ($dataAkhir as $row) {
            $clusterAkhir[$row['id']] = $row['cluster'];
        }

        ksort($clusterAkhir);

        // Periksa kestabilan keanggotaan akhir.
        $keanggotaanAkhirStabil =
            $clusterSebelumnya === $clusterAkhir;

        // Pastikan seluruh cluster memiliki anggota.
        $jumlahAnggotaAkhir = array_count_values($clusterAkhir);

        for ($i = 1; $i <= 3; $i++) {
            if (($jumlahAnggotaAkhir[$i] ?? 0) === 0) {
                throw new RuntimeException(
                    "Cluster {$i} kosong pada hasil akhir tahun {$tahun}."
                );
            }
        }

// Pastikan hasil akhir benar-benar konvergen.
        $konvergen = $konvergen && $keanggotaanAkhirStabil;

        if (! $konvergen) {
            throw new RuntimeException(
                "Keanggotaan akhir tahun {$tahun} belum stabil."
            );
        }

// Simpan centroid dan jarak yang benar-benar digunakan
// untuk menghasilkan pengelompokan akhir.
        $riwayat[$iterasi]      = $centroid;
        $jarakIterasi[$iterasi] = $dataAkhir;

        // Mapping risiko:
        // Cluster 1 = Tinggi
        // Cluster 2 = Sedang
        // Cluster 3 = Rendah
        $mapping = $this->buatMappingCluster($centroid);

        $centroidAkhir = [];

        foreach ($mapping as $clusterLama => $clusterBaru) {
            $centroidAkhir[$clusterBaru - 1] =
                $centroid[$clusterLama - 1];
        }

        ksort($centroidAkhir);
        $centroidAkhir = array_values($centroidAkhir);

        // Hitung SSE berdasarkan hasil akhir.
        $sse = $this->hitungSSE(
            $dataAkhir,
            $centroid
        );

// Simpan centroid awal berdasarkan versi proses.
        $centroidBatch = [];

        foreach ($centroidAwal as $index => $c) {
            $clusterBaru = $mapping[$index + 1];

            $centroidBatch[] = [
                'kmeans_proses_id'  => $kmeansProsesId,
                'tahun'             => $tahun,
                'cluster'           => $clusterBaru,

                // Kolom lama untuk kompatibilitas.
                'tinggi_air_normal' => $c['fitur_1_normal'],
                'kk_normal'         => $c['fitur_2_normal'],
                'jiwa_normal'       => $c['fitur_3_normal'],

                // Kolom fitur baru.
                'fitur_1_normal'    => $c['fitur_1_normal'],
                'fitur_2_normal'    => $c['fitur_2_normal'],
                'fitur_3_normal'    => $c['fitur_3_normal'],

                'created_at'        => now(),
                'updated_at'        => now(),
            ];
        }

        DB::table('kmeans_centroid_awals')->insert($centroidBatch);

// Simpan riwayat centroid setiap iterasi.
        $riwayatBatch = [];

        foreach ($riwayat as $nomorIterasi => $centroidIterasi) {
            foreach ($centroidIterasi as $index => $c) {
                $riwayatBatch[] = [
                    'kmeans_proses_id'  => $kmeansProsesId,
                    'tahun'             => $tahun,
                    'iterasi'           => $nomorIterasi,
                    'cluster'           => $mapping[$index + 1],

                    // Kolom lama untuk kompatibilitas.
                    'tinggi_air_normal' => $c['fitur_1_normal'],
                    'kk_normal'         => $c['fitur_2_normal'],
                    'jiwa_normal'       => $c['fitur_3_normal'],

                    // Kolom fitur baru.
                    'fitur_1_normal'    => $c['fitur_1_normal'],
                    'fitur_2_normal'    => $c['fitur_2_normal'],
                    'fitur_3_normal'    => $c['fitur_3_normal'],

                    'created_at'        => now(),
                    'updated_at'        => now(),
                ];
            }
        }

        foreach (array_chunk($riwayatBatch, 500) as $batch) {
            DB::table('kmeans_riwayat_iterasis')->insert($batch);
        }

// Simpan jarak setiap iterasi berdasarkan versi proses.
        $jarakBatch = [];

// Membalik mapping agar urutan jarak sesuai
// dengan Cluster 1, Cluster 2, dan Cluster 3.
        $mappingTerbalik = array_flip($mapping);

        foreach ($jarakIterasi as $nomorIterasi => $dataIterasi) {
            foreach ($dataIterasi as $row) {
                $jarakBatch[] = [
                    'kmeans_proses_id'        => $kmeansProsesId,
                    'wilayah_id'              => null,
                    'kmeans_unit_analisis_id' => $row['id'],
                    'tahun'                   => $tahun,
                    'iterasi'                 => $nomorIterasi,

                    'jarak_c1'                => $row['jarak'][$mappingTerbalik[1] - 1],
                    'jarak_c2'                => $row['jarak'][$mappingTerbalik[2] - 1],
                    'jarak_c3'                => $row['jarak'][$mappingTerbalik[3] - 1],

                    'cluster'                 => $mapping[$row['cluster']],

                    'created_at'              => now(),
                    'updated_at'              => now(),
                ];
            }
        }

        foreach (array_chunk($jarakBatch, 500) as $batch) {
            DB::table('kmeans_perhitungan_jaraks')->insert($batch);
        }

// Simpan hasil pengelompokan akhir.
        $hasilClusterBatch = [];

        foreach ($dataAkhir as $row) {
            $hasilClusterBatch[] = [
                'kmeans_proses_id'        => $kmeansProsesId,
                'wilayah_id'              => null,
                'kmeans_unit_analisis_id' => $row['id'],
                'tahun'                   => $tahun,
                'cluster'                 => $mapping[$row['cluster']],
                'created_at'              => now(),
                'updated_at'              => now(),
            ];
        }

        foreach (array_chunk($hasilClusterBatch, 500) as $batch) {
            DB::table('kmeans_hasil_clusters')->insert($batch);
        }

        return [
            'tahun'          => $tahun,
            'jumlah_data'    => count($dataAkhir),
            'iterasi'        => $iterasi,
            'konvergen'      => $konvergen,
            'sse'            => $sse,
            'centroid_akhir' => $centroidAkhir,
        ];
    }

/**
 * Normalisasi Min-Max untuk tiga fitur DIBI.
 */
    private function normalisasi(array $data): array
    {
        $fitur1 = array_column($data, 'fitur_1');
        $fitur2 = array_column($data, 'fitur_2');
        $fitur3 = array_column($data, 'fitur_3');

        $min1 = min($fitur1);
        $max1 = max($fitur1);

        $min2 = min($fitur2);
        $max2 = max($fitur2);

        $min3 = min($fitur3);
        $max3 = max($fitur3);

        foreach ($data as &$row) {
            $row['fitur_1_normal'] = $max1 == $min1
                ? 0
                : ($row['fitur_1'] - $min1) / ($max1 - $min1);

            $row['fitur_2_normal'] = $max2 == $min2
                ? 0
                : ($row['fitur_2'] - $min2) / ($max2 - $min2);

            $row['fitur_3_normal'] = $max3 == $min3
                ? 0
                : ($row['fitur_3'] - $min3) / ($max3 - $min3);
        }

        unset($row);

        return $data;
    }

/**
 * Menghitung jumlah kombinasi tiga fitur hasil normalisasi yang berbeda.
 */
    private function hitungKombinasiNormalisasiUnik(array $data): int
    {
        $kombinasi = [];

        foreach ($data as $row) {
            $kunci = sprintf(
                '%.12F|%.12F|%.12F',
                $row['fitur_1_normal'],
                $row['fitur_2_normal'],
                $row['fitur_3_normal']
            );

            $kombinasi[$kunci] = true;
        }

        return count($kombinasi);
    }

/**
 * Inisialisasi centroid awal.
 * Memilih tiga titik data berbeda berdasarkan
 * total nilai normalisasi terendah, tengah, dan tertinggi.
 */
    private function inisialisasiCentroid(array $data): array
    {
        if (count($data) < 3) {
            throw new RuntimeException(
                'Jumlah data tidak cukup untuk membentuk 3 cluster.'
            );
        }

        usort($data, function ($a, $b) {
            $totalA =
                $a['fitur_1_normal'] +
                $a['fitur_2_normal'] +
                $a['fitur_3_normal'];

            $totalB =
                $b['fitur_1_normal'] +
                $b['fitur_2_normal'] +
                $b['fitur_3_normal'];

            return ($totalA <=> $totalB)
                ?: ($a['fitur_1_normal'] <=> $b['fitur_1_normal'])
                ?: ($a['fitur_2_normal'] <=> $b['fitur_2_normal'])
                ?: ($a['fitur_3_normal'] <=> $b['fitur_3_normal']);
        });

        $dataUnik      = [];
        $nilaiTerpilih = [];

        foreach ($data as $row) {
            $kunci = sprintf(
                '%.12F|%.12F|%.12F',
                $row['fitur_1_normal'],
                $row['fitur_2_normal'],
                $row['fitur_3_normal']
            );

            if (! isset($nilaiTerpilih[$kunci])) {
                $nilaiTerpilih[$kunci] = true;
                $dataUnik[]            = $row;
            }
        }

        if (count($dataUnik) < 3) {
            throw new RuntimeException(
                'Data memiliki kurang dari 3 kombinasi nilai normalisasi berbeda. '
                . 'K-Means dengan 3 cluster tidak dapat dibentuk secara bermakna.'
            );
        }

        $jumlah = count($dataUnik);

        $indeks = [
            0,
            (int) floor(($jumlah - 1) / 2),
            $jumlah - 1,
        ];

        $centroid = [];

        foreach ($indeks as $i) {
            $centroid[] = [
                'fitur_1_normal' => $dataUnik[$i]['fitur_1_normal'],
                'fitur_2_normal' => $dataUnik[$i]['fitur_2_normal'],
                'fitur_3_normal' => $dataUnik[$i]['fitur_3_normal'],
            ];
        }

        return $centroid;
    }

/**
 * Menghitung jarak Euclidean berdasarkan tiga fitur normalisasi.
 */
    private function hitungJarakEuclidean(
        array $data,
        array $centroid
    ): array {
        foreach ($data as &$row) {
            $row['jarak'] = [];

            foreach ($centroid as $c) {
                $jarak = sqrt(
                    pow(
                        $row['fitur_1_normal'] - $c['fitur_1_normal'],
                        2
                    ) +
                    pow(
                        $row['fitur_2_normal'] - $c['fitur_2_normal'],
                        2
                    ) +
                    pow(
                        $row['fitur_3_normal'] - $c['fitur_3_normal'],
                        2
                    )
                );

                $row['jarak'][] = $jarak;
            }
        }

        unset($row);

        return $data;
    }

    /**
     * Menentukan cluster berdasarkan jarak terkecil.
     */
    private function tentukanCluster(array $data): array
    {
        foreach ($data as &$row) {

            $cluster = array_keys($row['jarak'], min($row['jarak']))[0];

            $row['cluster'] = $cluster + 1;
        }

        unset($row);

        return $data;
    }

/**
 * Menghitung centroid baru.
 * Jika terdapat cluster kosong, centroid diinisialisasi
 * ulang menggunakan titik data terjauh dari cluster
 * yang memiliki lebih dari satu anggota.
 */
    private function hitungCentroidBaru(
        array $data,
        array $centroidLama
    ): array {
        $jumlahCluster  = count($centroidLama);
        $anggotaCluster = [];

        for ($i = 1; $i <= $jumlahCluster; $i++) {
            $anggotaCluster[$i] = [];
        }

        foreach ($data as $row) {
            $cluster = (int) $row['cluster'];

            if (isset($anggotaCluster[$cluster])) {
                $anggotaCluster[$cluster][] = $row;
            }
        }

// Menghitung rata-rata tiga fitur normalisasi.
        $hitungRataRata = function (array $anggota): array {
            $jumlah = count($anggota);

            if ($jumlah === 0) {
                throw new RuntimeException(
                    'Cluster tidak memiliki anggota untuk menghitung centroid.'
                );
            }

            $total1 = 0;
            $total2 = 0;
            $total3 = 0;

            foreach ($anggota as $row) {
                $total1 += $row['fitur_1_normal'];
                $total2 += $row['fitur_2_normal'];
                $total3 += $row['fitur_3_normal'];
            }

            return [
                'fitur_1_normal' => $total1 / $jumlah,
                'fitur_2_normal' => $total2 / $jumlah,
                'fitur_3_normal' => $total3 / $jumlah,
            ];
        };

        $jumlahAnggota = [];

        foreach ($anggotaCluster as $cluster => $anggota) {
            $jumlahAnggota[$cluster] = count($anggota);
        }

        $dataTerpilih             = [];
        $jumlahTerpilihPerCluster = [];
        $centroidBaru             = [];

        for (
            $clusterKosong = 1;
            $clusterKosong <= $jumlahCluster;
            $clusterKosong++
        ) {
            if ($jumlahAnggota[$clusterKosong] > 0) {
                $centroidBaru[$clusterKosong - 1] =
                    $hitungRataRata($anggotaCluster[$clusterKosong]);

                continue;
            }

            $kandidatTerbaik = null;
            $clusterAsal     = null;
            $jarakTerbesar   = -1;

            foreach ($data as $indexData => $row) {
                $clusterAsalSementara = (int) $row['cluster'];

                if (! isset($jumlahAnggota[$clusterAsalSementara])) {
                    continue;
                }

                $sudahTerpilih = isset($dataTerpilih[$indexData]);

                $jumlahTerpilih =
                $jumlahTerpilihPerCluster[$clusterAsalSementara] ?? 0;

                if (
                    $jumlahAnggota[$clusterAsalSementara]
                     - $jumlahTerpilih <= 1
                ) {
                    continue;
                }

                if ($sudahTerpilih) {
                    continue;
                }

                $jarak = $row['jarak'][$clusterAsalSementara - 1];

                if ($jarak > $jarakTerbesar) {
                    $jarakTerbesar   = $jarak;
                    $kandidatTerbaik = $indexData;
                    $clusterAsal     = $clusterAsalSementara;
                }
            }

            if ($kandidatTerbaik === null) {
                throw new RuntimeException(
                    'Tidak ditemukan titik data untuk menginisialisasi ulang centroid.'
                );
            }

            $rowTerpilih = $data[$kandidatTerbaik];

            $centroidBaru[$clusterKosong - 1] = [
                'fitur_1_normal' => $rowTerpilih['fitur_1_normal'],
                'fitur_2_normal' => $rowTerpilih['fitur_2_normal'],
                'fitur_3_normal' => $rowTerpilih['fitur_3_normal'],
            ];

            $dataTerpilih[$kandidatTerbaik] = true;

            $jumlahTerpilihPerCluster[$clusterAsal] =
                ($jumlahTerpilihPerCluster[$clusterAsal] ?? 0) + 1;
        }

        ksort($centroidBaru);

        return array_values($centroidBaru);
    }

/**
 * Memeriksa konvergensi centroid.
 */
    private function sudahKonvergen(
        array $centroidLama,
        array $centroidBaru
    ): bool {
        $epsilon = 0.000001;

        if (count($centroidLama) !== count($centroidBaru)) {
            return false;
        }

        foreach ($centroidLama as $index => $cLama) {
            if (! isset($centroidBaru[$index])) {
                return false;
            }

            if (
                abs(
                    $cLama['fitur_1_normal'] -
                    $centroidBaru[$index]['fitur_1_normal']
                ) > $epsilon ||

                abs(
                    $cLama['fitur_2_normal'] -
                    $centroidBaru[$index]['fitur_2_normal']
                ) > $epsilon ||

                abs(
                    $cLama['fitur_3_normal'] -
                    $centroidBaru[$index]['fitur_3_normal']
                ) > $epsilon
            ) {
                return false;
            }
        }

        return true;
    }

/**
 * Membuat mapping cluster berdasarkan tingkat dampak.
 * Total centroid terbesar = Tinggi.
 * Cluster 1 = Tinggi, Cluster 2 = Sedang,
 * Cluster 3 = Rendah.
 */
    private function buatMappingCluster(array $centroid): array
    {
        $ranking = [];

        foreach ($centroid as $index => $c) {
            $ranking[] = [
                'cluster_asli' => $index + 1,
                'total'        =>
                $c['fitur_1_normal'] +
                $c['fitur_2_normal'] +
                $c['fitur_3_normal'],
            ];
        }

        usort($ranking, function ($a, $b) {
            $perbandingan = $b['total'] <=> $a['total'];

            if ($perbandingan === 0) {
                return $a['cluster_asli'] <=> $b['cluster_asli'];
            }

            return $perbandingan;
        });

        $mapping = [];

        foreach ($ranking as $index => $item) {
            $mapping[$item['cluster_asli']] = $index + 1;
        }

        return $mapping;
    }

/**
 * Menghitung Sum of Squared Errors (SSE)
 * berdasarkan centroid dan cluster akhir.
 */
    private function hitungSSE(
        array $data,
        array $centroid
    ): float {
        $sse = 0.0;

        foreach ($data as $row) {
            $cluster = $row['cluster'] - 1;

            if (! isset($centroid[$cluster])) {
                throw new RuntimeException(
                    'Centroid tidak ditemukan saat menghitung SSE.'
                );
            }

            $c = $centroid[$cluster];

            $sse +=
            pow(
                $row['fitur_1_normal'] -
                $c['fitur_1_normal'],
                2
            ) +
            pow(
                $row['fitur_2_normal'] -
                $c['fitur_2_normal'],
                2
            ) +
            pow(
                $row['fitur_3_normal'] -
                $c['fitur_3_normal'],
                2
            );
        }

        return $sse;
    }
}
