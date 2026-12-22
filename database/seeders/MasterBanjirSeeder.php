<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterBanjirSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('m_kabupaten_kota')->upsert(
            [
            ['id_kabupaten_kota' => 1, 'nama_kabupaten_kota' => 'Balangan', 'jenis_wilayah' => 'Kabupaten'],
            ['id_kabupaten_kota' => 2, 'nama_kabupaten_kota' => 'Banjar', 'jenis_wilayah' => 'Kabupaten'],
            ['id_kabupaten_kota' => 3, 'nama_kabupaten_kota' => 'Barito Kuala', 'jenis_wilayah' => 'Kabupaten'],
            ['id_kabupaten_kota' => 4, 'nama_kabupaten_kota' => 'Hulu Sungai Selatan', 'jenis_wilayah' => 'Kabupaten'],
            ['id_kabupaten_kota' => 5, 'nama_kabupaten_kota' => 'Hulu Sungai Tengah', 'jenis_wilayah' => 'Kabupaten'],
            ['id_kabupaten_kota' => 6, 'nama_kabupaten_kota' => 'Hulu Sungai Utara', 'jenis_wilayah' => 'Kabupaten'],
            ['id_kabupaten_kota' => 7, 'nama_kabupaten_kota' => 'Kota Banjarbaru', 'jenis_wilayah' => 'Kota'],
            ['id_kabupaten_kota' => 8, 'nama_kabupaten_kota' => 'Kota Banjarmasin', 'jenis_wilayah' => 'Kota'],
            ['id_kabupaten_kota' => 9, 'nama_kabupaten_kota' => 'Kotabaru', 'jenis_wilayah' => 'Kabupaten'],
            ['id_kabupaten_kota' => 10, 'nama_kabupaten_kota' => 'Tabalong', 'jenis_wilayah' => 'Kabupaten'],
            ['id_kabupaten_kota' => 11, 'nama_kabupaten_kota' => 'Tanah Bumbu', 'jenis_wilayah' => 'Kabupaten'],
            ['id_kabupaten_kota' => 12, 'nama_kabupaten_kota' => 'Tanah Laut', 'jenis_wilayah' => 'Kabupaten'],
            ['id_kabupaten_kota' => 13, 'nama_kabupaten_kota' => 'Tapin', 'jenis_wilayah' => 'Kabupaten']
        ],
            ['id_kabupaten_kota'],
            ['nama_kabupaten_kota', 'jenis_wilayah']
        );

        DB::table('m_kecamatan')->upsert(
            [
            ['id_kecamatan' => 1, 'id_kabupaten_kota' => 8, 'nama_kecamatan' => 'Banjarmasin Barat'],
            ['id_kecamatan' => 2, 'id_kabupaten_kota' => 8, 'nama_kecamatan' => 'Banjarmasin Selatan'],
            ['id_kecamatan' => 3, 'id_kabupaten_kota' => 8, 'nama_kecamatan' => 'Banjarmasin Tengah'],
            ['id_kecamatan' => 4, 'id_kabupaten_kota' => 8, 'nama_kecamatan' => 'Banjarmasin Timur'],
            ['id_kecamatan' => 5, 'id_kabupaten_kota' => 8, 'nama_kecamatan' => 'Banjarmasin Utara']
        ],
            ['id_kecamatan'],
            ['id_kabupaten_kota', 'nama_kecamatan']
        );

        DB::table('m_kelurahan')->upsert(
            [
            ['id_kelurahan' => 1, 'id_kecamatan' => 5, 'nama_kelurahan' => 'Alalak Selatan'],
            ['id_kelurahan' => 2, 'id_kecamatan' => 5, 'nama_kelurahan' => 'Alalak Tengah'],
            ['id_kelurahan' => 3, 'id_kecamatan' => 5, 'nama_kelurahan' => 'Alalak Utara'],
            ['id_kelurahan' => 4, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Antasan Besar'],
            ['id_kelurahan' => 5, 'id_kecamatan' => 5, 'nama_kelurahan' => 'Antasan Kecil Timur'],
            ['id_kelurahan' => 6, 'id_kecamatan' => 4, 'nama_kelurahan' => 'Banua Anyar'],
            ['id_kelurahan' => 7, 'id_kecamatan' => 1, 'nama_kelurahan' => 'Basirih'],
            ['id_kelurahan' => 8, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Basirih Selatan'],
            ['id_kelurahan' => 9, 'id_kecamatan' => 1, 'nama_kelurahan' => 'Belitung Selatan'],
            ['id_kelurahan' => 10, 'id_kecamatan' => 1, 'nama_kelurahan' => 'Belitung Utara'],
            ['id_kelurahan' => 11, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Gadang'],
            ['id_kelurahan' => 12, 'id_kecamatan' => 4, 'nama_kelurahan' => 'Karang Mekar'],
            ['id_kelurahan' => 13, 'id_kecamatan' => 4, 'nama_kelurahan' => 'Kebun Bunga'],
            ['id_kelurahan' => 14, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Kelayan Barat'],
            ['id_kelurahan' => 15, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Kelayan Dalam'],
            ['id_kelurahan' => 16, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Kelayan Selatan'],
            ['id_kelurahan' => 17, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Kelayan Tengah'],
            ['id_kelurahan' => 18, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Kelayan Timur'],
            ['id_kelurahan' => 19, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Kertak Baru Ilir'],
            ['id_kelurahan' => 20, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Kertak Baru Ulu'],
            ['id_kelurahan' => 21, 'id_kecamatan' => 1, 'nama_kelurahan' => 'Kuin Cerucuk'],
            ['id_kelurahan' => 22, 'id_kecamatan' => 1, 'nama_kelurahan' => 'Kuin Selatan'],
            ['id_kelurahan' => 23, 'id_kecamatan' => 5, 'nama_kelurahan' => 'Kuin Utara'],
            ['id_kelurahan' => 24, 'id_kecamatan' => 4, 'nama_kelurahan' => 'Kuripan'],
            ['id_kelurahan' => 25, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Mantuil'],
            ['id_kelurahan' => 26, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Mawar'],
            ['id_kelurahan' => 27, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Melayu'],
            ['id_kelurahan' => 28, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Murung Raya'],
            ['id_kelurahan' => 29, 'id_kecamatan' => 5, 'nama_kelurahan' => 'Pangeran'],
            ['id_kelurahan' => 30, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Pasar Lama'],
            ['id_kelurahan' => 31, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Pekapuran Laut'],
            ['id_kelurahan' => 32, 'id_kecamatan' => 4, 'nama_kelurahan' => 'Pekapuran Raya'],
            ['id_kelurahan' => 33, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Pekauman'],
            ['id_kelurahan' => 34, 'id_kecamatan' => 1, 'nama_kelurahan' => 'Pelambuan'],
            ['id_kelurahan' => 35, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Pemurus Baru'],
            ['id_kelurahan' => 36, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Pemurus Dalam'],
            ['id_kelurahan' => 37, 'id_kecamatan' => 4, 'nama_kelurahan' => 'Pemurus Luar'],
            ['id_kelurahan' => 38, 'id_kecamatan' => 4, 'nama_kelurahan' => 'Pengambangan'],
            ['id_kelurahan' => 39, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Seberang Mesjid'],
            ['id_kelurahan' => 40, 'id_kecamatan' => 5, 'nama_kelurahan' => 'Sungai Andai'],
            ['id_kelurahan' => 41, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Sungai Baru'],
            ['id_kelurahan' => 42, 'id_kecamatan' => 4, 'nama_kelurahan' => 'Sungai Bilu'],
            ['id_kelurahan' => 43, 'id_kecamatan' => 5, 'nama_kelurahan' => 'Sungai Jingah'],
            ['id_kelurahan' => 44, 'id_kecamatan' => 4, 'nama_kelurahan' => 'Sungai Lulut'],
            ['id_kelurahan' => 45, 'id_kecamatan' => 5, 'nama_kelurahan' => 'Sungai Miai'],
            ['id_kelurahan' => 46, 'id_kecamatan' => 5, 'nama_kelurahan' => 'Surgi Mufti'],
            ['id_kelurahan' => 47, 'id_kecamatan' => 2, 'nama_kelurahan' => 'Tanjung Pagar'],
            ['id_kelurahan' => 48, 'id_kecamatan' => 1, 'nama_kelurahan' => 'Telaga Biru'],
            ['id_kelurahan' => 49, 'id_kecamatan' => 1, 'nama_kelurahan' => 'Telawang'],
            ['id_kelurahan' => 50, 'id_kecamatan' => 3, 'nama_kelurahan' => 'Teluk Dalam'],
            ['id_kelurahan' => 51, 'id_kecamatan' => 1, 'nama_kelurahan' => 'Teluk Tiram']
        ],
            ['id_kelurahan'],
            ['id_kecamatan', 'nama_kelurahan']
        );

        DB::table('m_jenis_bencana')->upsert(
            [
            ['id_jenis_bencana' => 1, 'nama_jenis_asli' => 'Banjir', 'kategori_baku' => 'Banjir'],
            ['id_jenis_bencana' => 2, 'nama_jenis_asli' => 'Banjir Kiriman dan ROB', 'kategori_baku' => 'Banjir Kiriman & ROB'],
            ['id_jenis_bencana' => 3, 'nama_jenis_asli' => 'AIR PASANG', 'kategori_baku' => 'Banjir ROB / Pasang Surut'],
            ['id_jenis_bencana' => 4, 'nama_jenis_asli' => 'Air Pasang Surut', 'kategori_baku' => 'Banjir ROB / Pasang Surut'],
            ['id_jenis_bencana' => 5, 'nama_jenis_asli' => 'Banjir ROB', 'kategori_baku' => 'Banjir ROB / Pasang Surut'],
            ['id_jenis_bencana' => 6, 'nama_jenis_asli' => 'Banjir ROB dan Genangan', 'kategori_baku' => 'Banjir ROB / Pasang Surut'],
            ['id_jenis_bencana' => 7, 'nama_jenis_asli' => 'PASANG ROB', 'kategori_baku' => 'Banjir ROB / Pasang Surut'],
            ['id_jenis_bencana' => 8, 'nama_jenis_asli' => 'Curah Hujan', 'kategori_baku' => 'Curah Hujan'],
            ['id_jenis_bencana' => 9, 'nama_jenis_asli' => 'Karna air hujan', 'kategori_baku' => 'Curah Hujan'],
            ['id_jenis_bencana' => 10, 'nama_jenis_asli' => 'AIR MENGGENANG,JALAN PEMUKIMAN ,,TIDAK ADA DRAINASE', 'kategori_baku' => 'Genangan / Drainase'],
            ['id_jenis_bencana' => 11, 'nama_jenis_asli' => 'AIR MENGGENANG,JALAN PEMUKIMAN ,JALAN TINGGI DARI RUMAH,TIDAK ADA DRAINASE', 'kategori_baku' => 'Genangan / Drainase'],
            ['id_jenis_bencana' => 12, 'nama_jenis_asli' => 'AIR MENGGENANG,JALAN PEMUKIMAN TIDAK ADA DRAINASE', 'kategori_baku' => 'Genangan / Drainase'],
            ['id_jenis_bencana' => 13, 'nama_jenis_asli' => 'DRAINASE TIDAK BERFUNGSI & AIR PASANG', 'kategori_baku' => 'Genangan / Drainase'],
            ['id_jenis_bencana' => 14, 'nama_jenis_asli' => 'JALAN PEMUKIMAN TIDAK ADA DRAINASE', 'kategori_baku' => 'Genangan / Drainase'],
            ['id_jenis_bencana' => 15, 'nama_jenis_asli' => 'JALAN RAYA TAMBAH TINGGI DARI PEMUKIMAN', 'kategori_baku' => 'Genangan / Drainase'],
            ['id_jenis_bencana' => 16, 'nama_jenis_asli' => 'JALAN RAYA TAMBAH TINGGI DARI PEMUKIMAN DAN ADA YG SEDANG KARENA ASPAL JALAN NYA RENDAH', 'kategori_baku' => 'Genangan / Drainase'],
            ['id_jenis_bencana' => 17, 'nama_jenis_asli' => 'CURAH HUJAN DAN AIR PASANG', 'kategori_baku' => 'Hujan & Pasang Surut'],
            ['id_jenis_bencana' => 18, 'nama_jenis_asli' => 'CURAH HUJAN TINGI DAN AIR PASANG', 'kategori_baku' => 'Hujan & Pasang Surut'],
            ['id_jenis_bencana' => 19, 'nama_jenis_asli' => 'CURAH HUJAN, AIR PASANG DAN DRAINASE BUNTU', 'kategori_baku' => 'Hujan & Pasang Surut'],
            ['id_jenis_bencana' => 20, 'nama_jenis_asli' => 'Hujan dan Air Pasang Surat', 'kategori_baku' => 'Hujan & Pasang Surut'],
            ['id_jenis_bencana' => 21, 'nama_jenis_asli' => 'Hujan dan Air Pasang Surat sungai Batang 27 / sungai Martapura/Begau', 'kategori_baku' => 'Hujan & Pasang Surut'],
            ['id_jenis_bencana' => 22, 'nama_jenis_asli' => 'Hujan dan Air Pasang Surut', 'kategori_baku' => 'Hujan & Pasang Surut'],
            ['id_jenis_bencana' => 23, 'nama_jenis_asli' => 'Karna air hujan dan ROB', 'kategori_baku' => 'Hujan & Pasang Surut']
        ],
            ['id_jenis_bencana'],
            ['nama_jenis_asli', 'kategori_baku']
        );

        DB::table('m_sumber_data')->upsert(
            [
            ['id_sumber' => 1, 'nama_sumber' => 'DIBI BNPB 2008-2026', 'periode_data' => '2008-2026', 'is_simulasi' => 'Tidak', 'keterangan' => 'Data Informasi Bencana Indonesia; level kabupaten/kota; korban dan kerusakan'],
            ['id_sumber' => 2, 'nama_sumber' => 'Data Banjir 2026 - ROB', 'periode_data' => '2026', 'is_simulasi' => 'Tidak', 'keterangan' => 'Data lokasi dan karakteristik genangan ROB; level kelurahan'],
            ['id_sumber' => 3, 'nama_sumber' => 'WebGIS InaRISK Kalsel - Lapor Kejadian', 'periode_data' => 'Laporan WebGIS 2026 (tahun laporan; bukan selalu tahun kejadian)', 'is_simulasi' => 'Tidak', 'keterangan' => 'Laporan kejadian; variabel belum lengkap'],
            ['id_sumber' => 4, 'nama_sumber' => 'DATA SIMULASI — BUKAN SUMBER LAPANGAN', 'periode_data' => 'DATA SIMULASI — PENGUJIAN APLIKASI (BUKAN KEJADIAN NYATA)', 'is_simulasi' => 'Ya', 'keterangan' => 'Khusus uji tampilan; tidak digunakan dalam analisis penelitian']
        ],
            ['id_sumber'],
            ['nama_sumber', 'periode_data', 'is_simulasi', 'keterangan']
        );

        DB::table('m_model_cluster')->upsert(
            [
            ['id_model_cluster' => 1, 'id_sumber' => 1, 'nama_model' => 'DIBI - dampak korban dan kerusakan', 'label_cluster' => 'Cluster 1', 'nomor_cluster' => 1],
            ['id_model_cluster' => 2, 'id_sumber' => 1, 'nama_model' => 'DIBI - dampak korban dan kerusakan', 'label_cluster' => 'Cluster 2', 'nomor_cluster' => 2],
            ['id_model_cluster' => 3, 'id_sumber' => 1, 'nama_model' => 'DIBI - dampak korban dan kerusakan', 'label_cluster' => 'Cluster 3', 'nomor_cluster' => 3],
            ['id_model_cluster' => 4, 'id_sumber' => 2, 'nama_model' => 'ROB - lokasi dan karakteristik genangan', 'label_cluster' => 'Cluster 1', 'nomor_cluster' => 1],
            ['id_model_cluster' => 5, 'id_sumber' => 2, 'nama_model' => 'ROB - lokasi dan karakteristik genangan', 'label_cluster' => 'Cluster 2', 'nomor_cluster' => 2],
            ['id_model_cluster' => 6, 'id_sumber' => 2, 'nama_model' => 'ROB - lokasi dan karakteristik genangan', 'label_cluster' => 'Cluster 3', 'nomor_cluster' => 3],
            ['id_model_cluster' => 7, 'id_sumber' => 3, 'nama_model' => 'WebGIS - laporan banjir (menunggu kelengkapan variabel)', 'label_cluster' => 'Belum diklaster', 'nomor_cluster' => null],
            ['id_model_cluster' => 8, 'id_sumber' => 4, 'nama_model' => 'DATA SIMULASI — KHUSUS UJI TAMPILAN; TIDAK DIGUNAKAN DALAM ANALISIS PENELITIAN', 'label_cluster' => 'SIMULASI — Risiko Rendah', 'nomor_cluster' => 3],
            ['id_model_cluster' => 9, 'id_sumber' => 4, 'nama_model' => 'DATA SIMULASI — KHUSUS UJI TAMPILAN; TIDAK DIGUNAKAN DALAM ANALISIS PENELITIAN', 'label_cluster' => 'SIMULASI — Risiko Sedang', 'nomor_cluster' => 2]
        ],
            ['id_model_cluster'],
            ['id_sumber', 'nama_model', 'label_cluster', 'nomor_cluster']
        );

        DB::table('m_tahun')->upsert(
            [
            ['id_tahun' => 1, 'tahun' => 2008],
            ['id_tahun' => 2, 'tahun' => 2009],
            ['id_tahun' => 3, 'tahun' => 2010],
            ['id_tahun' => 4, 'tahun' => 2011],
            ['id_tahun' => 5, 'tahun' => 2012],
            ['id_tahun' => 6, 'tahun' => 2013],
            ['id_tahun' => 7, 'tahun' => 2014],
            ['id_tahun' => 8, 'tahun' => 2015],
            ['id_tahun' => 9, 'tahun' => 2016],
            ['id_tahun' => 10, 'tahun' => 2017],
            ['id_tahun' => 11, 'tahun' => 2018],
            ['id_tahun' => 12, 'tahun' => 2019],
            ['id_tahun' => 13, 'tahun' => 2020],
            ['id_tahun' => 14, 'tahun' => 2021],
            ['id_tahun' => 15, 'tahun' => 2022],
            ['id_tahun' => 16, 'tahun' => 2023],
            ['id_tahun' => 17, 'tahun' => 2024],
            ['id_tahun' => 18, 'tahun' => 2025],
            ['id_tahun' => 19, 'tahun' => 2026]
        ],
            ['id_tahun'],
            ['tahun']
        );
    }
}
