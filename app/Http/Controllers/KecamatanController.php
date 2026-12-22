<?php
namespace App\Http\Controllers;

use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KecamatanController extends Controller
{
    public function index()
    {
        $kecamatan = DB::table('wilayahs')
            ->select('kecamatan')
            ->selectRaw('COUNT(*) as total_data')
            ->selectRaw('COUNT(DISTINCT kelurahan) as total_kelurahan')
            ->selectRaw('SUM(CASE WHEN cluster = 1 THEN 1 ELSE 0 END) as cluster_tinggi')
            ->selectRaw('SUM(CASE WHEN cluster = 2 THEN 1 ELSE 0 END) as cluster_sedang')
            ->selectRaw('SUM(CASE WHEN cluster = 3 THEN 1 ELSE 0 END) as cluster_rendah')
            ->groupBy('kecamatan')
            ->orderBy('kecamatan')
            ->paginate(10);

        $totalData = DB::table('wilayahs')->count();

        $totalKecamatan = DB::table('kecamatans')->count();

        $totalCluster = DB::table('wilayahs')
            ->whereNotNull('cluster')
            ->count();

        return view('kecamatan.index', compact(
            'kecamatan',
            'totalData',
            'totalKecamatan',
            'totalCluster'
        ));
    }

    public function create()
    {
        return view('kecamatan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:kecamatans,nama',
        ]);

        Kecamatan::create($data);

        return redirect()->route('kecamatan.index')
            ->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    public function edit(Kecamatan $kecamatan)
    {
        return view('kecamatan.edit', compact('kecamatan'));
    }

    public function update(Request $request, Kecamatan $kecamatan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:kecamatans,nama,' . $kecamatan->id,
        ]);

        $kecamatan->update($data);

        return redirect()->route('kecamatan.index')
            ->with('success', 'Kecamatan berhasil diperbarui.');
    }

    public function destroy(Kecamatan $kecamatan)
    {
        $kecamatan->delete();

        return redirect()->route('kecamatan.index')
            ->with('success', 'Kecamatan berhasil dihapus.');
    }
}
