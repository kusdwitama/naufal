<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman; // Pastikan model Peminjaman sudah diimport

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard dengan histori peminjaman user.
     */
    public function index()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            // Ini seharusnya tidak terjadi jika middleware('auth') bekerja, tapi baik untuk pencegahan.
            return redirect()->route('login'); 
        }

        $userId = Auth::id();

        // Ambil histori peminjaman user yang sedang login
        // Ambil kolom yang kita butuhkan: tanggal_pinjam, tanggal_kembali, deskripsi_singkat, status
        $historiPeminjaman = Peminjaman::where('user_id', $userId)
                                     ->orderBy('created_at', 'desc')
                                     ->get();

        // Kirim histori tersebut ke view dashboard
        return view('dashboard', [
            'historiPeminjaman' => $historiPeminjaman
        ]);
    }
}