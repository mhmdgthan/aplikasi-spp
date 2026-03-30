<?php

namespace App\Http\Controllers;

use App\Models\Tanggungan;
use App\Models\Siswa;
use App\Models\Spp;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TanggunganController extends Controller
{
    public function index(Request $request)
    {
        $kelasList = \App\Models\Kelas::all();
        $kelasData = [];
        foreach ($kelasList as $k) {
            $tingkat = 10;
            if (strpos($k->nama_kelas, '12') !== false || strpos($k->nama_kelas, 'XII') !== false) {
                $tingkat = 12;
                $tahunRange = [2023, 2024, 2025, 2026];
            } elseif (strpos($k->nama_kelas, '11') !== false || strpos($k->nama_kelas, 'XI') !== false) {
                $tingkat = 11;
                $tahunRange = [2024, 2025, 2026, 2027];
            } else {
                $tingkat = 10;
                $tahunRange = [2025, 2026, 2027, 2028];
            }
            $kelasData[$k->id] = [
                'nama' => $k->nama_kelas,
                'tahun' => $tahunRange
            ];
        }
        
        $tahun = $request->filled('tahun') ? $request->tahun : date('Y');
        $idKelas = $request->id_kelas;
        
        $query = Siswa::with(['kelas', 'spp']);
        
        if ($idKelas) {
            $query->where('id_kelas', $idKelas);
        }
        
        $siswaList = $query->get();
        
        $tanggungan = [];
        foreach ($siswaList as $siswa) {
            $tanggunganRecords = Tanggungan::where('nisn', $siswa->nisn)
                ->where('tahun', $tahun)
                ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')")
                ->get();
            
            $sudahBayar = Pembayaran::where('nisn', $siswa->nisn)
                ->where('tahun_dibayar', $tahun)
                ->pluck('bulan_dibayar')
                ->toArray();
            
            $belumBayar = $tanggunganRecords->pluck('bulan')->diff($sudahBayar)->values()->toArray();
            $jumlahBelumBayar = count($belumBayar);
            
            if ($jumlahBelumBayar > 0) {
                $tanggungan[] = [
                    'siswa' => $siswa,
                    'tahun' => $tahun,
                    'bulan_belum_bayar' => $belumBayar,
                    'jumlah_belum_bayar' => $jumlahBelumBayar,
                    'total_tanggungan' => $jumlahBelumBayar * $siswa->spp->nominal
                ];
            }
        }
        
        return view('tanggungan.index', compact('tanggungan', 'kelasList', 'kelasData', 'tahun'));
    }

    public function detailSiswa(Request $request)
    {
        $kelasList = \App\Models\Kelas::all();
        $kelasData = [];
        foreach ($kelasList as $k) {
            $tingkat = 10;
            if (strpos($k->nama_kelas, '12') !== false || strpos($k->nama_kelas, 'XII') !== false) {
                $tingkat = 12;
                $tahunRange = [2023, 2024, 2025, 2026];
            } elseif (strpos($k->nama_kelas, '11') !== false || strpos($k->nama_kelas, 'XI') !== false) {
                $tingkat = 11;
                $tahunRange = [2024, 2025, 2026, 2027];
            } else {
                $tingkat = 10;
                $tahunRange = [2025, 2026, 2027, 2028];
            }
            $kelasData[$k->id] = [
                'nama' => $k->nama_kelas,
                'tahun' => $tahunRange
            ];
        }
        
        $idKelas = $request->id_kelas;
        
        $query = Siswa::with('kelas');
        if ($idKelas) {
            $query->where('id_kelas', $idKelas);
        }
        $siswaList = $query->get();
        
        $siswa = null;
        $tanggunganDetail = [];
        $sudahBayar = 0;
        $belumBayar = 0;
        $totalDibayar = 0;
        $totalTanggungan = 0;
        $tahun = $request->filled('tahun') ? $request->tahun : date('Y');

        if ($request->filled('nisn')) {
            $siswa = Siswa::with(['kelas', 'spp'])->where('nisn', $request->nisn)->first();
            
            if ($siswa) {
                $tanggunganRecords = Tanggungan::where('nisn', $siswa->nisn)
                    ->where('tahun', $tahun)
                    ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')")
                    ->get();
                
                foreach ($tanggunganRecords as $t) {
                    $pembayaran = Pembayaran::with('petugas')
                        ->where('nisn', $siswa->nisn)
                        ->where('bulan_dibayar', $t->bulan)
                        ->where('tahun_dibayar', $tahun)
                        ->first();
                    
                    $status = $pembayaran ? 'lunas' : 'belum_bayar';
                    
                    if ($status == 'lunas') {
                        $sudahBayar++;
                        $totalDibayar += $siswa->spp->nominal;
                    } else {
                        $belumBayar++;
                        $totalTanggungan += $siswa->spp->nominal;
                    }
                    
                    $tanggunganDetail[] = [
                        'bulan' => $t->bulan,
                        'tahun' => $tahun,
                        'nominal' => $siswa->spp->nominal,
                        'status' => $status,
                        'tgl_bayar' => $pembayaran ? $pembayaran->tgl_bayar : null,
                        'jumlah_bayar' => $pembayaran ? $pembayaran->jumlah_bayar : 0,
                        'petugas' => $pembayaran && $pembayaran->petugas ? $pembayaran->petugas->nama_petugas : ($pembayaran ? 'Pembayaran Online (Siswa)' : null)
                    ];
                }

                if ($request->has('export_pdf')) {
                    $pdf = Pdf::loadView('tanggungan.pdf-detail-siswa', [
                        'siswa' => $siswa,
                        'tanggunganDetail' => $tanggunganDetail,
                        'sudahBayar' => $sudahBayar,
                        'belumBayar' => $belumBayar,
                        'totalDibayar' => $totalDibayar,
                        'totalTanggungan' => $totalTanggungan,
                        'tahun' => $tahun
                    ])->setPaper('a4', 'portrait');
            
                    return $pdf->download('detail_tanggungan_' . $siswa->nisn . '.pdf');
                }
            }
        }

        return view('tanggungan.detail-siswa', compact(
            'siswaList',
            'siswa',
            'tanggunganDetail',
            'sudahBayar',
            'belumBayar',
            'totalDibayar',
            'totalTanggungan',
            'tahun',
            'kelasList',
            'kelasData',
            'idKelas'
        ));
    }
}
