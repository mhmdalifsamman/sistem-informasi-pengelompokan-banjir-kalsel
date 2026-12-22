<?php
namespace App\Http\Controllers;

use App\Models\KmeansProses;
use App\Models\KmeansUnitAnalisis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WilayahController extends Controller
{
    public function index(Request $request)
    {
        $dataset = strtoupper($request->query('dataset', 'DIBI'));

        if (! in_array($dataset, ['DIBI', 'ROB'], true)) {
            $dataset = 'DIBI';
        }

        $keyword = trim((string) $request->query('q', ''));
        $tahun   = $request->query('tahun');

        $proses = KmeansProses::query()
            ->where('jenis_dataset', $dataset)
            ->where('status', 'berhasil')
            ->orderByDesc('versi')
            ->first();

        $tahunList = KmeansUnitAnalisis::query()
            ->where('jenis_dataset', $dataset)
            ->when($dataset === 'ROB', fn($q) => $q->where('tahun', 2026))
            ->select('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        // Query dasar hanya berisi unit analisis dan filter.
        // Query ini dipakai terpisah untuk ringkasan dan tabel agar
        // SELECT agregat tidak tercampur dengan kolom non-agregat.
        $baseQuery = KmeansUnitAnalisis::query()
            ->where('kmeans_unit_analisis.jenis_dataset', $dataset)
            ->when($dataset === 'ROB', fn($q) => $q->where('kmeans_unit_analisis.tahun', 2026))
            ->when($tahun !== null && $tahun !== '', function ($q) use ($tahun) {
                $q->where('kmeans_unit_analisis.tahun', (int) $tahun);
            })
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($where) use ($keyword) {
                    $where->where('kmeans_unit_analisis.kabupaten_kota', 'like', "%{$keyword}%")
                        ->orWhere('kmeans_unit_analisis.kecamatan', 'like', "%{$keyword}%")
                        ->orWhere('kmeans_unit_analisis.kelurahan', 'like', "%{$keyword}%")
                        ->orWhere('kmeans_unit_analisis.kode_unit', 'like', "%{$keyword}%")
                        ->orWhereRaw('CAST(kmeans_unit_analisis.tahun AS CHAR) LIKE ?', ["%{$keyword}%"]);
                });
            });

        if ($dataset === 'DIBI') {
            $summary = (clone $baseQuery)
                ->selectRaw('
                    COUNT(*) as total_unit,
                    COALESCE(SUM(fitur_1), 0) as total_fitur_1,
                    COALESCE(SUM(fitur_2), 0) as total_fitur_2,
                    COALESCE(SUM(fitur_3), 0) as total_fitur_3
                ')
                ->first();
        } else {
            $summary = (clone $baseQuery)
                ->selectRaw('
                    COUNT(*) as total_unit,
                    COALESCE(MAX(fitur_1), 0) as total_fitur_1,
                    COALESCE(MAX(fitur_2), 0) as total_fitur_2,
                    0 as total_fitur_3
                ')
                ->first();
        }

        // Hitung jumlah unit yang sudah memiliki hasil cluster secara terpisah.
        // Cara ini kompatibel dengan MySQL ONLY_FULL_GROUP_BY.
        $totalTercluster = 0;

        if ($proses) {
            $totalTercluster = DB::table('kmeans_hasil_clusters as hc')
                ->join('kmeans_unit_analisis as ua', 'ua.id', '=', 'hc.kmeans_unit_analisis_id')
                ->where('hc.kmeans_proses_id', $proses->id)
                ->where('ua.jenis_dataset', $dataset)
                ->when($dataset === 'ROB', fn($q) => $q->where('ua.tahun', 2026))
                ->when($tahun !== null && $tahun !== '', fn($q) => $q->where('ua.tahun', (int) $tahun))
                ->when($keyword !== '', function ($q) use ($keyword) {
                    $q->where(function ($where) use ($keyword) {
                        $where->where('ua.kabupaten_kota', 'like', "%{$keyword}%")
                            ->orWhere('ua.kecamatan', 'like', "%{$keyword}%")
                            ->orWhere('ua.kelurahan', 'like', "%{$keyword}%")
                            ->orWhere('ua.kode_unit', 'like', "%{$keyword}%")
                            ->orWhereRaw('CAST(ua.tahun AS CHAR) LIKE ?', ["%{$keyword}%"]);
                    });
                })
                ->count();
        }

        $summary->total_tercluster = $totalTercluster;

        // Query tabel mengambil hasil cluster dari proses berhasil terbaru.
        $query = (clone $baseQuery)
            ->select('kmeans_unit_analisis.*');

        if ($proses) {
            $query->leftJoin('kmeans_hasil_clusters as hasil_cluster', function ($join) use ($proses) {
                $join->on('hasil_cluster.kmeans_unit_analisis_id', '=', 'kmeans_unit_analisis.id')
                    ->where('hasil_cluster.kmeans_proses_id', '=', $proses->id);
            })->addSelect('hasil_cluster.cluster');
        } else {
            $query->addSelect(DB::raw('NULL as cluster'));
        }

        $data = $query
            ->orderBy('kmeans_unit_analisis.tahun', 'desc')
            ->orderBy('kmeans_unit_analisis.kabupaten_kota')
            ->orderBy('kmeans_unit_analisis.kecamatan')
            ->orderBy('kmeans_unit_analisis.kelurahan')
            ->paginate(15)
            ->withQueryString();

        return view('wilayah.index', compact(
            'data',
            'summary',
            'dataset',
            'tahun',
            'tahunList',
            'keyword',
            'proses'
        ));
    }
}
