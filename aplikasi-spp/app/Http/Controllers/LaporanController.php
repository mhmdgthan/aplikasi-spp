<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tanggungan;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function pembayaran(Request $request)
    {
        $kelas = Kelas::all();
        $siswa = Siswa::all();
        
        $query = Pembayaran::with(['siswa.kelas', 'petugas', 'spp']);

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tgl_bayar', [$request->tanggal_dari, $request->tanggal_sampai]);
        }

        if ($request->filled('bulan')) {
            $query->where('bulan_dibayar', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_dibayar', $request->tahun);
        }

        if ($request->filled('id_kelas')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('id_kelas', $request->id_kelas);
            });
        }

        if ($request->filled('nisn')) {
            $query->where('nisn', $request->nisn);
        }

        $pembayaran = $query->orderBy('tgl_bayar', 'desc')->get();
        $totalPembayaran = $pembayaran->sum('jumlah_bayar');

        // === EXPORT PDF ===
        if ($request->has('export_pdf')) {
            $pdf = Pdf::loadView('laporan.pdf-pembayaran', [
                'pembayaran' => $pembayaran,
                'totalPembayaran' => $totalPembayaran
            ])->setPaper('a4', 'portrait');

            return $pdf->download('laporan_pembayaran.pdf');
        }

        return view('laporan.pembayaran', compact('pembayaran', 'totalPembayaran', 'kelas', 'siswa'));
    }

    public function tanggungan(Request $request)
    {
        $kelas = Kelas::all();
        
        $query = Tanggungan::with(['siswa.kelas', 'spp']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'belum_bayar');
        }

        if ($request->filled('id_kelas')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('id_kelas', $request->id_kelas);
            });
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $tanggungan = $query->orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();
        $totalTanggungan = $tanggungan->sum(fn($t) => $t->spp->nominal);

        return view('laporan.tanggungan', compact('tanggungan', 'totalTanggungan', 'kelas'));
    }

    public function rekapSpp(Request $request)
    {
        $kelas = Kelas::all();
        $kelasData = [];
        foreach ($kelas as $k) {
            if (strpos($k->nama_kelas, '12') !== false || strpos($k->nama_kelas, 'XII') !== false) {
                $tahunRange = [2023, 2024, 2025, 2026];
            } elseif (strpos($k->nama_kelas, '11') !== false || strpos($k->nama_kelas, 'XI') !== false) {
                $tahunRange = [2024, 2025, 2026, 2027];
            } else {
                $tahunRange = [2025, 2026, 2027, 2028];
            }
            $kelasData[$k->id] = ['nama' => $k->nama_kelas, 'tahun' => $tahunRange];
        }
        
        $selectedKelas = null;
        $selectedTahun = $request->filled('tahun') ? $request->tahun : date('Y');
        
        $query = Siswa::with(['kelas', 'spp', 'pembayaran', 'tanggungan']);

        if ($request->filled('id_kelas')) {
            $query->where('id_kelas', $request->id_kelas);
            $selectedKelas = Kelas::find($request->id_kelas);
        }

        $siswa = $query->get();

        $rekap = $siswa->map(function($s) use ($selectedTahun) {
            $tanggunganTotal = $s->tanggungan()->where('tahun', $selectedTahun)->count();
            
            $sudahBayar = $s->pembayaran()->where('tahun_dibayar', $selectedTahun)->count();
            
            $belumBayar = $tanggunganTotal - $sudahBayar;
        
            $totalDibayar = $s->pembayaran()->where('tahun_dibayar', $selectedTahun)->sum('jumlah_bayar');
            
            $totalTanggungan = $belumBayar * $s->spp->nominal;
            $status = ($tanggunganTotal > 0 && $belumBayar == 0) ? 'Lunas' : 'Belum Lunas';
            
            return [
                'siswa' => $s,
                'total_bulan' => $tanggunganTotal,
                'sudah_bayar' => $sudahBayar,
                'belum_bayar' => $belumBayar,
                'status' => $status,
                'total_dibayar' => $totalDibayar,
                'total_tanggungan' => $totalTanggungan
            ];
        });

        if ($request->has('export_pdf')) {
            $pdf = Pdf::loadView('laporan.pdf-rekap', [
                'rekap' => $rekap,
                'selectedKelas' => $selectedKelas,
                'selectedTahun' => $selectedTahun
            ])->setPaper('a4', 'landscape');

            return $pdf->download('rekap_spp_' . ($selectedKelas->nama_kelas ?? 'semua') . '.pdf');
        }

        return view('laporan.rekap-spp', compact('rekap', 'kelas', 'kelasData', 'selectedKelas', 'selectedTahun'));
    }
}
