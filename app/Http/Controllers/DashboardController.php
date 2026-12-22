<?php
namespace App\Http\Controllers;

use App\Models\KmeansHasilCluster;
use App\Models\KmeansProses;

class DashboardController extends Controller
{
    public function index()
    {
        $prosesDibi = KmeansProses::where('status', 'berhasil')
            ->where('jenis_dataset', 'DIBI')
            ->orderByDesc('versi')
            ->first();

        $prosesRob = KmeansProses::where('status', 'berhasil')
            ->where('jenis_dataset', 'ROB')
            ->orderByDesc('versi')
            ->first();

        $ambilRingkasan = function ($proses) {
            $counts = collect();

            if ($proses) {
                $counts = KmeansHasilCluster::where('kmeans_proses_id', $proses->id)
                    ->selectRaw('cluster, COUNT(*) as total')
                    ->groupBy('cluster')
                    ->pluck('total', 'cluster');
            }

            $total = (int) $counts->sum();

            return [
                'proses' => $proses,
                'total'  => $total,
                'tinggi' => (int) $counts->get(1, 0),
                'sedang' => (int) $counts->get(2, 0),
                'rendah' => (int) $counts->get(3, 0),
            ];
        };

        $ringkasanSumber = [
            'DIBI' => $ambilRingkasan($prosesDibi),
            'ROB'  => $ambilRingkasan($prosesRob),
        ];

        // Statistik utama dan grafik lama pada dashboard khusus menampilkan DIBI.
        // ROB ditampilkan pada kartu model tersendiri agar dua model tidak tercampur.
        $total  = $ringkasanSumber['DIBI']['total'];
        $tinggi = $ringkasanSumber['DIBI']['tinggi'];
        $sedang = $ringkasanSumber['DIBI']['sedang'];
        $rendah = $ringkasanSumber['DIBI']['rendah'];

        $persenTinggi = $total > 0 ? ($tinggi / $total) * 100 : 0;
        $persenSedang = $total > 0 ? ($sedang / $total) * 100 : 0;
        $persenRendah = $total > 0 ? ($rendah / $total) * 100 : 0;

        return view('dashboard', compact(
            'total', 'tinggi', 'sedang', 'rendah',
            'persenTinggi', 'persenSedang', 'persenRendah',
            'prosesDibi', 'prosesRob', 'ringkasanSumber'
        ));
    }
}
