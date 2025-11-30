<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman; 
use Carbon\Carbon; // Digunakan untuk perhitungan tanggal

class PeminjamanController extends Controller
{
    /**
     * Menyimpan pengajuan Barang Fakultas.
     */
    public function storeBarangFakultas(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|string',
            'barang_dipinjam' => 'required|array',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $barangDipinjam = implode(', ', $request->barang_dipinjam);
        $deskripsi = 'Barang Fakultas: ' . $barangDipinjam;

        Peminjaman::create([
            'user_id' => Auth::id(),
            'tanggal_pinjam' => $request->tanggal_mulai, 
            'tanggal_kembali' => $request->tanggal_selesai, 
            'deskripsi_singkat' => $deskripsi,
            'detail_peminjaman' => [ 
                'jenis' => 'fakultas',
                'nama_peminjam' => $request->nama,
                'nim' => $request->nim,
                'barang' => $request->barang_dipinjam,
            ],
            'status' => 'Menunggu Persetujuan',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan barang fakultas berhasil diajukan!');
    }
    
    /**
     * Menyimpan pengajuan Peminjaman Kelas.
     */
    public function storeKelas(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|string',
            'kapasitas_kelas' => 'required|integer',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'tujuan' => 'required|string',
        ]);

        $deskripsi = 'Kelas Kapasitas ' . $request->kapasitas_kelas . ' orang: ' . $request->tujuan;

        Peminjaman::create([
            'user_id' => Auth::id(),
            'tanggal_pinjam' => $request->tanggal_mulai,
            'tanggal_kembali' => $request->tanggal_selesai,
            'deskripsi_singkat' => $deskripsi,
            'detail_peminjaman' => [
                'jenis' => 'kelas',
                'nama_peminjam' => $request->nama,
                'nim' => $request->nim,
                'kapasitas' => $request->kapasitas_kelas,
                'tujuan' => $request->tujuan,
            ],
            'status' => 'Menunggu Persetujuan',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan kelas berhasil diajukan!');
    }
    
    /**
     * Menyimpan pengajuan Barang Universitas.
     */
    public function storeBarangUniversitas(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|string',
            'barang_dipinjam' => 'required|array',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);
        
        $barangDipinjam = implode(', ', $request->barang_dipinjam);
        $deskripsi = 'Barang Universitas: ' . $barangDipinjam;

        Peminjaman::create([
            'user_id' => Auth::id(),
            'tanggal_pinjam' => $request->tanggal_mulai,
            'tanggal_kembali' => $request->tanggal_selesai,
            'deskripsi_singkat' => $deskripsi,
            'detail_peminjaman' => [
                'jenis' => 'universitas',
                'nama_peminjam' => $request->nama,
                'nim' => $request->nim,
                'barang' => $request->barang_dipinjam,
            ],
            'status' => 'Menunggu Persetujuan',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan barang universitas berhasil diajukan!');
    }
    
    /**
     * Menyimpan pengajuan Armada Universitas.
     */
    public function storeArmada(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|string',
            'armada_dipinjam' => 'required|integer', // Nilai harga per hari
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'biaya_total' => 'required|numeric',
        ]);
        
        $hargaPerHari = $request->armada_dipinjam;
        
        // Hitung jumlah hari untuk deskripsi
        $tglMulai = Carbon::parse($request->tanggal_mulai);
        $tglSelesai = Carbon::parse($request->tanggal_selesai);
        $jumlahHari = $tglMulai->diffInDays($tglSelesai) + 1;
        
        // Asumsi nilai armada_dipinjam adalah harga per hari (misal 1500000)
        $armadaNama = ''; // Anda mungkin perlu mendapatkan nama armada dari DB berdasarkan harga, tapi untuk saat ini anggap ini adalah nama yang dipinjam.
        // Anda bisa tambahkan input hidden di form armada untuk nama armadanya juga, misalnya input name="armada_nama"

        $deskripsi = 'Armada (Total Biaya: Rp ' . number_format($request->biaya_total, 0, ',', '.') . ' / ' . $jumlahHari . ' hari)';

        Peminjaman::create([
            'user_id' => Auth::id(),
            'tanggal_pinjam' => $request->tanggal_mulai,
            'tanggal_kembali' => $request->tanggal_selesai,
            'deskripsi_singkat' => $deskripsi,
            'detail_peminjaman' => [
                'jenis' => 'armada',
                'nama_peminjam' => $request->nama,
                'nim' => $request->nim,
                'harga_per_hari' => $hargaPerHari,
                'biaya_total' => $request->biaya_total,
                'jumlah_hari' => $jumlahHari,
            ],
            'status' => 'Menunggu Persetujuan',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan armada berhasil diajukan!');
    }

    /**
     * Membatalkan (Menghapus) pengajuan oleh user.
     */
    public function destroy(Peminjaman $peminjaman)
    {
        // Pastikan user adalah pemilik dan statusnya masih 'Menunggu Persetujuan'
        if ($peminjaman->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membatalkan pengajuan ini.');
        }
        
        if ($peminjaman->status !== 'Menunggu Persetujuan') {
             return back()->with('error', 'Pengajuan tidak dapat dibatalkan karena statusnya sudah ' . $peminjaman->status . '.');
        }

        $peminjaman->delete();
        
        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
    }
}