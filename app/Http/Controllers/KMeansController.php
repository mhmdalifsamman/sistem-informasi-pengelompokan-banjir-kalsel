<?php
namespace App\Http\Controllers;

use App\Models\KmeansCentroidAwal;
use App\Models\KmeansHasilCluster;
use App\Models\KmeansHasilTahun;
use App\Models\KmeansNormalisasi;
use App\Models\KmeansPerhitunganJarak;
use App\Models\KmeansProses;
use App\Models\KmeansRiwayatIterasi;
use App\Services\KMeansService;
use Illuminate\Http\Request;

class KMeansController extends Controller
{
    protected $kmeansService;

    public function __construct(KMeansService $kmeansService)
    {
        $this->kmeansService = $kmeansService;
    }

    public function proses(Request $request)
    {
        $validated = $request->validate([
            'nama_proses' => 'required|string|max:255',
        ], [
            'nama_proses.required' => 'Nama proses K-Means wajib diisi.',
            'nama_proses.max'      => 'Nama proses maksimal 255 karakter.',
        ]);

        $hasil = $this->kmeansService->proses(
            $validated['nama_proses']
        );

        return redirect()
            ->route('dashboard')
            ->with('success', 'Proses K-Means berhasil dilakukan!')
            ->with('iterasi', $hasil['iterasi'])
            ->with('sse', $hasil['sse'])
            ->with('sse_per_tahun', $hasil['sse_per_tahun'])
            ->with('detail_tahun', $hasil['detail_tahun'])
            ->with('proses_id', $hasil['proses_id'])
            ->with('versi', $hasil['versi'])
            ->with('nama_proses', $hasil['nama_proses']);
    }

    public function riwayat()
    {
        $prosesList = KmeansProses::withCount([
            'hasilTahuns',
            'hasilClusters',
        ])
            ->orderByDesc('versi')
            ->get();

        return view('kmeans.riwayat', compact('prosesList'));
    }

    public function perhitungan(Request $request)
    {
        $jenisDataset = strtoupper($request->input('jenis_dataset', 'DIBI'));
        if (! in_array($jenisDataset, ['DIBI', 'ROB'], true)) {
            $jenisDataset = 'DIBI';
        }

        // Daftar proses hanya dari dataset yang sedang dipilih.
        $prosesList = KmeansProses::where('status', 'berhasil')
            ->where('jenis_dataset', $jenisDataset)
            ->orderByDesc('versi')
            ->get();

        $prosesTerpilih = null;
        if ($prosesList->isNotEmpty()) {
            $prosesId       = $request->input('proses_id');
            $prosesTerpilih = $prosesId
                ? $prosesList->firstWhere('id', (int) $prosesId)
                : null;
            $prosesTerpilih = $prosesTerpilih ?? $prosesList->first();
        }

        $tahunList        = collect();
        $tahunTerpilih    = null;
        $normalisasi      = collect();
        $centroidAwal     = collect();
        $riwayat          = collect();
        $perhitunganJarak = collect();
        $hasilKmeans      = null;

        $counts       = [1 => 0, 2 => 0, 3 => 0, 'belum' => 0];
        $totalWilayah = 0;

        if ($prosesTerpilih) {
            $prosesId = $prosesTerpilih->id;

            $tahunList = KmeansHasilTahun::where('kmeans_proses_id', $prosesId)
                ->orderBy('tahun')
                ->pluck('tahun');

            $tahunTerpilih = $request->input('tahun');
            if (! $tahunTerpilih || ! $tahunList->contains((int) $tahunTerpilih)) {
                $tahunTerpilih = $tahunList->last();
            }

            if ($tahunTerpilih) {
                $hasilKmeans = KmeansHasilTahun::where('kmeans_proses_id', $prosesId)
                    ->where('tahun', $tahunTerpilih)
                    ->first();

                $normalisasi = KmeansNormalisasi::where('kmeans_proses_id', $prosesId)
                    ->where('tahun', $tahunTerpilih)
                    ->with('unitAnalisis')
                    ->orderBy('kmeans_unit_analisis_id')
                    ->get();

                $centroidAwal = KmeansCentroidAwal::where('kmeans_proses_id', $prosesId)
                    ->where('tahun', $tahunTerpilih)
                    ->orderBy('cluster')
                    ->get();

                $riwayat = KmeansRiwayatIterasi::where('kmeans_proses_id', $prosesId)
                    ->where('tahun', $tahunTerpilih)
                    ->orderBy('iterasi')
                    ->orderBy('cluster')
                    ->get();

                $perhitunganJarak = KmeansPerhitunganJarak::where('kmeans_proses_id', $prosesId)
                    ->where('tahun', $tahunTerpilih)
                    ->with('unitAnalisis')
                    ->orderBy('iterasi')
                    ->orderBy('kmeans_unit_analisis_id')
                    ->get();

                $hasilCounts = KmeansHasilCluster::where('kmeans_proses_id', $prosesId)
                    ->where('tahun', $tahunTerpilih)
                    ->selectRaw('cluster, COUNT(*) as total')
                    ->groupBy('cluster')
                    ->pluck('total', 'cluster');

                $totalWilayah = (int) $hasilCounts->sum();
                $counts       = [
                    1       => (int) $hasilCounts->get(1, 0),
                    2       => (int) $hasilCounts->get(2, 0),
                    3       => (int) $hasilCounts->get(3, 0),
                    'belum' => 0,
                ];
            }
        }

        return view('kmeans.perhitungan', compact(
            'prosesList',
            'prosesTerpilih',
            'normalisasi',
            'centroidAwal',
            'riwayat',
            'perhitunganJarak',
            'totalWilayah',
            'counts',
            'tahunList',
            'tahunTerpilih',
            'hasilKmeans',
            'jenisDataset'
        ));
    }

    public function prosesSumber(Request $request, \App\Services\KMeansSumberService $service)
    {
        $validated = $request->validate([
            'sumber'      => 'required|in:DIBI,ROB',
            'nama_proses' => 'required|string|max:255',
        ]);

        try {
            $hasil = $service->proses($validated['sumber'], $validated['nama_proses']);
        } catch (\Throwable $e) {
            return redirect()->route('dashboard')->with('error', 'Proses K-Means ' . $validated['sumber'] . ' gagal: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('success',
            'K-Means ' . $hasil['sumber'] . ' berhasil. Data diproses: ' . $hasil['jumlah_data'] . '; data dikecualikan: ' . $hasil['jumlah_data_dikecualikan'] . '.');
    }

}
