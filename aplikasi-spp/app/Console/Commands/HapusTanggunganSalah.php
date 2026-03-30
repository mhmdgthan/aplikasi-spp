<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class HapusTanggunganSalah extends Command
{
    protected $signature = 'tanggungan:hapus-salah';
    protected $description = 'Hapus tanggungan Januari-Juni 2023 untuk kelas 12';

    public function handle()
    {
        $tanggungan = DB::table('tanggungan')
            ->where('tahun', 2023)
            ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')")
            ->get();

        $this->info("Semua tanggungan tahun 2023:");
        foreach ($tanggungan as $t) {
            $this->line("ID: {$t->id}, NISN: {$t->nisn}, Bulan: {$t->bulan}, Status: {$t->status}");
        }

        $toDelete = $tanggungan->whereIn('bulan', ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', '01', '02', '03', '04', '05', '06', 1, 2, 3, 4, 5, 6]);
        
        if ($toDelete->count() > 0) {
            $this->info("\nMenghapus {$toDelete->count()} tanggungan...");
            $ids = $toDelete->pluck('id')->toArray();
            $deleted = DB::table('tanggungan')->whereIn('id', $ids)->delete();
            $this->info("Berhasil menghapus {$deleted} tanggungan");
        }

        return 0;
    }
}
