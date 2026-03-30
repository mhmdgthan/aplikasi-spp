<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update semua password siswa yang belum di-hash menjadi bcrypt
        $siswaList = Siswa::all();
        
        foreach ($siswaList as $siswa) {
            // Cek apakah password sudah di-hash atau belum
            if (!Hash::needsRehash($siswa->password)) {
                continue; // Skip jika sudah di-hash
            }
            
            // Hash password yang masih plain text
            $siswa->update([
                'password' => Hash::make($siswa->password)
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak bisa di-reverse karena kita tidak menyimpan password asli
        // Untuk keamanan, password tidak bisa dikembalikan ke plain text
    }
};
