<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use App\Models\Tanggungan;
use App\Models\Kelas;

class GenerateTanggunganTahunAjaran extends Command
{
    protected $signature = 'tanggungan:generate-tahun-ajaran';
    protected $description = 'Generate tanggungan SPP berdasarkan tahun ajaran (Juli-Juni) untuk semua siswa';

    public function handle()
    {
        $this->info('Memulai generate tanggungan tahun ajaran...');
        
        if (!$this->confirm('Ini akan menghapus semua tanggungan lama dan membuat yang baru. Lanjutkan?')) {
            $this->info('Dibatalkan.');
            return 0;
        }
        
        Tanggungan::truncate();
        $this->info('Tanggungan lama dihapus.');
        
        $siswaList = Siswa::with('kelas')->get();
        $bulanList = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'];
        $tahunSekarang = date('Y');
        
        foreach ($siswaList as $siswa) {
            $namaKelas = $siswa->kelas->nama_kelas;
            
            $tingkat = 10;
            if (strpos($namaKelas, '12') !== false || strpos($namaKelas, 'XII') !== false) {
                $tingkat = 12;
            } elseif (strpos($namaKelas, '11') !== false || strpos($namaKelas, 'XI') !== false) {
                $tingkat = 11;
            }
            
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
                    Tanggungan::create([
                        'nisn' => $siswa->nisn,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'id_spp' => $siswa->id_spp,
                        'status' => 'belum_bayar'
                    ]);
                }
            }
            
            $this->line("✓ {$siswa->nama} (Kelas {$namaKelas}) - Tahun {$tahunMulai}-{$tahunAkhir}");
        }
        
        $this->info("\nSelesai! Tanggungan tahun ajaran berhasil digenerate untuk {$siswaList->count()} siswa.");
        $this->warn('Jangan lupa jalankan: php artisan tanggungan:fix untuk sinkronisasi dengan pembayaran yang sudah ada.');
        
        return 0;
    }
}
