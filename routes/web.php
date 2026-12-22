<?php

use App\Http\Controllers\ClusterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisBencanaController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\KelurahanController;
use App\Http\Controllers\KMeansController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/hasil-cluster', [ClusterController::class, 'index'])->name('cluster.index');
    Route::get('/hasil-cluster/export', [ClusterController::class, 'export'])->name('cluster.export');
    Route::get('/grafik-analisis', [ClusterController::class, 'analysis'])->name('cluster.analysis');
    Route::get('/kmeans/perhitungan', [KMeansController::class, 'perhitungan'])->name('kmeans.perhitungan');
    Route::get('/kmeans/riwayat', [KMeansController::class, 'riwayat'])->name('kmeans.riwayat');

    // Halaman baca data untuk Admin dan User.
    Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah.index');
    Route::get('/jenis-bencana', [JenisBencanaController::class, 'index'])->name('jenis-bencana.index');
    Route::get('/master/kecamatan', [KecamatanController::class, 'index'])->name('kecamatan.index');
    Route::get('/master/kelurahan', [KelurahanController::class, 'index'])->name('kelurahan.index');

    Route::get('/peta', [PetaController::class, 'index'])->name('peta.index');
    Route::get('/peta/data', [PetaController::class, 'data'])->name('peta.data');

    // Profil akun.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User dan Admin dapat melihat daftar tujuh master, tanpa tombol CRUD untuk User.
    Route::get('/master-data/{type}', [MasterDataController::class, 'index'])->name('master-data.index');
});

// Hanya Admin yang boleh menambah, mengubah, atau menghapus data.
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/jenis-bencana/create', [JenisBencanaController::class, 'create'])->name('jenis-bencana.create');
    Route::post('/jenis-bencana', [JenisBencanaController::class, 'store'])->name('jenis-bencana.store');
    Route::get('/jenis-bencana/{id}/edit', [JenisBencanaController::class, 'edit'])->name('jenis-bencana.edit');
    Route::put('/jenis-bencana/{id}', [JenisBencanaController::class, 'update'])->name('jenis-bencana.update');
    Route::delete('/jenis-bencana/{id}', [JenisBencanaController::class, 'destroy'])->name('jenis-bencana.destroy');

    Route::resource('master/kecamatan', KecamatanController::class)->except(['index', 'show']);
    Route::resource('master/kelurahan', KelurahanController::class)->names('kelurahan')->except(['index', 'show']);

    Route::post('/kmeans/proses', [KMeansController::class, 'proses'])->name('kmeans.proses');
    Route::post('/kmeans/proses-sumber', [KMeansController::class, 'prosesSumber'])->name('kmeans.proses-sumber');

    Route::get('/master-data/{type}/create', [MasterDataController::class, 'create'])->name('master-data.create');
    Route::post('/master-data/{type}', [MasterDataController::class, 'store'])->name('master-data.store');
    Route::get('/master-data/{type}/{id}/edit', [MasterDataController::class, 'edit'])->name('master-data.edit');
    Route::put('/master-data/{type}/{id}', [MasterDataController::class, 'update'])->name('master-data.update');
    Route::delete('/master-data/{type}/{id}', [MasterDataController::class, 'destroy'])->name('master-data.destroy');
});

require __DIR__ . '/auth.php';
