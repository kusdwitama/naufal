<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController; 

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess']);

Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'registerProcess']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD (Diperbaiki)
|--------------------------------------------------------------------------
*/
// Mengganti closure dengan DashboardController::index dan menambahkan nama 'dashboard'
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard'); 

/*
|--------------------------------------------------------------------------
| PEMINJAMAN
|--------------------------------------------------------------------------
*/

// Peminjaman Barang Fakultas
Route::get('/pengajuan/barang-fakultas', function () {
    return view('pengajuansuratbarangfakultas');
})->name('pengajuan.barangfakultas')->middleware('auth');

Route::post('/proses-pengajuan-fakultas', [App\Http\Controllers\PeminjamanController::class, 'storeBarangFakultas'])->name('proses.barangfakultas')->middleware('auth');

// Peminjaman Kelas
Route::get('/pengajuan/kelas', function () {
    return view('pengajuansuratpeminjamankelas');
})->name('pengajuan.kelas')->middleware('auth');

Route::post('/proses-pengajuan-kelas', [App\Http\Controllers\PeminjamanController::class, 'storeKelas'])->name('proses.kelas')->middleware('auth');

// Barang Universitas
Route::get('/pengajuan/barang-universitas', function () {
    return view('pengajuansuratbaranguniversitas');
})->name('pengajuan.baranguniversitas')->middleware('auth');

Route::post('/proses-pengajuan-universitas', [App\Http\Controllers\PeminjamanController::class, 'storeBarangUniversitas'])->name('proses.baranguniversitas')->middleware('auth');

// Armada Universitas
Route::get('/pengajuan/armada-universitas', function () {
    return view('pengajuansuratarmadauniversitas');
})->name('pengajuan.armadauniversitas')->middleware('auth');

Route::post('/proses-pengajuan-armada', [App\Http\Controllers\PeminjamanController::class, 'storeArmada'])->name('proses.armada')->middleware('auth');

// Route untuk Membatalkan Peminjaman (Opsional tapi penting untuk CRUD)
Route::delete('/peminjaman/{peminjaman}', [App\Http\Controllers\PeminjamanController::class, 'destroy'])
    ->name('peminjaman.destroy')
    ->middleware('auth');