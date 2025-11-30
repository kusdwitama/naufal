<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\PeminjamanController; // Import Controller Peminjaman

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
| ROUTES TERLINDUNG (MEMBUTUHKAN LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    /*
    |----------------------------------------------------------------------
    | DASHBOARD (User & Admin)
    |----------------------------------------------------------------------
    */
    // DashboardController@index akan secara otomatis memisahkan tampilan 
    // antara user biasa dan admin.
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); 

    /*
    |----------------------------------------------------------------------
    | PEMINJAMAN (User)
    |----------------------------------------------------------------------
    */
    // Peminjaman Barang Fakultas
    Route::get('/pengajuan/barang-fakultas', function () {
        return view('pengajuansuratbarangfakultas');
    })->name('pengajuan.barangfakultas');

    Route::post('/proses-pengajuan-fakultas', [PeminjamanController::class, 'storeBarangFakultas'])->name('proses.barangfakultas');

    // Peminjaman Kelas
    Route::get('/pengajuan/kelas', function () {
        return view('pengajuansuratpeminjamankelas');
    })->name('pengajuan.kelas');

    Route::post('/proses-pengajuan-kelas', [PeminjamanController::class, 'storeKelas'])->name('proses.kelas');

    // Barang Universitas
    Route::get('/pengajuan/barang-universitas', function () {
        return view('pengajuansuratbaranguniversitas');
    })->name('pengajuan.baranguniversitas');

    Route::post('/proses-pengajuan-universitas', [PeminjamanController::class, 'storeBarangUniversitas'])->name('proses.baranguniversitas');

    // Armada Universitas
    Route::get('/pengajuan/armada-universitas', function () {
        return view('pengajuansuratarmadauniversitas');
    })->name('pengajuan.armadauniversitas');

    Route::post('/proses-pengajuan-armada', [PeminjamanController::class, 'storeArmada'])->name('proses.armada');

    // Route untuk Membatalkan Peminjaman (Opsional tapi penting untuk CRUD)
    Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])
        ->name('peminjaman.destroy');


    /*
    |----------------------------------------------------------------------
    | !!! ADMIN AREA !!!
    |----------------------------------------------------------------------
    | Route di sini hanya bisa diakses oleh user dengan role 'admin'.
    */
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Admin Dashboard sudah ditangani oleh /dashboard di atas, 
        // tapi kita bisa tambahkan route history admin secara terpisah jika perlu.

        // Route untuk mengubah status peminjaman (Digunakan oleh Admin)
        Route::post('/peminjaman/{id}/status', [PeminjamanController::class, 'updateStatus'])
            ->name('peminjaman.updateStatus');
            
    });
});