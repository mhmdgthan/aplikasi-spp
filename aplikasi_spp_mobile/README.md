# 📱 SPP Baknus 666 — Aplikasi Mobile Siswa

<div align="center">

![Flutter](https://img.shields.io/badge/Flutter-3.x-02569B?style=for-the-badge&logo=flutter&logoColor=white)
![Dart](https://img.shields.io/badge/Dart-3.x-0175C2?style=for-the-badge&logo=dart&logoColor=white)
![Laravel API](https://img.shields.io/badge/Laravel_API-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)

**Aplikasi mobile untuk siswa dalam memantau dan membayar SPP secara digital.**

Dibuat sebagai proyek Ujian Kompetensi Kejuruan (UKK) oleh **Muhammad Gathan Prayoga**
SMK Bakti Nusantara 666 · XII PPLG 1 · 2026

</div>

---

## 📋 Deskripsi

SPP Baknus 666 Mobile adalah aplikasi berbasis **Flutter** yang terhubung ke backend **Laravel API**. Aplikasi ini khusus untuk siswa agar dapat memantau tanggungan SPP dan riwayat pembayaran secara real-time dari smartphone maupun browser.

---

## ✨ Fitur Utama

- 🔐 **Login** menggunakan NISN/NIS dan password
- 📊 **Dashboard** informasi siswa dan status SPP
- 📅 **Tanggungan SPP** daftar tagihan per bulan
- 📄 **Riwayat Pembayaran** histori pembayaran yang sudah dilakukan
- 👤 **Profil Siswa** informasi data diri dan kelas

---

## 🛠️ Teknologi

| Kategori | Teknologi |
|----------|-----------|
| Framework | Flutter 3.x |
| Bahasa | Dart 3.x |
| State Management | Provider 6.x |
| HTTP Client | http 1.2.x |
| Local Storage | shared_preferences 2.x |
| Backend API | Laravel 11.x (REST API) |

---

## 🚀 Cara Menjalankan

### Prasyarat
- Flutter SDK sudah terinstall (`flutter doctor` tidak ada error)
- Backend Laravel sudah berjalan

### Langkah

```bash
# 1. Masuk ke folder project
cd aplikasi_spp_mobile

# 2. Install dependencies
flutter pub get

# 3. Jalankan aplikasi
flutter run
```

### Jalankan sebagai Web (akses dari browser)

```bash
flutter run -d edge
# atau
flutter run -d chrome
```

Akses di browser: `http://localhost:PORT`

### Build APK (untuk HP Android)

```bash
flutter build apk --release
```

APK tersedia di: `build\app\outputs\flutter-apk\app-release.apk`

---

## ⚙️ Konfigurasi API

Sesuaikan IP backend di file `lib/config/api_config.dart`:

```dart
// Untuk run di komputer (web)
static const String baseUrl = 'http://localhost:8000/api';

// Untuk build APK (akses dari HP)
static const String baseUrl = 'http://192.168.1.119:8000/api';
```

> Pastikan HP dan komputer terhubung ke jaringan WiFi yang sama saat menggunakan APK.

---

## 🔐 Akun Demo

| NISN | Password |
|------|----------|
| `232417070055` | `siswabn123` |
| `242517070055` | `siswabn123` |

---

## 🔗 Koneksi ke Backend

Aplikasi ini membutuhkan backend Laravel yang berjalan. Jalankan backend dengan:

```bash
# Di folder aplikasi-spp
php artisan serve --host=0.0.0.0 --port=8000
```

Pastikan backend sudah berjalan sebelum membuka aplikasi mobile.

---

## 📁 Struktur Project

```
lib/
├── config/
│   └── api_config.dart       # Konfigurasi URL API
├── models/
│   ├── siswa_model.dart       # Model data siswa
│   └── tanggungan_model.dart  # Model data tanggungan
├── providers/
│   └── auth_provider.dart     # State management auth
├── screens/
│   ├── login_screen.dart      # Halaman login
│   ├── home_screen.dart       # Dashboard utama
│   └── ...
├── services/
│   └── api_service.dart       # HTTP request ke backend
└── main.dart                  # Entry point aplikasi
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
