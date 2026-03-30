<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tanggungan;
use App\Models\Pembayaran;

class FixTanggunganStatus extends Command
{
    protected $signature = 'tanggungan:fix';
    protected $description = 'Sinkronisasi status tanggungan dengan data pembayaran';

    public function handle()
    {
        $this->info('Memulai sinkronisasi status tanggungan...');
        
        $tanggungan = Tanggungan::all();
        $fixed = 0;
        
        foreach ($tanggungan as $t) {
            $pembayaran = Pembayaran::where('nisn', $t->nisn)
                                   ->where('bulan_dibayar', $t->bulan)
                                   ->where('tahun_dibayar', $t->tahun)
                                   ->first();
            
            if ($pembayaran && $t->status != 'lunas') {
                $t->update(['status' => 'lunas']);
                $fixed++;
                $this->line("✓ {$t->nisn} - {$t->bulan} {$t->tahun}: belum_bayar → lunas");
            } elseif (!$pembayaran && $t->status != 'belum_bayar') {
                $t->update(['status' => 'belum_bayar']);
                $fixed++;
                $this->line("✓ {$t->nisn} - {$t->bulan} {$t->tahun}: lunas → belum_bayar");
            }
        }
        
        $this->info("\nSelesai! Total {$fixed} data diperbaiki.");
        return 0;
    }
}
