<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Memproses permintaan login.
     */
    public function loginProcess(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials)) {
            // Login berhasil, redirect ke dashboard
            return redirect('/dashboard');
        }

        // Login gagal, kembali ke halaman sebelumnya dengan pesan error
        return back()->with('error','Email atau password salah');
    }

    /**
     * Menampilkan halaman register.
     */
    public function register()
    {
        return view('auth.register');
    }

    /**
     * Memproses permintaan registrasi pengguna baru.
     */
    public function registerProcess(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6|confirmed', // 'confirmed' akan mencari field password_confirmation
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password), // Password di-hash menggunakan Bcrypt
            'role'=>'user', // Default role untuk pengguna yang baru mendaftar
        ]);

        return redirect('/login')->with('success','Registrasi berhasil. Silakan login.');
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout()
    {
        Auth::logout();
        // Redirect ke halaman login setelah logout
        return redirect('/login');
    }
}