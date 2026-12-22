<?php
namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\Kelurahan;
use Illuminate\Http\Request;

class KelurahanController extends Controller
{
    public function index()
    {
        $kelurahans = \Illuminate\Support\Facades\DB::table('wilayahs')
            ->select('kelurahan', 'kecamatan')
            ->selectRaw('COUNT(*) as total_data')
            ->selectRaw('SUM(CASE WHEN cluster = 1 THEN 1 ELSE 0 END) as cluster_tinggi')
            ->selectRaw('SUM(CASE WHEN cluster = 2 THEN 1 ELSE 0 END) as cluster_sedang')
            ->selectRaw('SUM(CASE WHEN cluster = 3 THEN 1 ELSE 0 END) as cluster_rendah')
            ->selectRaw('SUM(CASE WHEN cluster IS NOT NULL THEN 1 ELSE 0 END) as total_cluster')
            ->whereNotNull('kelurahan')
            ->groupBy('kelurahan', 'kecamatan')
            ->orderBy('kecamatan')
            ->orderBy('kelurahan')
            ->paginate(15);

        $totalKelurahan = \Illuminate\Support\Facades\DB::table('wilayahs')
            ->whereNotNull('kelurahan')
            ->distinct()
            ->count('kelurahan');

        $totalData = \Illuminate\Support\Facades\DB::table('wilayahs')
            ->whereNotNull('kelurahan')
            ->count();

        $totalCluster = \Illuminate\Support\Facades\DB::table('wilayahs')
            ->whereNotNull('kelurahan')
            ->whereNotNull('cluster')
            ->count();

        return view('kelurahan.index', compact(
            'kelurahans',
            'totalKelurahan',
            'totalData',
            'totalCluster'
        ));
    }

    public function create()
    {
        $kecamatans = Kecamatan::all();

        return view('kelurahan.create', compact('kecamatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'         => 'required|string|max:255',
            'kecamatan_id' => 'required|exists:kecamatans,id',
        ]);

        Kelurahan::create($request->only('nama', 'kecamatan_id'));

        return redirect()->route('kelurahan.index')
            ->with('success', 'Data kelurahan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kelurahan  = Kelurahan::findOrFail($id);
        $kecamatans = Kecamatan::all();

        return view('kelurahan.edit', compact('kelurahan', 'kecamatans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'         => 'required|string|max:255',
            'kecamatan_id' => 'required|exists:kecamatans,id',
        ]);

        $kelurahan = Kelurahan::findOrFail($id);
        $kelurahan->update($request->only('nama', 'kecamatan_id'));

        return redirect()->route('kelurahan.index')
            ->with('success', 'Data kelurahan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kelurahan = Kelurahan::findOrFail($id);
        $kelurahan->delete();

        return redirect()->route('kelurahan.index')
            ->with('success', 'Data kelurahan berhasil dihapus.');
    }
}
