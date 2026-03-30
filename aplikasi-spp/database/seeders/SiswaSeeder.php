<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Contoh data siswa dengan password bcrypt
        $siswaData = [
            [
                'nisn' => '1234567890',
                'nis' => '12345',
                'nama' => 'Ahmad Siswa',
                'id_kelas' => 1,
                'alamat' => 'Jl. Contoh No. 1',
                'no_telp' => '081234567890',
                'id_spp' => 1,
                'password' => 'password123' // Akan otomatis di-hash oleh model
            ],
            [
                'nisn' => '0987654321',
                'nis' => '54321',
                'nama' => 'Siti Siswi',
                'id_kelas' => 1,
                'alamat' => 'Jl. Contoh No. 2',
                'no_telp' => '081987654321',
                'id_spp' => 1,
                'password' => 'password123' // Akan otomatis di-hash oleh model
            ]
        ];

        foreach ($siswaData as $data) {
            Siswa::create($data);
        }
    }
}
