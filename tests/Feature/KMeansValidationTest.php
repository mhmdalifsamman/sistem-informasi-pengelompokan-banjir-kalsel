<?php
namespace Tests\Feature;

use App\Services\KMeansService;
use ReflectionMethod;
use Tests\TestCase;

class KMeansValidationTest extends TestCase
{

    public function test_validasi_kmeans_tanpa_mengubah_database(): void
    {
        // Gunakan database MySQL proyek, bukan SQLite sementara.
        config(['database.default' => 'mysql']);

        // Muat ulang koneksi MySQL.
        \Illuminate\Support\Facades\DB::purge('mysql');

        $service = app(KMeansService::class);

        // Akses fungsi private untuk keperluan pengujian.
        $ambilData = new ReflectionMethod(
            KMeansService::class,
            'ambilData'
        );

        $normalisasi = new ReflectionMethod(
            KMeansService::class,
            'normalisasi'
        );

        $inisialisasi = new ReflectionMethod(
            KMeansService::class,
            'inisialisasiCentroid'
        );

        $hitungJarak = new ReflectionMethod(
            KMeansService::class,
            'hitungJarakEuclidean'
        );

        $tentukanCluster = new ReflectionMethod(
            KMeansService::class,
            'tentukanCluster'
        );

        $hitungCentroid = new ReflectionMethod(
            KMeansService::class,
            'hitungCentroidBaru'
        );

        $konvergen = new ReflectionMethod(
            KMeansService::class,
            'sudahKonvergen'
        );

        $hitungSSE = new ReflectionMethod(
            KMeansService::class,
            'hitungSSE'
        );

// Ambil kode unit DIBI yang sudah tersimpan.
        $kodeUnitAktif = \Illuminate\Support\Facades\DB::table(
            'kmeans_unit_analisis'
        )
            ->where('jenis_dataset', 'DIBI')
            ->where('status_validasi', 'tervalidasi')
            ->whereNotNull('fitur_1')
            ->whereNotNull('fitur_2')
            ->whereNotNull('fitur_3')
            ->pluck('kode_unit')
            ->all();

// Isi properti private untuk kebutuhan pengujian.
        $property = new \ReflectionProperty(
            KMeansService::class,
            'kodeUnitDibiAktif'
        );

        $property->setValue($service, $kodeUnitAktif);

// Ambil data berdasarkan kode unit yang sudah diisi.
        $dataTahun = $ambilData->invoke($service);

        $laporan = [];

        foreach ($dataTahun as $tahun => $data) {

            if (count($data) < 3) {
                continue;
            }

            $data = $normalisasi->invoke($service, $data);

            $centroid = $inisialisasi->invoke(
                $service,
                $data
            );

            $clusterSebelumnya = null;
            $sudahKonvergen    = false;
            $iterasi           = 0;

            while ($iterasi < 100) {

                $iterasi++;

                $dataIterasi = $hitungJarak->invoke(
                    $service,
                    $data,
                    $centroid
                );

                $dataIterasi = $tentukanCluster->invoke(
                    $service,
                    $dataIterasi
                );

                $clusterSaatIni = [];

                foreach ($dataIterasi as $row) {
                    $clusterSaatIni[$row['id']] =
                        $row['cluster'];
                }

                ksort($clusterSaatIni);

                $jumlahAnggota = array_count_values(
                    $clusterSaatIni
                );

                $semuaTerisi = true;

                for ($i = 1; $i <= 3; $i++) {
                    if (($jumlahAnggota[$i] ?? 0) === 0) {
                        $semuaTerisi = false;
                    }
                }

                $centroidBaru = $hitungCentroid->invoke(
                    $service,
                    $dataIterasi,
                    $centroid
                );

                $centroidStabil = $konvergen->invoke(
                    $service,
                    $centroid,
                    $centroidBaru
                );

                $keanggotaanStabil =
                    $clusterSebelumnya !== null
                    && $clusterSaatIni === $clusterSebelumnya;

                $centroid = $centroidBaru;

                $clusterSebelumnya = $clusterSaatIni;

                if (
                    $centroidStabil
                    && $keanggotaanStabil
                    && $semuaTerisi
                ) {
                    $sudahKonvergen = true;
                    break;
                }
            }

            // Hitung ulang hasil akhir.
            $dataAkhir = $hitungJarak->invoke(
                $service,
                $data,
                $centroid
            );

            $dataAkhir = $tentukanCluster->invoke(
                $service,
                $dataAkhir
            );

            $clusterAkhir = [];

            foreach ($dataAkhir as $row) {
                $clusterAkhir[$row['id']] = $row['cluster'];
            }

            ksort($clusterAkhir);

            $jumlahAkhir = array_count_values($clusterAkhir);

            $anggotaLengkap = true;

            for ($i = 1; $i <= 3; $i++) {
                if (($jumlahAkhir[$i] ?? 0) === 0) {
                    $anggotaLengkap = false;
                }
            }

            $keanggotaanAkhirStabil =
                $clusterSebelumnya === $clusterAkhir;

            // Hitung ulang rata-rata centroid akhir.
            $centroidValid = true;

            foreach ($centroid as $index => $c) {

                $anggota = array_filter(
                    $dataAkhir,
                    fn($row) => $row['cluster'] === $index + 1
                );

                if (count($anggota) === 0) {
                    $centroidValid = false;
                    continue;
                }

                $jumlah = count($anggota);

                $rataFitur1 = array_sum(
                    array_column($anggota, 'fitur_1_normal')
                ) / $jumlah;

                $rataFitur2 = array_sum(
                    array_column($anggota, 'fitur_2_normal')
                ) / $jumlah;

                $rataFitur3 = array_sum(
                    array_column($anggota, 'fitur_3_normal')
                ) / $jumlah;

                $epsilon = 0.000001;

                if (
                    abs($c['fitur_1_normal'] - $rataFitur1) > $epsilon
                    || abs($c['fitur_2_normal'] - $rataFitur2) > $epsilon
                    || abs($c['fitur_3_normal'] - $rataFitur3) > $epsilon
                ) {
                    $centroidValid = false;
                }
            }

            $sse = $hitungSSE->invoke(
                $service,
                $dataAkhir,
                $centroid
            );

            $laporan[] = [
                'tahun'          => $tahun,
                'jumlah_data'    => count($dataAkhir),
                'iterasi'        => $iterasi,
                'konvergen'      => $sudahKonvergen
                && $keanggotaanAkhirStabil,
                'cluster_terisi' => $anggotaLengkap,
                'centroid_valid' => $centroidValid,
                'sse'            => $sse,
                'jumlah_c1'      => $jumlahAkhir[1] ?? 0,
                'jumlah_c2'      => $jumlahAkhir[2] ?? 0,
                'jumlah_c3'      => $jumlahAkhir[3] ?? 0,
            ];
        }


// Pastikan laporan pengujian tersedia.
        $this->assertNotEmpty(
            $laporan,
            'Tidak ada data yang berhasil diuji.'
        );

// Pastikan setiap tahun memenuhi seluruh kriteria.
        foreach ($laporan as $hasil) {

            $tahun = $hasil['tahun'];

            $this->assertTrue(
                $hasil['konvergen'],
                "K-Means tahun {$tahun} belum konvergen."
            );

            $this->assertTrue(
                $hasil['cluster_terisi'],
                "Terdapat cluster kosong pada tahun {$tahun}."
            );

            $this->assertTrue(
                $hasil['centroid_valid'],
                "Centroid akhir tahun {$tahun} tidak sesuai dengan rata-rata anggota cluster."
            );

            $this->assertGreaterThanOrEqual(
                0,
                $hasil['sse'],
                "Nilai SSE tahun {$tahun} tidak valid."
            );
        }
    }

    public function test_penanganan_cluster_kosong(): void
    {
        $service = app(KMeansService::class);

        $hitungCentroid = new ReflectionMethod(
            KMeansService::class,
            'hitungCentroidBaru'
        );

        // Seluruh data awal berada di Cluster 1.
        // Cluster 2 dan Cluster 3 sengaja dikosongkan.
        $data = [
            [
                'cluster'        => 1,
                'fitur_1_normal' => 0.1,
                'fitur_2_normal' => 0.1,
                'fitur_3_normal' => 0.1,
                'jarak'          => [0.1, 0.2, 0.3],
            ],
            [
                'cluster'        => 1,
                'fitur_1_normal' => 0.5,
                'fitur_2_normal' => 0.5,
                'fitur_3_normal' => 0.5,
                'jarak'          => [0.5, 0.2, 0.3],
            ],
            [
                'cluster'        => 1,
                'fitur_1_normal' => 0.9,
                'fitur_2_normal' => 0.9,
                'fitur_3_normal' => 0.9,
                'jarak'          => [0.9, 0.2, 0.3],
            ],
        ];

        $centroidLama = [
            [
                'fitur_1_normal' => 0.2,
                'fitur_2_normal' => 0.2,
                'fitur_3_normal' => 0.2,
            ],
            [
                'fitur_1_normal' => 0.5,
                'fitur_2_normal' => 0.5,
                'fitur_3_normal' => 0.5,
            ],
            [
                'fitur_1_normal' => 0.8,
                'fitur_2_normal' => 0.8,
                'fitur_3_normal' => 0.8,
            ],
        ];

        $hasil = $hitungCentroid->invoke(
            $service,
            $data,
            $centroidLama
        );

        // Pastikan terdapat tiga centroid baru.
        $this->assertCount(3, $hasil);

        // Cluster 1 menggunakan rata-rata tiga anggota.
        $this->assertEqualsWithDelta(
            0.5,
            $hasil[0]['fitur_1_normal'],
            0.000001
        );

// Cluster 2 dan 3 menggunakan dua titik terjauh.
        $this->assertEqualsWithDelta(
            0.9,
            $hasil[1]['fitur_1_normal'],
            0.000001
        );

        $this->assertEqualsWithDelta(
            0.5,
            $hasil[2]['fitur_1_normal'],
            0.000001
        );
    }

}
