<?php
namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Spp;
use App\Models\Petugas;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $kelas = \App\Models\Kelas::all();
        
        $query = Pembayaran::with(['siswa.kelas', 'petugas', 'spp']);
        
        if ($request->filled('id_kelas')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('id_kelas', $request->id_kelas);
            });
        }
        
        $pembayaran = $query->orderBy('tgl_bayar', 'desc')->get();
        
        return view('pembayaran.index', compact('pembayaran', 'kelas'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        $spp = Spp::all();
        $petugas = Petugas::all();
        return view('pembayaran.create', compact('siswa', 'spp', 'petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_petugas' => 'required|exists:petugas,id',
            'nisn' => 'required|exists:siswa,nisn',
            'tgl_bayar' => 'required|date',
            'bulan_dibayar' => 'required',
            'tahun_dibayar' => 'required|integer',
            'id_spp' => 'required|exists:spp,id',
            'jumlah_bayar' => 'required|numeric'
        ]);

        $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $indexBulanBaru = array_search($request->bulan_dibayar, $bulanList);
        
        $pembayaranTerakhir = Pembayaran::where('nisn', $request->nisn)
            ->where('tahun_dibayar', $request->tahun_dibayar)
            ->orderByRaw("FIELD(bulan_dibayar, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember') DESC")
            ->first();
        
        if ($pembayaranTerakhir) {
            $indexBulanTerakhir = array_search($pembayaranTerakhir->bulan_dibayar, $bulanList);
            
            if ($indexBulanBaru != $indexBulanTerakhir + 1) {
                $bulanBerikutnya = $bulanList[$indexBulanTerakhir + 1] ?? 'selesai';
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Pembayaran harus berurutan! Siswa ini sudah membayar {$pembayaranTerakhir->bulan_dibayar}. Silakan bayar bulan {$bulanBerikutnya} terlebih dahulu.");
            }
        } else {
            if ($indexBulanBaru != 0) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Pembayaran harus dimulai dari bulan Januari!');
            }
        }
        
        $sudahBayar = Pembayaran::where('nisn', $request->nisn)
            ->where('bulan_dibayar', $request->bulan_dibayar)
            ->where('tahun_dibayar', $request->tahun_dibayar)
            ->exists();
        
        if ($sudahBayar) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Bulan {$request->bulan_dibayar} {$request->tahun_dibayar} sudah pernah dibayar!");
        }

        Pembayaran::create($request->all());

        \App\Models\Tanggungan::where('nisn', $request->nisn)
            ->where('bulan', $request->bulan_dibayar)
            ->where('tahun', $request->tahun_dibayar)
            ->update(['status' => 'lunas']);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil ditambahkan dan tanggungan telah diupdate');
    }

    public function edit($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $siswa = Siswa::all();
        $spp = Spp::all();
        $petugas = Petugas::all();
        return view('pembayaran.edit', compact('pembayaran', 'siswa', 'spp', 'petugas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_petugas' => 'required|exists:petugas,id',
            'nisn' => 'required|exists:siswa,nisn',
            'tgl_bayar' => 'required|date',
            'bulan_dibayar' => 'required',
            'tahun_dibayar' => 'required|integer',
            'id_spp' => 'required|exists:spp,id',
            'jumlah_bayar' => 'required|numeric'
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update($request->all());

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil diupdate');
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        
        $updated = \App\Models\Tanggungan::where('nisn', $pembayaran->nisn)
            ->where('bulan', $pembayaran->bulan_dibayar)
            ->where('tahun', $pembayaran->tahun_dibayar)
            ->update(['status' => 'belum_bayar']);
        
        \Log::info('Pembayaran dihapus', [
            'pembayaran_id' => $id,
            'nisn' => $pembayaran->nisn,
            'bulan' => $pembayaran->bulan_dibayar,
            'tahun' => $pembayaran->tahun_dibayar,
            'tanggungan_updated' => $updated
        ]);
        
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dihapus dan status tanggungan telah diupdate');
    }
}
