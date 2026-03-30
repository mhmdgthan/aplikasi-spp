<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Pembayaran;
use App\Models\Tanggungan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Jika siswa login, redirect ke dashboard siswa
        if (session()->has('siswa')) {
            $siswa = session('siswa');
            
            $tahunList = Tanggungan::where('nisn', $siswa->nisn)
                                  ->distinct()
                                  ->pluck('tahun')
                                  ->sort()
                                  ->values();
            
            $pembayaran = Pembayaran::where('nisn', $siswa->nisn)
                                   ->orderBy('tgl_bayar', 'desc')
                                   ->take(10)
                                   ->get();
            
            return view('dashboard-siswa', compact('siswa', 'tahunList', 'pembayaran'));
        }
        
        // Dashboard untuk admin/petugas
        $totalPetugas = Petugas::count();
        $totalKelas = Kelas::count();
        $totalSiswa = Siswa::count();
        $pembayaranHariIni = Pembayaran::whereDate('tgl_bayar', Carbon::today())
                                       ->sum('jumlah_bayar');
        $siswaBelumLunas = Tanggungan::where('status', 'belum_bayar')
                                     ->where('tahun', date('Y'))
                                     ->distinct('nisn')
                                     ->count('nisn');
        $pembayaranTerbaru = Pembayaran::with(['siswa.kelas'])
                                       ->whereDate('tgl_bayar', Carbon::today())
                                       ->orderBy('created_at', 'desc')
                                       ->take(5)
                                       ->get();
        $totalTransaksiBulanIni = Pembayaran::whereYear('tgl_bayar', date('Y'))
                                            ->whereMonth('tgl_bayar', date('m'))
                                            ->count();      
        $totalPemasukanBulanIni = Pembayaran::whereYear('tgl_bayar', date('Y'))
                                            ->whereMonth('tgl_bayar', date('m'))
                                            ->sum('jumlah_bayar'); 
        $hariDalamBulan = date('t');
        $rataRataPerHari = $totalPemasukanBulanIni / $hariDalamBulan;

        return view('dashboard', compact(
            'totalPetugas',
            'totalKelas',
            'totalSiswa',
            'pembayaranHariIni',
            'siswaBelumLunas',
            'pembayaranTerbaru',
            'totalTransaksiBulanIni',
            'totalPemasukanBulanIni',
            'rataRataPerHari'
        ));
    }
}