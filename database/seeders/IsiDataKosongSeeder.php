<?php
namespace Database\Seeders;

use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class IsiDataKosongSeeder extends Seeder
{
    public function run(): void
    {
        $dummy = [
            ['Banjarmasin Utara', 'Alalak Utara'],
            ['Banjarmasin Utara', 'Sungai Jingah'],
            ['Banjarmasin Timur', 'Kuripan'],
            ['Banjarmasin Timur', 'Pemurus Dalam'],
            ['Banjarmasin Tengah', 'Kertak Baru Ilir'],
            ['Banjarmasin Tengah', 'Pasar Lama'],
            ['Banjarmasin Barat', 'Basirih'],
            ['Banjarmasin Barat', 'Teluk Tiram'],
            ['Banjarmasin Selatan', 'Murung Raya'],
            ['Banjarmasin Selatan', 'Kelayan Selatan'],
        ];

        $kosong = Wilayah::whereNull('kecamatan')
            ->orWhere('kecamatan', '')
            ->orWhereNull('kelurahan')
            ->orWhere('kelurahan', '')
            ->get();

        $i = 0;

        foreach ($kosong as $w) {

            $data = $dummy[$i % count($dummy)];

            $w->kecamatan      = $data[0];
            $w->kelurahan      = $data[1];
            $w->jenis_banjir   = 'Banjir ROB';
            $w->tinggi_air     = rand(10, 80);
            $w->kk_terdampak   = rand(5, 150);
            $w->jiwa_terdampak = rand(10, 400);

            $w->save();

            $i++;
        }

        $this->command->info('Data kosong berhasil diisi data dummy.');
    }
}
