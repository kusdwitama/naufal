<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman; 

class DashboardController extends Controller
{

    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login'); 
        }

        $user = Auth::user();

        if ($user->isAdmin()) {

            $pendingPeminjamans = Peminjaman::whereIn('status', ['pending', 'menunggu persetujuan'])
                                             ->orderBy('created_at', 'desc')
                                             ->get();

            $historyPeminjamans = Peminjaman::orderBy('created_at', 'desc')->get();

            return view('admin.dashboard', compact('pendingPeminjamans', 'historyPeminjamans'));

        } else {
            $userId = Auth::id();

            $historiPeminjaman = Peminjaman::where('user_id', $userId)
                                           ->orderBy('created_at', 'desc')
                                           ->get();

            return view('dashboard', [
                'historiPeminjaman' => $historiPeminjaman
            ]);
        }
    }
}