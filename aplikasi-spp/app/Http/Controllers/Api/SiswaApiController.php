<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tanggungan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class SiswaApiController extends Controller
{
    /**
     * Get daftar tanggungan siswa
     */
    public function tanggungan(Request $request)
    {
        $siswa = $request->user();
        
        $tanggungan = Tanggungan::where('nisn', $siswa->nisn)
                                ->with('spp')
                                ->orderBy('tahun', 'desc')
                                ->orderBy('bulan', 'desc')
                                ->get();

        // Hitung total tanggungan
        $totalTanggungan = $tanggungan->where('status', 'belum_bayar')->count();
        $totalNominal = $tanggungan->where('status', 'belum_bayar')->sum(function($item) {
            return $item->spp ? $item->spp->nominal : 0;
        });

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_belum_bayar' => $totalTanggungan,
                    'total_nominal' => $totalNominal,
                ],
                'tanggungan' => $tanggungan->map(function($item) {
                    return [
                        'id' => $item->id,
                        'nisn' => $item->nisn,
                        'bulan' => $item->bulan,
                        'tahun' => $item->tahun,
                        'status' => $item->status,
                        'id_spp' => $item->id_spp,
                        'nominal' => $item->spp ? $item->spp->nominal : 0,
                        'created_at' => $item->created_at,
                    ];
                })
            ]
        ], 200);
    }

    /**
     * Get riwayat pembayaran siswa
     */
    public function riwayatPembayaran(Request $request)
    {
        $siswa = $request->user();
        
        $pembayaran = Pembayaran::where('nisn', $siswa->nisn)
                                ->with(['petugas', 'spp'])
                                ->orderBy('created_at', 'desc')
                                ->get();

        // Hitung total yang sudah dibayar
        $totalBayar = $pembayaran->sum('jumlah_bayar');

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_pembayaran' => $pembayaran->count(),
                    'total_dibayar' => $totalBayar,
                ],
                'riwayat' => $pembayaran->map(function($item) {
                    return [
                        'id' => $item->id,
                        'nisn' => $item->nisn,
                        'tgl_bayar' => $item->tgl_bayar,
                        'bulan_dibayar' => $item->bulan_dibayar,
                        'tahun_dibayar' => $item->tahun_dibayar,
                        'jumlah_bayar' => $item->jumlah_bayar,
                        'petugas' => $item->petugas ? [
                            'nama' => $item->petugas->nama_petugas,
                        ] : null,
                        'spp' => $item->spp ? [
                            'tahun' => $item->spp->tahun,
                            'nominal' => $item->spp->nominal,
                        ] : null,
                        'created_at' => $item->created_at,
                    ];
                })
            ]
        ], 200);
    }

    /**
     * Get detail tanggungan tertentu
     */
    public function detailTanggungan(Request $request, $id)
    {
        $siswa = $request->user();
        
        $tanggungan = Tanggungan::where('id', $id)
                                ->where('nisn', $siswa->nisn)
                                ->with('spp')
                                ->first();

        if (!$tanggungan) {
            return response()->json([
                'success' => false,
                'message' => 'Tanggungan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $tanggungan->id,
                'nisn' => $tanggungan->nisn,
                'bulan' => $tanggungan->bulan,
                'tahun' => $tanggungan->tahun,
                'status' => $tanggungan->status,
                'id_spp' => $tanggungan->id_spp,
                'nominal' => $tanggungan->spp ? $tanggungan->spp->nominal : 0,
                'spp' => $tanggungan->spp ? [
                    'id' => $tanggungan->spp->id,
                    'tahun' => $tanggungan->spp->tahun,
                    'nominal' => $tanggungan->spp->nominal,
                ] : null,
                'created_at' => $tanggungan->created_at,
            ]
        ], 200);
    }

    /**
     * Siswa buat pembayaran (langsung approved)
     */
   public function createPembayaran(Request $request)
{
    $request->validate([
        'tanggungan_id' => 'required|exists:tanggungan,id',
        'jumlah_bayar' => 'required|numeric|min:1',
    ]);

    $siswa = $request->user();
    
    // Cek tanggungan
    $tanggungan = Tanggungan::where('id', $request->tanggungan_id)
                            ->where('nisn', $siswa->nisn)
                            ->where('status', 'belum_bayar')
                            ->with('spp')
                            ->first();

    if (!$tanggungan) {
        return response()->json([
            'success' => false,
            'message' => 'Tanggungan tidak ditemukan atau sudah dibayar'
        ], 404);
    }

    // VALIDASI: Cek apakah ada tanggungan sebelumnya yang belum dibayar
    $tanggunganSebelumnya = Tanggungan::where('nisn', $siswa->nisn)
                                      ->where('status', 'belum_bayar')
                                      ->where(function($query) use ($tanggungan) {
                                          // Cek bulan & tahun lebih lama
                                          $query->where('tahun', '<', $tanggungan->tahun)
                                                ->orWhere(function($q) use ($tanggungan) {
                                                    $q->where('tahun', '=', $tanggungan->tahun)
                                                      ->whereRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember') < FIELD(?, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')", [$tanggungan->bulan]);
                                                });
                                      })
                                      ->exists();

    if ($tanggunganSebelumnya) {
        return response()->json([
            'success' => false,
            'message' => 'Tidak bisa bayar! Masih ada tanggungan bulan sebelumnya yang belum dibayar. Bayar harus berurutan.'
        ], 400);
    }

    // Validasi jumlah bayar
    if ($request->jumlah_bayar > $tanggungan->spp->nominal) {
        return response()->json([
            'success' => false,
            'message' => 'Jumlah bayar tidak boleh lebih dari nominal SPP'
        ], 400);
    }

    // Buat pembayaran baru (langsung approved)
    $pembayaran = Pembayaran::create([
        'id_petugas' => null,
        'nisn' => $siswa->nisn,
        'tgl_bayar' => now()->format('Y-m-d'),
        'bulan_dibayar' => $tanggungan->bulan,
        'tahun_dibayar' => $tanggungan->tahun,
        'id_spp' => $tanggungan->id_spp,
        'jumlah_bayar' => $request->jumlah_bayar,
    ]);

    // Update tanggungan jadi lunas
    $tanggungan->update(['status' => 'lunas']);

    return response()->json([
        'success' => true,
        'message' => 'Pembayaran berhasil!',
        'data' => $pembayaran
    ], 200);
}
}