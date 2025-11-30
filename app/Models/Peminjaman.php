<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'deskripsi_singkat', // Kolom baru
        'detail_peminjaman', // Kolom baru
        'status',
    ];

    // Menggunakan Casts untuk konversi otomatis tipe data
    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'detail_peminjaman' => 'array', // Penting: Menyimpan array PHP sebagai JSON di DB
    ];
}