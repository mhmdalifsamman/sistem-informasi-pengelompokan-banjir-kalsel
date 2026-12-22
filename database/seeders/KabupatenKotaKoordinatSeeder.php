<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KabupatenKotaKoordinatSeeder extends Seeder
{
    public function run(): void
    {
        $koordinat = [
            'Balangan'            => [-2.2866784, 115.6209629],
            'Banjar'              => [-3.2792371, 115.0293347],
            'Barito Kuala'        => [-3.0115533, 114.6735120],
            'Hulu Sungai Selatan' => [-2.7181249, 115.1609244],
            'Hulu Sungai Tengah'  => [-2.6176786, 115.4300174],
            'Hulu Sungai Utara'   => [-2.4244408, 115.1615390],
            'Banjarbaru'          => [-3.4739920, 114.7850599],
            'Banjarmasin'         => [-3.3247212, 114.5975222],
            'Kotabaru'            => [-2.7949639, 115.8589015],
            'Tabalong'            => [-1.8360417, 115.5154335],
            'Tanah Bumbu'         => [-3.4333220, 115.6990339],
            'Tanah Laut'          => [-3.8441475, 114.9890636],
            'Tapin'               => [-2.8613636, 115.0082826],
        ];

        DB::transaction(function () use ($koordinat) {

            $provinsi = DB::table('provinsis')
                ->where('nama', 'Kalimantan Selatan')
                ->first();

            if (! $provinsi) {
                throw new RuntimeException(
                    'Provinsi Kalimantan Selatan tidak ditemukan.'
                );
            }

            foreach ($koordinat as $nama => [$lat, $lng]) {

                $query = DB::table('kabupaten_kotas')
                    ->where('provinsi_id', $provinsi->id)
                    ->where('nama', $nama);

                if (! $query->exists()) {
                    throw new RuntimeException(
                        "Data kabupaten/kota {$nama} tidak ditemukan."
                    );
                }

                $query->update([
                    'latitude'   => $lat,
                    'longitude'  => $lng,
                    'updated_at' => now(),
                ]);
            }
        });
    }
}
