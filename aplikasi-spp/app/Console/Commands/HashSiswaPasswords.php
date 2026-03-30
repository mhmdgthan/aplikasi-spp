<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class HashSiswaPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'siswa:hash-passwords {--force : Force hash all passwords}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hash semua password siswa yang masih plain text menjadi bcrypt';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai proses hashing password siswa...');
        
        $siswaList = Siswa::all();
        $updated = 0;
        $skipped = 0;
        
        foreach ($siswaList as $siswa) {
            // Cek apakah password sudah di-hash
            if (!$this->option('force') && !Hash::needsRehash($siswa->password)) {
                $skipped++;
                continue;
            }
            
            // Hash password
            $originalPassword = $siswa->password;
            $siswa->password = Hash::make($originalPassword);
            $siswa->save();
            
            $this->line("✓ Password untuk {$siswa->nama} ({$siswa->nisn}) berhasil di-hash");
            $updated++;
        }
        
        $this->info("\nSelesai!");
        $this->info("Password di-update: {$updated}");
        $this->info("Password di-skip: {$skipped}");
        
        return 0;
    }
}
