<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisBencanaController extends Controller
{
    /**
     * MENAMPILKAN DATA JENIS BENCANA
     */
    public function index(Request $request)
    {
        $keyword = $request->input('search');

        // Mengambil data per kejadian berdasarkan ID
        $dataBencana = DB::table('wilayahs')
            ->whereNotNull('jenis_banjir')
            ->whereRaw("TRIM(jenis_banjir) <> ''")
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('jenis_banjir', 'like', "%{$keyword}%")
                        ->orWhere('kecamatan', 'like', "%{$keyword}%")
                        ->orWhere('kelurahan', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Total kejadian bencana
        $totalKejadian = DB::table('wilayahs')
            ->whereNotNull('jenis_banjir')
            ->whereRaw("TRIM(jenis_banjir) <> ''")
            ->count();

        // Total jenis bencana
        $totalJenis = DB::table('wilayahs')
            ->whereNotNull('jenis_banjir')
            ->whereRaw("TRIM(jenis_banjir) <> ''")
            ->distinct()
            ->count('jenis_banjir');

        // Total kelurahan tercatat
        $totalKelurahan = DB::table('wilayahs')
            ->whereNotNull('jenis_banjir')
            ->whereRaw("TRIM(jenis_banjir) <> ''")
            ->distinct()
            ->count('kelurahan');

        return view('jenis-bencana.index', compact(
            'dataBencana',
            'totalKejadian',
            'totalJenis',
            'totalKelurahan',
            'keyword'
        ));
    }

    /**
     * FORM TAMBAH DATA
     */
    public function create()
    {
        return view('jenis-bencana.create');
    }

    /**
     * MENYIMPAN DATA BARU
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kecamatan'      => 'required|string|max:255',
            'kelurahan'      => 'required|string|max:255',
            'alamat'         => 'nullable|string',
            'jenis_banjir'   => 'required|string|max:255',
            'tinggi_air'     => 'nullable|integer|min:0',
            'kk_terdampak'   => 'nullable|integer|min:0',
            'jiwa_terdampak' => 'nullable|integer|min:0',
        ], [
            'kecamatan.required'     => 'Kecamatan wajib diisi.',
            'kelurahan.required'     => 'Kelurahan wajib diisi.',
            'jenis_banjir.required'  => 'Jenis bencana wajib diisi.',
            'tinggi_air.integer'     => 'Tinggi air harus berupa angka.',
            'kk_terdampak.integer'   => 'Jumlah KK harus berupa angka.',
            'jiwa_terdampak.integer' => 'Jumlah jiwa harus berupa angka.',
        ]);

        DB::table('wilayahs')->insert([
             ...$validated,
            'cluster'    => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('jenis-bencana.index')
            ->with('success', 'Data bencana berhasil ditambahkan.');
    }

    /**
     * FORM EDIT DATA
     */
    public function edit($id)
    {
        $data = DB::table('wilayahs')
            ->where('id', $id)
            ->first();

        if (! $data) {
            abort(404, 'Data bencana tidak ditemukan.');
        }

        return view('jenis-bencana.edit', compact('data'));
    }

    /**
     * MEMPERBARUI DATA
     */
    public function update(Request $request, $id)
    {
        $data = DB::table('wilayahs')
            ->where('id', $id)
            ->first();

        if (! $data) {
            abort(404, 'Data bencana tidak ditemukan.');
        }

        $validated = $request->validate([
            'kecamatan'      => 'required|string|max:255',
            'kelurahan'      => 'required|string|max:255',
            'alamat'         => 'nullable|string',
            'jenis_banjir'   => 'required|string|max:255',
            'tinggi_air'     => 'nullable|integer|min:0',
            'kk_terdampak'   => 'nullable|integer|min:0',
            'jiwa_terdampak' => 'nullable|integer|min:0',
        ], [
            'kecamatan.required'     => 'Kecamatan wajib diisi.',
            'kelurahan.required'     => 'Kelurahan wajib diisi.',
            'jenis_banjir.required'  => 'Jenis bencana wajib diisi.',
            'tinggi_air.integer'     => 'Tinggi air harus berupa angka.',
            'kk_terdampak.integer'   => 'Jumlah KK harus berupa angka.',
            'jiwa_terdampak.integer' => 'Jumlah jiwa harus berupa angka.',
        ]);

        DB::table('wilayahs')
            ->where('id', $id)
            ->update([
                 ...$validated,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('jenis-bencana.index')
            ->with('success', 'Data bencana berhasil diperbarui.');
    }

    /**
     * MENGHAPUS DATA
     */
    public function destroy($id)
    {
        $data = DB::table('wilayahs')
            ->where('id', $id)
            ->first();

        if (! $data) {
            abort(404, 'Data bencana tidak ditemukan.');
        }

        DB::table('wilayahs')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('jenis-bencana.index')
            ->with('success', 'Data bencana berhasil dihapus.');
    }
}
