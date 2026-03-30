# 🏫 SPP Baknus 666 — Sistem Pembayaran SPP

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-Backend-777BB4?style=for-the-badge&logo=php&logoColor=white)

**Aplikasi web untuk mengelola pembayaran SPP siswa secara digital, transparan, dan efisien.**

Dibuat sebagai proyek Ujian Kompetensi Kejuruan (UKK) oleh **Muhammad Gathan Prayoga**
SMK Bakti Nusantara 666 · XII PPLG 1 · 2026

</div>

---

## 📋 Deskripsi

SPP Baknus 666 adalah aplikasi berbasis **Laravel** yang dirancang untuk membantu sekolah dalam mengelola pembayaran SPP siswa secara digital. Sistem ini mendukung **2 role pengguna** yaitu Petugas/Admin dan Siswa, dengan fitur pembayaran online langsung oleh siswa maupun input manual oleh petugas.

---

## ✨ Fitur Utama

- 📊 **Dashboard** statistik real-time per role
- 💳 **Pembayaran SPP Online** langsung oleh siswa
- 📅 **Manajemen Tanggungan** per bulan dan tahun ajaran
- 🏫 **Manajemen Kelas** dengan filter tingkat (X, XI, XII)
- 👨‍🎓 **Manajemen Siswa** dengan generate tanggungan otomatis
- 📄 **Laporan Pembayaran** dengan filter lengkap & export PDF
- 📊 **Rekap SPP** per kelas dan tahun ajaran
- 🔍 **Detail Tanggungan Siswa** dengan export PDF
- 📱 **Responsive** untuk desktop dan mobile
- 🔐 **Sistem Login** terpisah untuk petugas dan siswa

---

## 👥 Role Pengguna

| Role | Akses |
|------|-------|
| 👑 Admin | Kelola semua data master, input pembayaran, laporan, rekap SPP |
| 👨‍💼 Petugas | Input pembayaran, lihat tanggungan, laporan |
| 🎓 Siswa | Bayar SPP online, lihat riwayat pembayaran, dashboard pribadi |

---

## 🏫 Struktur Tahun Ajaran

| Kelas | Tahun Ajaran | Bulan Pertama | Bulan Terakhir |
|-------|-------------|---------------|----------------|
| XII | 2023 – 2026 | Juli 2023 | Juni 2026 |
| XI | 2024 – 2027 | Juli 2024 | Juni 2027 |
| X | 2025 – 2028 | Juli 2025 | Juni 2028 |

> Total tanggungan per siswa: **36 bulan** (6 + 12 + 12 + 6)

---

## 🛠️ Teknologi

| Kategori | Teknologi |
|----------|-----------|
| Framework | Laravel 11.x |
| Database | MySQL / SQLite |
| Frontend | Bootstrap 5.3 |
| Icons | Bootstrap Icons 1.11 |
| PDF Generator | DomPDF (barryvdh) |
| JavaScript | Vanilla JS + AJAX |

---

## 🚀 Cara Install & Menjalankan

```bash
# 1. Clone repository
git clone https://github.com/mhmdgthan/aplikasi-spp.git
cd aplikasi-spp

# Untuk aplikasi mobile Flutter:
# git clone https://github.com/mhmdgthan/aplikasi_spp_mobile.git
# cd aplikasi_spp_mobile

# 2. Install dependencies
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Sesuaikan konfigurasi database di file .env
DB_CONNECTION=sqlite
# atau MySQL:
# DB_CONNECTION=mysql
# DB_DATABASE=spp_baknus
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Migrasi & seed database
php artisan migrate --seed

# 7. Jalankan server
php artisan serve
```

Akses aplikasi di: `http://127.0.0.1:8000`

---

## 🔐 Akun Demo

| Role | Username | Password |
|------|----------|----------|
| Admin | `tri` | `password` |
| Petugas | `abduloh` | `password` |
| Siswa (Web) | `232417070055` | `siswabn123` |
| Siswa (Mobile) | `232417070055` | `siswabn123` |

---

## 📁 Struktur Modul

```
├── Data Master
│   ├── Manajemen Petugas
│   ├── Data Siswa
│   ├── Data Kelas
│   └── Data SPP
├── Pembayaran
│   ├── Input Pembayaran (Petugas)
│   └── Bayar SPP Online (Siswa)
├── Tanggungan
│   ├── Daftar Tanggungan per Kelas
│   └── Detail Tanggungan per Siswa
├── Laporan
│   ├── Laporan Pembayaran (PDF)
│   └── Rekap SPP (PDF)
└── Dashboard
    ├── Dashboard Admin/Petugas
    └── Dashboard Siswa
```

---

## 👤 Developer

**Muhammad Gathan Prayoga**
NIS: 232417070055
XII PPLG 1 — SMK Bakti Nusantara 666
📍 Jl. Raya Percobaan No.65, Cileunyi, Kabupaten Bandung, Jawa Barat

---

## 📄 Lisensi

Project ini dibuat untuk keperluan **Tugas Saat di Bersekolah di SMK Bakti Nusantara 666**.
