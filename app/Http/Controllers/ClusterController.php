<?php
namespace App\Http\Controllers;

use App\Exports\HasilClusterExport;
use App\Models\KmeansHasilCluster;
use App\Models\KmeansHasilTahun;
use App\Models\KmeansProses;
use App\Models\KmeansRiwayatIterasi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ClusterController extends Controller
{

    public function index(Request $request)
    {
        // Menentukan jenis dataset yang dipilih.
        $jenisDataset = strtoupper($request->input('jenis_dataset', 'DIBI'));

        if (! in_array($jenisDataset, ['DIBI', 'ROB'], true)) {
            $jenisDataset = 'DIBI';
        }

        // Mengambil proses K-Means berhasil sesuai dataset.
        $prosesList = KmeansProses::where('status', 'berhasil')
            ->where('jenis_dataset', $jenisDataset)
            ->orderByDesc('versi')
            ->get();

        // Menentukan proses yang dipilih.
        $prosesId = $request->input('proses_id');

        $prosesTerpilih = $prosesId
            ? $prosesList->firstWhere('id', (int) $prosesId)
            : null;

        $prosesTerpilih = $prosesTerpilih ?? $prosesList->first();

        // Nilai awal jika belum ada proses berhasil.
        $tahunList     = collect();
        $tahunTerpilih = null;

        if (! $prosesTerpilih) {
            $clusters = KmeansHasilCluster::whereRaw('1 = 0')
                ->with('unitAnalisis')
                ->paginate(15)
                ->withQueryString();

            $counts = collect([
                1       => 0,
                2       => 0,
                3       => 0,
                'belum' => 0,
            ]);
            return view('cluster.index', compact(
                'clusters',
                'counts',
                'prosesList',
                'prosesTerpilih',
                'tahunList',
                'tahunTerpilih',
                'jenisDataset'
            ));
        }

        // Mengambil daftar tahun dari proses yang dipilih.
        $tahunList = KmeansHasilTahun::where(
            'kmeans_proses_id',
            $prosesTerpilih->id
        )
            ->orderBy('tahun')
            ->pluck('tahun');

        // Menentukan tahun yang dipilih.
        $tahunRequest = $request->input('tahun');

        $tahunTerpilih = $tahunList->contains((int) $tahunRequest)
            ? (int) $tahunRequest
            : $tahunList->last();

        // Menghitung jumlah anggota setiap cluster
        // berdasarkan versi dan tahun yang dipilih.
        $hasilCounts = KmeansHasilCluster::where(
            'kmeans_proses_id',
            $prosesTerpilih->id
        )
            ->where('tahun', $tahunTerpilih)
            ->selectRaw('cluster, COUNT(*) as total')
            ->groupBy('cluster')
            ->pluck('total', 'cluster');

        $counts = collect([
            1       => (int) $hasilCounts->get(1, 0),
            2       => (int) $hasilCounts->get(2, 0),
            3       => (int) $hasilCounts->get(3, 0),
            'belum' => 0,
        ]);

        // Query hasil cluster berdasarkan versi dan tahun.
        $query = KmeansHasilCluster::with('unitAnalisis')
            ->where('kmeans_proses_id', $prosesTerpilih->id)
            ->where('tahun', $tahunTerpilih);

        // Filter berdasarkan cluster.
        $clusterFilter = $request->input('cluster');

        if (in_array((string) $clusterFilter, ['1', '2', '3'], true)) {
            $query->where('cluster', (int) $clusterFilter);
        }

        // Pencarian wilayah.
        $keyword = trim((string) $request->input('q', ''));

        if ($keyword !== '') {
            $query->whereHas('unitAnalisis', function ($q) use ($keyword, $jenisDataset) {
                if ($jenisDataset === 'ROB') {
                    $q->where('kecamatan', 'LIKE', "%{$keyword}%")
                        ->orWhere('kelurahan', 'LIKE', "%{$keyword}%");
                } else {
                    $q->where('kabupaten_kota', 'LIKE', "%{$keyword}%");
                }
            });
        }

        // Pengurutan dan pagination.
        $clusters = $query
            ->orderBy('cluster')
            ->orderBy('kmeans_unit_analisis_id')
            ->paginate(15)
            ->withQueryString();

        return view('cluster.index', compact(
            'clusters',
            'counts',
            'prosesList',
            'prosesTerpilih',
            'tahunList',
            'tahunTerpilih',
            'jenisDataset'
        ));
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'proses_id' => ['required', 'integer'],
            'tahun'     => ['required', 'integer'],
            'cluster'   => ['nullable', 'in:1,2,3'],
            'q'         => ['nullable', 'string', 'max:255'],
        ]);

        // Memastikan proses berhasil, baik DIBI maupun ROB.
        $proses = KmeansProses::where('status', 'berhasil')
            ->whereIn('jenis_dataset', ['DIBI', 'ROB'])
            ->findOrFail($validated['proses_id']);

        $tahun = (int) $validated['tahun'];

        // Pastikan tahun termasuk dalam proses yang dipilih.
        $tahunValid = KmeansHasilTahun::where(
            'kmeans_proses_id',
            $proses->id
        )
            ->where('tahun', $tahun)
            ->exists();

        abort_unless($tahunValid, 404);

        $cluster = isset($validated['cluster'])
            ? (int) $validated['cluster']
            : null;

        $keyword = trim($validated['q'] ?? '');

        $filename = 'hasil-cluster-'
        . $proses->jenis_dataset
        . '-'
        . $tahun
        . '-versi-'
        . $proses->versi
            . '.xlsx';

        return Excel::download(
            new HasilClusterExport(
                $proses->id,
                $tahun,
                $cluster,
                $keyword,
                $proses->jenis_dataset
            ),
            $filename
        );
    }

    public function analysis(Request $request)
    {
        // Menentukan dataset yang dipilih.
        $jenisDataset = strtoupper(
            $request->input('jenis_dataset', 'DIBI')
        );

        if (! in_array($jenisDataset, ['DIBI', 'ROB'], true)) {
            $jenisDataset = 'DIBI';
        }

        // Mengambil proses berhasil sesuai dataset.
        $prosesList = KmeansProses::where('status', 'berhasil')
            ->where('jenis_dataset', $jenisDataset)
            ->orderByDesc('versi')
            ->get();

        $prosesId = $request->input('proses_id');

        $prosesTerpilih = $prosesId
            ? $prosesList->firstWhere('id', (int) $prosesId)
            : null;

        $prosesTerpilih = $prosesTerpilih ?? $prosesList->first();

        $tahunList     = collect();
        $tahunTerpilih = null;
        $iterations    = collect();

        // Menentukan variabel sesuai dataset.
        if ($jenisDataset === 'ROB') {
            $namaVariabel = [
                'tinggi_air' => 'Tinggi Genangan Air (cm)',
                'durasi'     => 'Durasi Genangan (jam)',
            ];
        } else {
            $namaVariabel = [
                'terdampak_mengungsi' => 'Jumlah Penduduk Terdampak dan Mengungsi',
                'rumah_terendam'      => 'Jumlah Rumah Terendam',
                'rumah_rusak_berat'   => 'Jumlah Rumah Rusak Berat',
            ];
        }

        // Menyiapkan grafik untuk setiap variabel dan cluster.
        $grafik = [];

        foreach ($namaVariabel as $key => $nama) {
            $grafik[$key] = [
                1 => [],
                2 => [],
                3 => [],
            ];
        }

        if ($prosesTerpilih) {
            $tahunList = KmeansHasilTahun::where(
                'kmeans_proses_id',
                $prosesTerpilih->id
            )
                ->orderBy('tahun')
                ->pluck('tahun');

            $tahunRequest = $request->input('tahun_id');

            $tahunTerpilih = $tahunList->contains((int) $tahunRequest)
                ? (int) $tahunRequest
                : $tahunList->last();

            if ($tahunTerpilih) {
                $riwayat = KmeansRiwayatIterasi::where(
                    'kmeans_proses_id',
                    $prosesTerpilih->id
                )
                    ->where('tahun', $tahunTerpilih)
                    ->orderBy('iterasi')
                    ->orderBy('cluster')
                    ->get();

                $iterations = $riwayat->pluck('iterasi')
                    ->unique()
                    ->sort()
                    ->values();

                foreach ([1, 2, 3] as $cluster) {
                    foreach ($iterations as $iterasi) {
                        $data = $riwayat
                            ->where('iterasi', $iterasi)
                            ->where('cluster', $cluster)
                            ->first();

                        if ($data) {
                            // Fitur pertama untuk DIBI maupun ROB.
                            $grafik[array_key_first($namaVariabel)][$cluster][]
                            = round((float) $data->fitur_1_normal, 6);

                            // Fitur kedua untuk DIBI maupun ROB.
                            $keyFiturKedua = array_keys($namaVariabel)[1];

                            $grafik[$keyFiturKedua][$cluster][]
                            = round((float) $data->fitur_2_normal, 6);

                            // Fitur ketiga hanya digunakan DIBI.
                            if ($jenisDataset === 'DIBI') {
                                $grafik['rumah_rusak_berat'][$cluster][]
                                = round((float) $data->fitur_3_normal, 6);
                            }
                        } else {
                            foreach ($namaVariabel as $key => $nama) {
                                $grafik[$key][$cluster][] = null;
                            }
                        }
                    }
                }
            }
        }

        // Interpretasi otomatis berdasarkan centroid terakhir.
        $interpretasi = [
            'keseluruhan' => [],
            'variabel'    => [],
        ];

        $labelDampak = [
            1 => 'Dampak Tinggi',
            2 => 'Dampak Sedang',
            3 => 'Dampak Rendah',
        ];

        $jumlahVariabel  = count($namaVariabel);
        $skorKeseluruhan = [];

        foreach ([1, 2, 3] as $cluster) {
            $nilaiTerakhir = [];

            foreach ($namaVariabel as $key => $nama) {
                $dataGrafik = $grafik[$key][$cluster];

                $nilaiTerakhir[] = ! empty($dataGrafik)
                    ? end($dataGrafik)
                    : null;
            }

            if (
                ! in_array(null, $nilaiTerakhir, true)
                && $jumlahVariabel > 0
            ) {
                $skorKeseluruhan[$cluster] =
                    array_sum($nilaiTerakhir) / $jumlahVariabel;
            } else {
                $skorKeseluruhan[$cluster] = null;
            }
        }

        // Klasifikasi utama tetap mengikuti mapping K-Means.
        foreach ([1, 2, 3] as $cluster) {
            $interpretasi['keseluruhan'][$cluster] = [
                'cluster'        => 'Cluster ' . $cluster,
                'klasifikasi'    => $labelDampak[$cluster],
                'skor_rata_rata' => $skorKeseluruhan[$cluster],
            ];
        }

        // Interpretasi masing-masing variabel.
        foreach ($namaVariabel as $key => $nama) {
            $nilaiCluster = [];

            foreach ([1, 2, 3] as $cluster) {
                $dataGrafik = $grafik[$key][$cluster];

                $nilaiCluster[$cluster] = ! empty($dataGrafik)
                    ? end($dataGrafik)
                    : null;
            }

            $nilaiValid = array_filter(
                $nilaiCluster,
                fn($nilai) => $nilai !== null
            );

            if (count($nilaiValid) === 3) {
                $maksimum = max($nilaiValid);
                $minimum  = min($nilaiValid);

                if (abs($maksimum - $minimum) < 0.000001) {
                    $interpretasi['variabel'][$key] = [
                        'nama'          => $nama,
                        'ada_perbedaan' => false,
                        'keterangan'    => 'Tidak terdapat perbedaan nilai centroid pada variabel ini.',
                        'tertinggi'     => null,
                        'sedang'        => null,
                        'terendah'      => null,
                        'nilai'         => $nilaiCluster,
                    ];
                } else {
                    arsort($nilaiValid);

                    $kelompokPeringkat = [];

                    foreach ($nilaiValid as $cluster => $nilai) {
                        $ditemukan = false;

                        foreach ($kelompokPeringkat as &$kelompok) {
                            if (abs($kelompok['nilai'] - $nilai) < 0.000001) {
                                $kelompok['cluster'][] = $cluster;
                                $ditemukan             = true;
                                break;
                            }
                        }

                        unset($kelompok);

                        if (! $ditemukan) {
                            $kelompokPeringkat[] = [
                                'nilai'   => $nilai,
                                'cluster' => [$cluster],
                            ];
                        }
                    }

                    $labelPeringkat = array_map(
                        fn($kelompok) => implode(
                            ' & ',
                            array_map(
                                fn($cluster) => 'Cluster ' . $cluster,
                                $kelompok['cluster']
                            )
                        ),
                        $kelompokPeringkat
                    );

                    $interpretasi['variabel'][$key] = [
                        'nama'          => $nama,
                        'ada_perbedaan' => true,
                        'keterangan'    => 'Terdapat perbedaan nilai centroid antarklaster.',
                        'tertinggi'     => $labelPeringkat[0] ?? null,
                        'sedang'        => count($labelPeringkat) === 3
                            ? $labelPeringkat[1]
                            : null,
                        'terendah'      => $labelPeringkat[count($labelPeringkat) - 1] ?? null,
                        'peringkat'     => $labelPeringkat,
                        'nilai'         => $nilaiCluster,
                    ];
                }
            } else {
                $interpretasi['variabel'][$key] = [
                    'nama'          => $nama,
                    'ada_perbedaan' => false,
                    'keterangan'    => 'Data centroid belum lengkap untuk menentukan peringkat.',
                    'tertinggi'     => null,
                    'sedang'        => null,
                    'terendah'      => null,
                    'nilai'         => $nilaiCluster,
                ];
            }
        }

        return view('cluster.analysis', compact(
            'iterations',
            'grafik',
            'prosesList',
            'prosesTerpilih',
            'tahunList',
            'tahunTerpilih',
            'interpretasi',
            'jenisDataset',
            'namaVariabel'
        ));
    }
}