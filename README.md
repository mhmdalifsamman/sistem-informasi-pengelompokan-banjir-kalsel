# Sistem Informasi Pengelompokan Tingkat Dampak Kejadian Banjir di Provinsi Kalimantan Selatan

Aplikasi berbasis web untuk mengelompokkan tingkat dampak kejadian banjir di Provinsi Kalimantan Selatan menggunakan algoritma **K-Means**, dengan studi kasus pada **BPBD Kota Banjarmasin**.

## Tentang Proyek

Sistem ini dikembangkan untuk membantu pengolahan, analisis, dan penyajian data dampak kejadian banjir melalui metode clustering. Hasil pengelompokan dibagi menjadi tiga tingkat, yaitu Tinggi, Sedang, dan Rendah.

## Teknologi

- PHP 8.3
- Laravel 13
- MySQL
- JavaScript
- HTML dan CSS
- Bootstrap
- Leaflet.js

## Fitur Utama

1. **Dashboard** - Ringkasan data dan hasil pengelompokan dampak banjir.
2. **Manajemen Data Master** - Pengelolaan referensi wilayah, sumber data, jenis bencana, model cluster, dan tahun.
3. **Pengolahan K-Means DIBI** - Pengelompokan dampak banjir berdasarkan data tingkat kabupaten/kota.
4. **Pengolahan K-Means ROB** - Pengelompokan dampak banjir rob berdasarkan data kelurahan di Kota Banjarmasin.
5. **Hasil Cluster** - Penyajian hasil pengelompokan berdasarkan sumber data.
6. **Detail Perhitungan** - Menampilkan normalisasi, centroid, jarak, dan iterasi K-Means.
7. **Visualisasi Peta** - Menampilkan persebaran tingkat dampak banjir.
8. **Ekspor Data** - Mendukung ekspor hasil pengelompokan.

## Variabel Penelitian

### Dataset DIBI

- Jumlah penduduk terdampak/mengungsi.
- Jumlah rumah terendam.
- Jumlah rumah rusak berat.

Unit analisis: Kabupaten/Kota di Provinsi Kalimantan Selatan.

### Dataset ROB

- Tinggi genangan air.
- Durasi genangan.

Unit analisis: Kelurahan di Kota Banjarmasin, dengan kecamatan sebagai identitas wilayah.

Periode data ROB yang digunakan dalam pengolahan saat ini adalah Januari-Februari 2026.

**Catatan:** Dataset DIBI dan ROB diproses secara terpisah karena memiliki cakupan wilayah dan variabel yang berbeda.

## Kategori Cluster

- Cluster 1: Tinggi.
- Cluster 2: Sedang.
- Cluster 3: Rendah.

## Persyaratan Sistem

- PHP 8.3 atau versi yang kompatibel dengan Laravel 13.
- Composer.
- Node.js dan NPM.
- MySQL.
- Laragon atau lingkungan server PHP lainnya.

## Instalasi

1. Clone repository:

    ```bash
    git clone URL_REPOSITORY
    ```

2. Masuk ke direktori proyek:

    ```bash
    cd pklbpbdbanjir
    ```

3. Instal dependensi PHP:

    ```bash
    composer install
    ```

4. Salin file konfigurasi:

    ```bash
    cp .env.example .env
    ```

    Pada Windows PowerShell, dapat menggunakan:

    ```powershell
    Copy-Item .env.example .env
    ```

5. Buat application key:

    ```bash
    php artisan key:generate
    ```

6. Buat database MySQL baru khusus instalasi, kemudian sesuaikan konfigurasi koneksi database pada `.env`.

7. Instal dependensi frontend:

    ```bash
    npm install
    ```

8. Jalankan build frontend:

    ```bash
    npm run build
    ```

9. Jalankan aplikasi:

    ```bash
    php artisan serve
    ```

10. Buka alamat lokal yang ditampilkan oleh Laravel pada terminal.

**Penting:** Struktur database dan data operasional tidak disertakan dalam repository. Migration dan proses pengisian data master harus ditinjau terlebih dahulu sebelum dijalankan pada database baru. Jangan menjalankan seeder proyek secara massal karena beberapa seeder mengubah data yang sudah tersedia.

## Catatan Database dan Keamanan

- Database operasional tidak disertakan dalam repository.
- File `.env` tidak boleh diunggah ke GitHub.
- Gunakan `.env.example` sebagai template konfigurasi.
- Jangan mengunggah dump database, file backup, atau data pribadi.
- Jangan menjalankan perintah reset atau penghapusan database pada database operasional.
- Gunakan database terpisah untuk pengujian dan instalasi baru.

## Data Geospasial

Aplikasi menggunakan data GeoJSON untuk mendukung visualisasi peta wilayah kelurahan di Kota Banjarmasin.

File yang digunakan:

`public/geojson/batas_kelurahan_banjarmasin.geojson`

Pastikan file tersebut tetap tersedia ketika melakukan instalasi aplikasi.

## Pengembang

Proyek ini dikembangkan sebagai bagian dari kegiatan akademik/kerja praktik dengan studi kasus pada BPBD Kota Banjarmasin.

## Lisensi

Penggunaan dan distribusi kode mengikuti ketentuan yang ditetapkan oleh pengembang.

