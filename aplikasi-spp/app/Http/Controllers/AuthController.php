<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('petugas') || session()->has('siswa')) {
            return redirect()->route('dashboard');
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Cek login petugas
        $petugas = Petugas::where('username', $request->username)->first();
        if ($petugas && Hash::check($request->password, $petugas->password)) {
            session(['petugas' => $petugas]);
            session(['login_time' => now()]);
            return redirect()->route('dashboard')->with('success', 'Login berhasil! Selamat datang ' . $petugas->nama_petugas);
        }

        // Cek login siswa dengan NISN/NIS
        $siswa = Siswa::where('nisn', $request->username)
                      ->orWhere('nis', $request->username)
                      ->first();
        
        if ($siswa && $request->password === 'siswabn123') {
            session(['siswa' => $siswa]);
            session(['login_time' => now()]);
            return redirect()->route('dashboard')->with('success', 'Login berhasil! Selamat datang ' . $siswa->nama);
        }

        return back()->with('error', 'Username atau password salah!')->withInput();
    }

    public function logout(Request $request)
    {
        session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Logout berhasil!')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}