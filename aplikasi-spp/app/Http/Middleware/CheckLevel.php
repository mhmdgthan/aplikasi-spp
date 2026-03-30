<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLevel
{
    public function handle(Request $request, Closure $next, ...$levels): Response
    {
        if (!session()->has('petugas') && !session()->has('siswa')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        // Jika siswa login, hanya bisa akses dashboard
        if (session()->has('siswa')) {
            if (!in_array('siswa', $levels)) {
                return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini');
            }
            return $next($request);
        }
        
        $petugas = session('petugas');
        if (!in_array($petugas->level, $levels)) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }

        return $next($request);
    }
}