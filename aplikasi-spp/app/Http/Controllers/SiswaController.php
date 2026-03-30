<?php
namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Spp;
use App\Models\Tanggungan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::all();
        
        $query = Siswa::with(['kelas', 'spp']);
        
        if ($request->filled('id_kelas')) {
            $query->where('id_kelas', $request->id_kelas);
        }
        
        $siswa = $query->get();
        return view('siswa.index', compact('siswa', 'kelas'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $spp = Spp::all();
        return view('siswa.create', compact('kelas', 'spp'));
    }

    public function store(Request $request)
    {
      $request->validate([
    'nisn' => 'required|unique:siswa|digits_between:1,12',
    'nis' => 'required|unique:siswa|digits_between:1,12',
    'nama' => 'required|string|max:100',
    'id_kelas' => 'required|exists:kelas,id',
    'alamat' => 'required|string|max:255',
    'no_telp' => 'required|max:15|regex:/^[0-9+\-() ]+$/',
    'id_spp' => 'required|exists:spp,id',
    'password' => 'required|min:6|confirmed',
], [
    'nisn.digits_between' => 'NISN maksimal 12 digit angka.',
    'nis.digits_between' => 'NIS maksimal 12 digit angka.',
    'no_telp.regex' => 'No. Telepon hanya boleh berisi angka dan simbol (+, -, spasi, tanda kurung).'
]);


        $siswa = Siswa::create($request->all());
        
        $kelas = Kelas::find($request->id_kelas);
        $namaKelas = $kelas->nama_kelas;
        
        $tingkat = 10;
        if (strpos($namaKelas, '12') !== false || strpos($namaKelas, 'XII') !== false) {
            $tingkat = 12;
        } elseif (strpos($namaKelas, '11') !== false || strpos($namaKelas, 'XI') !== false) {
            $tingkat = 11;
        }
        
        $tahunSekarang = date('Y');
        $bulanSekarang = date('n');
        
        if ($tingkat == 12) {
            $tahunMulai = 2023;
            $tahunAkhir = 2026;
        } elseif ($tingkat == 11) {
            $tahunMulai = 2024;
            $tahunAkhir = 2027;
        } else {
            $tahunMulai = 2025;
            $tahunAkhir = 2028;
        }
        
        for ($tahun = $tahunMulai; $tahun <= $tahunAkhir; $tahun++) {
            if ($tahun == $tahunMulai) {
                $bulanList = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            } elseif ($tahun == $tahunAkhir) {
                $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'];
            } else {
                $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            }
            
            foreach ($bulanList as $bulan) {
                \App\Models\Tanggungan::create([
                    'nisn' => $siswa->nisn,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'id_spp' => $siswa->id_spp,
                    'status' => 'belum_bayar'
                ]);
            }
        }

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan dan tanggungan SPP telah dibuat sesuai tahun ajaran');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        $spp = Spp::all();
        return view('siswa.edit', compact('siswa', 'kelas', 'spp'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

       $request->validate([
    'nisn' => 'required|digits_between:1,12|numeric|unique:siswa,nisn,' . $id,
    'nis' => 'required|digits_between:1,12|numeric|unique:siswa,nis,' . $id,
    'nama' => 'required|string|max:100',
    'id_kelas' => 'required|exists:kelas,id',
    'alamat' => 'required|string|max:255',
    'no_telp' => 'required|max:15|regex:/^[0-9+\-() ]+$/',
    'id_spp' => 'required|exists:spp,id',
    'password' => 'nullable|min:6|confirmed', 
    ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diupdate');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus');
    }

    public function bayar()
    {
        $siswa = session('siswa');
        
        $tahunList = Tanggungan::where('nisn', $siswa->nisn)
                              ->where('status', 'belum_bayar')
                              ->distinct()
                              ->pluck('tahun')
                              ->sort()
                              ->values();
        
        return view('siswa.bayar', compact('siswa', 'tahunList'));
    }

    public function prosesBayar(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer',
            'jumlah_bulan' => 'required|integer|min:1'
        ]);

        $siswa = session('siswa');
        $tahun = $request->tahun;
        $jumlahBulan = $request->jumlah_bulan;
        
        $tanggunganBelumBayar = Tanggungan::where('nisn', $siswa->nisn)
                               ->where('tahun', $tahun)
                               ->where('status', 'belum_bayar')
                               ->with('spp')
                               ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')")
                               ->take($jumlahBulan)
                               ->get();

        if ($tanggunganBelumBayar->count() < $jumlahBulan) {
            return back()->with('error', 'Jumlah bulan yang dipilih melebihi tanggungan yang tersedia');
        }

        foreach ($tanggunganBelumBayar as $tanggungan) {
            Pembayaran::create([
                'id_petugas' => null,
                'nisn' => $siswa->nisn,
                'tgl_bayar' => now(),
                'bulan_dibayar' => $tanggungan->bulan,
                'tahun_dibayar' => $tanggungan->tahun,
                'id_spp' => $tanggungan->id_spp,
                'jumlah_bayar' => $tanggungan->spp->nominal
            ]);

            $tanggungan->update(['status' => 'lunas']);
        }

        $bulanDibayar = $tanggunganBelumBayar->pluck('bulan')->join(', ');
        return redirect()->route('siswa.bayar')->with('success', "Pembayaran berhasil! SPP tahun {$tahun} untuk {$jumlahBulan} bulan ({$bulanDibayar}) telah lunas");
    }

    public function riwayat()
    {
        $siswa = session('siswa');
        $pembayaran = Pembayaran::where('nisn', $siswa->nisn)
                               ->with('spp')
                               ->orderBy('tgl_bayar', 'desc')
                               ->get();
        return view('siswa.riwayat', compact('siswa', 'pembayaran'));
    }

    public function getTanggunganByTahun($tahun)
    {
        $siswa = session('siswa');
        $tanggungan = Tanggungan::where('nisn', $siswa->nisn)
                               ->where('tahun', $tahun)
                               ->where('status', 'belum_bayar')
                               ->with('spp')
                               ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')")
                               ->get();
        return response()->json($tanggungan);
    }

    public function getDashboardTanggunganByTahun($tahun)
    {
        $siswa = session('siswa');
        $tanggungan = Tanggungan::where('nisn', $siswa->nisn)
                               ->where('tahun', $tahun)
                               ->with('spp')
                               ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')")
                               ->get();
        return response()->json($tanggungan);
    }
}
