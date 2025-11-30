<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman; 
use Carbon\Carbon; 

class PeminjamanController extends Controller
{

    const STATUS_MENUNGGU = 'menunggu persetujuan';
    const STATUS_DISETUJUI = 'disetujui';
    const STATUS_DITOLAK = 'ditolak';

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
            'status' => self::STATUS_MENUNGGU,
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan barang fakultas berhasil diajukan!');
    }
    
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
            'status' => self::STATUS_MENUNGGU,
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan kelas berhasil diajukan!');
    }
    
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
            'status' => self::STATUS_MENUNGGU,
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan barang universitas berhasil diajukan!');
    }
    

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
            'status' => self::STATUS_MENUNGGU,
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan armada berhasil diajukan!');
    }

    public function destroy(Peminjaman $peminjaman)
    {

        if ($peminjaman->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membatalkan pengajuan ini.');
        }
        
        if ($peminjaman->status !== self::STATUS_MENUNGGU) {
             return back()->with('error', 'Pengajuan tidak dapat dibatalkan karena statusnya sudah ' . $peminjaman->status . '.');
        }

        $peminjaman->delete();
        
        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
    }

    /**
     * !!! TAMBAHAN: Mengubah status peminjaman oleh Admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request, $id)
    {

        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Akses ditolak. Anda bukan Administrator.');
        }

        $peminjaman = Peminjaman::findOrFail($id);

        $request->validate([
            'status' => 'required|in:' . self::STATUS_MENUNGGU . ',' . self::STATUS_DISETUJUI . ',' . self::STATUS_DITOLAK,
        ]);

        $peminjaman->status = $request->input('status');
        $peminjaman->save();

        return redirect()->route('dashboard')->with('success', 'Status peminjaman #' . $peminjaman->id . ' berhasil diubah menjadi ' . $peminjaman->status);
    }
}