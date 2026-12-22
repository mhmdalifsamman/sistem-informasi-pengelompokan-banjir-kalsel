<?php
namespace App\Http\Controllers;

use App\Models\KmeansHasilCluster;
use App\Models\KmeansHasilTahun;
use App\Models\KmeansProses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class PetaController extends Controller
{
    private const LABEL = [
        1 => [
            'nama'  => 'Cluster 1 (Tinggi)',
            'warna' => '#ef4444',
        ],
        2 => [
            'nama'  => 'Cluster 2 (Sedang)',
            'warna' => '#f59e0b',
        ],
        3 => [
            'nama'  => 'Cluster 3 (Rendah)',
            'warna' => '#16a34a',
        ],
    ];

    /**
     * Menampilkan halaman peta.
     */
    public function index()
    {
        $prosesList = KmeansProses::where('status', 'berhasil')
            ->orderByDesc('versi')
            ->get();

        $prosesId = request('proses_id');

        $prosesTerpilih = $prosesId
            ? $prosesList->firstWhere('id', (int) $prosesId)
            : null;

        $prosesTerpilih = $prosesTerpilih ?? $prosesList->first();

        $tahun         = collect();
        $tahunTerpilih = null;

        if ($prosesTerpilih) {
            $tahun = KmeansHasilTahun::where(
                'kmeans_proses_id',
                $prosesTerpilih->id
            )
                ->orderByDesc('tahun')
                ->get();

            $tahunDiminta = request('tahun');

            $tahunTerpilih = $tahunDiminta
                ? $tahun->firstWhere('tahun', (int) $tahunDiminta)
                : null;

            $tahunTerpilih = $tahunTerpilih ?? $tahun->first();
        }

        return view('peta.index', compact(
            'prosesList',
            'prosesTerpilih',
            'tahun',
            'tahunTerpilih'
        ));
    }

    /**
     * Mengambil data hasil clustering untuk peta.
     */
    public function data(Request $request)
    {
        $validated = $request->validate([
            'proses_id' => 'required|integer',
            'tahun_id'  => 'required|integer',
            'cluster'   => 'nullable|in:1,2,3',
        ]);

        // Memastikan proses tersedia dan berhasil.
        $proses = KmeansProses::where('status', 'berhasil')
            ->findOrFail($validated['proses_id']);

        // Memastikan tahun tersedia pada proses terpilih.
        $tahunTersedia = KmeansHasilTahun::where(
            'kmeans_proses_id',
            $proses->id
        )
            ->where('tahun', $validated['tahun_id'])
            ->exists();

        abort_unless($tahunTersedia, 404);

        // Mengambil hasil cluster melalui relasi unitAnalisis.
        $semua = KmeansHasilCluster::with('unitAnalisis')
            ->where('kmeans_proses_id', $proses->id)
            ->where('tahun', $validated['tahun_id'])
            ->get();

        // Total seluruh unit analisis.
        $total = $semua->count();

        // Menghitung statistik seluruh cluster.
        $stat = [];

        foreach (self::LABEL as $no => $info) {
            $jumlah = $semua->where('cluster', $no)->count();

            $stat[] = [
                'cluster' => $no,
                'nama'    => $info['nama'],
                'jumlah'  => $jumlah,
                'persen'  => $total > 0
                    ? round(($jumlah / $total) * 100, 2)
                    : 0,
            ];
        }

        $jenisDataset    = strtoupper((string) $proses->jenis_dataset);
        $clusterTerpilih = $validated['cluster'] ?? null;
        $hasilTerpilih   = $semua->when(
            ! empty($clusterTerpilih),
            fn($collection) => $collection->where('cluster', (int) $clusterTerpilih)
        );

        $titik              = collect();
        $poligon            = ['type' => 'FeatureCollection', 'features' => []];
        $titikTidakTersedia = 0;

        if ($jenisDataset === 'ROB') {
            $pathGeoJson = public_path('geojson/batas_kelurahan_banjarmasin.geojson');
            abort_unless(File::exists($pathGeoJson), 404, 'GeoJSON batas kelurahan ROB tidak ditemukan.');
            $geo = json_decode(File::get($pathGeoJson), true);
            abort_unless(is_array($geo) && isset($geo['features']) && is_array($geo['features']), 500, 'GeoJSON batas kelurahan tidak valid.');

            $clusterKelurahan = $hasilTerpilih->mapWithKeys(function ($hasil) {
                $unit = $hasil->unitAnalisis;
                if (! $unit || trim((string) $unit->kelurahan) === '') {
                    return [];
                }

                return [mb_strtolower(trim($unit->kelurahan)) => (int) $hasil->cluster];
            });

            $fitur = [];
            foreach ($geo['features'] as $feature) {
                $props         = $feature['properties'] ?? [];
                $namaKelurahan = trim((string) ($props['WADMKD'] ?? $props['NAMOBJ'] ?? ''));
                $namaKecamatan = trim((string) ($props['WADMKC'] ?? ''));
                $cluster       = $clusterKelurahan->get(mb_strtolower($namaKelurahan));
                if (! $cluster || ! isset(self::LABEL[$cluster]) || empty($feature['geometry'])) {
                    continue;
                }

                $fitur[] = [
                    'type'       => 'Feature',
                    'geometry'   => $feature['geometry'],
                    'properties' => [
                        'kelurahan'      => $namaKelurahan,
                        'kecamatan'      => $namaKecamatan,
                        'kabupaten_kota' => 'Kota Banjarmasin',
                        'cluster'        => $cluster,
                        'warna'          => self::LABEL[$cluster]['warna'],
                        'label'          => self::LABEL[$cluster]['nama'],
                    ],
                ];
            }
            $poligon['features'] = $fitur;
            $titikTidakTersedia  = max(0, $hasilTerpilih->count() - count($fitur));
        } else {
            $masterKabupatenKota = DB::table('kabupaten_kotas')
                ->where('provinsi_id', 1)
                ->get(['nama', 'tipe', 'latitude', 'longitude'])
                ->keyBy('nama');

            $titik = $hasilTerpilih->map(function ($hasil) use ($masterKabupatenKota) {
                $unit = $hasil->unitAnalisis;
                if (! $unit) {
                    return null;
                }

                $namaUnit   = trim((string) $unit->kabupaten_kota);
                $namaMaster = match ($namaUnit) {
                    'Kota Banjarbaru'  => 'Banjarbaru',
                    'Kota Banjarmasin' => 'Banjarmasin',
                    default            => $namaUnit,
                };
                $wilayah = $masterKabupatenKota->get($namaMaster);
                if (! $wilayah || ! is_numeric($wilayah->latitude) || ! is_numeric($wilayah->longitude)) {
                    return null;
                }

                $lat = (float) $wilayah->latitude;
                $lng = (float) $wilayah->longitude;
                if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
                    return null;
                }

                $cluster = (int) $hasil->cluster;
                if (! isset(self::LABEL[$cluster])) {
                    return null;
                }

                return [
                    'kabupaten_kota' => $namaMaster,
                    'tipe'           => $wilayah->tipe,
                    'lat'            => $lat,
                    'lng'            => $lng,
                    'cluster'        => $cluster,
                    'warna'          => self::LABEL[$cluster]['warna'],
                    'label'          => self::LABEL[$cluster]['nama'],
                ];
            })->filter()->values();
            $titikTidakTersedia = $hasilTerpilih->count() - $titik->count();
        }

        return response()->json([
            'proses_id'            => $proses->id,
            'versi'                => $proses->versi,
            'nama_proses'          => $proses->nama_proses,
            'tahun'                => (int) $validated['tahun_id'],
            'total'                => $total,
            'stat'                 => $stat,
            'jenis_dataset'        => $jenisDataset,
            'titik'                => $titik,
            'poligon'              => $poligon,
            'titik_tidak_tersedia' => $titikTidakTersedia,
        ]);
    }
}
