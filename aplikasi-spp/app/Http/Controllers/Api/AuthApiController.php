<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthApiController extends Controller
{
    /**
     * Login siswa dengan NISN/NIS dan password
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string', // bisa NISN atau NIS
            'password' => 'required|string'
        ]);

        // Cari siswa berdasarkan NISN atau NIS
        $siswa = Siswa::where('nisn', $request->username)
                      ->orWhere('nis', $request->username)
                      ->first();

        // Validasi siswa dan password
        if (!$siswa || !Hash::check($request->password, $siswa->password)) {
            return response()->json([
                'success' => false,
                'message' => 'NISN/NIS atau password salah'
            ], 401);
        }

        // Generate token
        $token = $siswa->createToken('mobile-app')->plainTextToken;

        // Load relasi
        $siswa->load(['kelas', 'spp']);

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'token' => $token,
                'siswa' => [
                    'id' => $siswa->id,
                    'nisn' => $siswa->nisn,
                    'nis' => $siswa->nis,
                    'nama' => $siswa->nama,
                    'alamat' => $siswa->alamat,
                    'no_telp' => $siswa->no_telp,
                    'kelas' => $siswa->kelas ? [
                        'id' => $siswa->kelas->id,
                        'nama_kelas' => $siswa->kelas->nama_kelas,
                        'kompetensi_keahlian' => $siswa->kelas->kompetensi_keahlian,
                    ] : null,
                    'spp' => $siswa->spp ? [
                        'id' => $siswa->spp->id,
                        'tahun' => $siswa->spp->tahun,
                        'nominal' => $siswa->spp->nominal,
                    ] : null,
                ]
            ]
        ], 200);
    }

    /**
     * Logout siswa
     */
    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ], 200);
    }

    /**
     * Get profile siswa yang sedang login
     */
    public function profile(Request $request)
    {
        $siswa = $request->user();
        $siswa->load(['kelas', 'spp']);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $siswa->id,
                'nisn' => $siswa->nisn,
                'nis' => $siswa->nis,
                'nama' => $siswa->nama,
                'alamat' => $siswa->alamat,
                'no_telp' => $siswa->no_telp,
                'kelas' => $siswa->kelas ? [
                    'id' => $siswa->kelas->id,
                    'nama_kelas' => $siswa->kelas->nama_kelas,
                    'kompetensi_keahlian' => $siswa->kelas->kompetensi_keahlian,
                ] : null,
                'spp' => $siswa->spp ? [
                    'id' => $siswa->spp->id,
                    'tahun' => $siswa->spp->tahun,
                    'nominal' => $siswa->spp->nominal,
                ] : null,
            ]
        ], 200);
    }
}