-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2026 at 10:26 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_spp`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(255) NOT NULL,
  `kompetensi_keahlian` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `kompetensi_keahlian`, `created_at`, `updated_at`) VALUES
(1, 'XII PPLG 1', 'Rekayasa Perangkat Lunak', '2025-10-22 03:42:05', '2025-10-22 03:42:05'),
(2, 'XII PPLG 2', 'Rekayasa Perangkat Lunak', '2025-10-22 03:42:47', '2025-10-22 03:42:47'),
(3, 'XII PPLG 3', 'Rekayasa Perangkat Lunak', '2025-10-22 03:43:03', '2025-10-22 03:43:03'),
(4, 'XII AKT 1', 'Akuntansi', '2025-10-22 03:43:37', '2025-10-22 03:43:37'),
(5, 'XII AKT 2', 'Akuntansi', '2025-10-22 03:43:58', '2025-10-22 03:43:58'),
(6, 'XII DKV', 'Desain Komunikasi Visual', '2025-10-22 03:44:26', '2025-10-22 03:44:26'),
(7, 'XII ANM', 'Animasi', '2025-10-22 03:45:02', '2025-10-22 03:45:02'),
(8, 'XII BDP', 'Bisnis Daring dan Pemasaran', '2025-10-22 03:45:28', '2025-10-22 03:45:28'),
(10, 'XI PPLG 1', 'Rekayasa Perangkat Lunak', '2026-02-09 22:08:57', '2026-02-09 22:09:20');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_10_27_140415_create_personal_access_tokens_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_petugas` bigint(20) UNSIGNED DEFAULT NULL,
  `nisn` varchar(12) NOT NULL,
  `tgl_bayar` date NOT NULL,
  `bulan_dibayar` varchar(20) NOT NULL,
  `tahun_dibayar` int(11) NOT NULL,
  `id_spp` bigint(20) UNSIGNED NOT NULL,
  `jumlah_bayar` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `id_petugas`, `nisn`, `tgl_bayar`, `bulan_dibayar`, `tahun_dibayar`, `id_spp`, `jumlah_bayar`, `created_at`, `updated_at`) VALUES
(20, NULL, '232417070055', '2026-02-10', 'Juli', 2023, 2, 350000.00, '2026-02-09 21:53:48', '2026-02-09 21:53:48'),
(21, NULL, '232417070055', '2026-02-10', 'Agustus', 2023, 2, 350000.00, '2026-02-09 21:53:48', '2026-02-09 21:53:48'),
(22, NULL, '232417070055', '2026-02-10', 'September', 2023, 2, 350000.00, '2026-02-09 21:53:48', '2026-02-09 21:53:48'),
(23, NULL, '232417070055', '2026-02-10', 'Oktober', 2023, 2, 350000.00, '2026-02-09 21:53:48', '2026-02-09 21:53:48'),
(24, NULL, '232417070055', '2026-02-10', 'November', 2023, 2, 350000.00, '2026-02-09 21:53:48', '2026-02-09 21:53:48'),
(25, NULL, '232417070055', '2026-02-10', 'Desember', 2023, 2, 350000.00, '2026-02-09 21:53:48', '2026-02-09 21:53:48'),
(26, NULL, '232417070055', '2026-02-10', 'Juli', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(27, NULL, '232417070055', '2026-02-10', 'Agustus', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(28, NULL, '232417070055', '2026-02-10', 'September', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(29, NULL, '232417070055', '2026-02-10', 'Oktober', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(30, NULL, '232417070055', '2026-02-10', 'November', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(31, NULL, '232417070055', '2026-02-10', 'Desember', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(32, NULL, '232417070055', '2026-02-10', 'Januari', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(33, NULL, '232417070055', '2026-02-10', 'Februari', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(34, NULL, '232417070055', '2026-02-10', 'Maret', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(35, NULL, '232417070055', '2026-02-10', 'April', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(36, NULL, '232417070055', '2026-02-10', 'Mei', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(37, NULL, '232417070055', '2026-02-10', 'Juni', 2024, 2, 350000.00, '2026-02-09 21:54:24', '2026-02-09 21:54:24'),
(38, NULL, '232417070055', '2026-02-10', 'Juli', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(39, NULL, '232417070055', '2026-02-10', 'Agustus', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(40, NULL, '232417070055', '2026-02-10', 'September', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(41, NULL, '232417070055', '2026-02-10', 'Oktober', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(42, NULL, '232417070055', '2026-02-10', 'November', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(43, NULL, '232417070055', '2026-02-10', 'Desember', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(44, NULL, '232417070055', '2026-02-10', 'Januari', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(45, NULL, '232417070055', '2026-02-10', 'Februari', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(46, NULL, '232417070055', '2026-02-10', 'Maret', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(47, NULL, '232417070055', '2026-02-10', 'April', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(48, NULL, '232417070055', '2026-02-10', 'Mei', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(49, NULL, '232417070055', '2026-02-10', 'Juni', 2025, 2, 350000.00, '2026-02-09 21:54:57', '2026-02-09 21:54:57'),
(50, NULL, '232417070055', '2026-02-10', 'Januari', 2026, 2, 350000.00, '2026-02-09 21:56:55', '2026-02-09 21:56:55'),
(51, NULL, '232417070055', '2026-02-10', 'Februari', 2026, 2, 350000.00, '2026-02-09 21:56:55', '2026-02-09 21:56:55');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Siswa', 3, 'mobile-app', 'fd3ad76be61e6aa1add60cb803f5064e842e416b32775a7d21623868f55ef6b6', '[\"*\"]', NULL, NULL, '2025-10-29 03:40:33', '2025-10-29 03:40:33'),
(3, 'App\\Models\\Siswa', 3, 'mobile-app', 'de29999118a8b28227434a40c080722f9b2c51f8eb112eb14c1ab9bb4687279a', '[\"*\"]', NULL, NULL, '2025-10-30 01:24:41', '2025-10-30 01:24:41'),
(6, 'App\\Models\\Siswa', 3, 'mobile-app', '31149d91c1dee5327e2de7bbbd84dbcb6a8972ae7885a9eeeccf82a18266105f', '[\"*\"]', '2025-10-30 17:11:00', NULL, '2025-10-30 17:09:36', '2025-10-30 17:11:00'),
(7, 'App\\Models\\Siswa', 3, 'mobile-app', '54116a72e10ebb4a647796296db4bc0dc0f76b139200f788d6ade10309f85928', '[\"*\"]', '2025-10-30 18:20:58', NULL, '2025-10-30 18:12:34', '2025-10-30 18:20:58'),
(8, 'App\\Models\\Siswa', 3, 'mobile-app', 'fc77156a236569d86c5eb9638bd37bcbcddb414e4f257c4ffbd54e90b6727b5a', '[\"*\"]', '2025-10-30 18:46:32', NULL, '2025-10-30 18:43:46', '2025-10-30 18:46:32'),
(9, 'App\\Models\\Siswa', 3, 'mobile-app', '79e9fba908aa02c65d17e1980e58cb894a5bd853960b9a63cf00882fd3585c70', '[\"*\"]', '2025-11-01 04:17:41', NULL, '2025-11-01 04:15:26', '2025-11-01 04:17:41'),
(11, 'App\\Models\\Siswa', 3, 'mobile-app', '69d646dfba624b9a7113ba43d9bf8432dd6ba698697cd15dbd3b0f999e2a1bb4', '[\"*\"]', '2025-11-01 05:46:44', NULL, '2025-11-01 05:44:00', '2025-11-01 05:46:44'),
(12, 'App\\Models\\Siswa', 2, 'mobile-app', '0b4cb09f80e219036cfa063d5446032fe6aaa0fe8b32219559cc9fc5089eecb7', '[\"*\"]', '2025-11-02 01:17:11', NULL, '2025-11-02 00:53:43', '2025-11-02 01:17:11'),
(15, 'App\\Models\\Siswa', 8, 'mobile-app', '004cbb663baa8d8df7990d53d1f1b8944d421f2a6a291eed1c705f464bebaac0', '[\"*\"]', '2026-01-12 01:07:39', NULL, '2026-01-12 00:42:39', '2026-01-12 01:07:39');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_petugas` varchar(255) NOT NULL,
  `level` enum('admin','petugas') NOT NULL DEFAULT 'petugas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id`, `username`, `password`, `nama_petugas`, `level`, `created_at`, `updated_at`) VALUES
(1, 'tri', '$2y$12$bxYu6UGsZt2oTRaw4EcnCeIeDg3BEFXg.wAUBZbGjBiv1DnPGPOxu', 'trian', 'admin', '2025-10-22 22:28:03', '2026-01-11 20:34:20'),
(2, 'abduloh', '$2y$12$qcbUlS5bzCBUSWCc4u2mZ.sqUfOKQrIePxZh7HihIIq99yNDcz.Sa', 'abduloh aja', 'petugas', '2025-10-25 05:08:15', '2026-01-11 20:34:30');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('KDiJqlLALMwo8XwoycbhGf15w12Zn1YhS8DkQXc1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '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', 1774858420);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nisn` varchar(12) NOT NULL,
  `nis` varchar(12) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `id_kelas` bigint(20) UNSIGNED NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(15) NOT NULL,
  `id_spp` bigint(20) UNSIGNED NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nisn`, `nis`, `nama`, `id_kelas`, `alamat`, `no_telp`, `id_spp`, `password`, `created_at`, `updated_at`) VALUES
(8, '232417070055', '244342244342', 'Muhammad Gathan Prayoga', 1, 'Taman Cileunyi', '085147414090', 2, '$2y$12$LOrg33xGwe8sPOep5Wo.e.CDzRrGncSKDlxk..m12xCleirBowR4.', '2026-01-11 21:27:18', '2026-01-11 21:38:00'),
(9, '242517070055', '24250055', 'Keisha Putri', 10, 'Kiaracondong', '085860596462', 3, '$2y$12$IaMtYGPMF8g966eFanIAg.LbCj6DAad31ESDGunDXw8.8j3N7WYCO', '2026-02-09 22:46:47', '2026-02-09 22:46:47');

-- --------------------------------------------------------

--
-- Table structure for table `spp`
--

CREATE TABLE `spp` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tahun` int(11) NOT NULL,
  `nominal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `spp`
--

INSERT INTO `spp` (`id`, `tahun`, `nominal`, `created_at`, `updated_at`) VALUES
(1, 2025, 300000.00, '2025-10-22 04:28:09', '2025-10-22 04:28:09'),
(2, 2026, 350000.00, '2026-01-11 20:34:47', '2026-01-11 20:34:47'),
(3, 2024, 350000.00, '2026-02-09 21:37:23', '2026-02-09 21:37:23'),
(4, 2023, 350000.00, '2026-02-09 21:41:27', '2026-02-09 21:41:27');

-- --------------------------------------------------------

--
-- Table structure for table `tanggungan`
--

CREATE TABLE `tanggungan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nisn` varchar(12) NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `tahun` int(11) NOT NULL,
  `id_spp` bigint(20) UNSIGNED NOT NULL,
  `status` enum('belum_bayar','lunas') NOT NULL DEFAULT 'belum_bayar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tanggungan`
--

INSERT INTO `tanggungan` (`id`, `nisn`, `bulan`, `tahun`, `id_spp`, `status`, `created_at`, `updated_at`) VALUES
(1, '232417070055', 'Juli', 2023, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(2, '232417070055', 'Agustus', 2023, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(3, '232417070055', 'September', 2023, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(4, '232417070055', 'Oktober', 2023, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(5, '232417070055', 'November', 2023, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(6, '232417070055', 'Desember', 2023, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(7, '232417070055', 'Januari', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(8, '232417070055', 'Februari', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(9, '232417070055', 'Maret', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(10, '232417070055', 'April', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(11, '232417070055', 'Mei', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(12, '232417070055', 'Juni', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(13, '232417070055', 'Juli', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(14, '232417070055', 'Agustus', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(15, '232417070055', 'September', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(16, '232417070055', 'Oktober', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(17, '232417070055', 'November', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(18, '232417070055', 'Desember', 2024, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(19, '232417070055', 'Januari', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(20, '232417070055', 'Februari', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(21, '232417070055', 'Maret', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(22, '232417070055', 'April', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(23, '232417070055', 'Mei', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(24, '232417070055', 'Juni', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(25, '232417070055', 'Juli', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(26, '232417070055', 'Agustus', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(27, '232417070055', 'September', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(28, '232417070055', 'Oktober', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(29, '232417070055', 'November', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(30, '232417070055', 'Desember', 2025, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(31, '232417070055', 'Januari', 2026, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(32, '232417070055', 'Februari', 2026, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(33, '232417070055', 'Maret', 2026, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(34, '232417070055', 'April', 2026, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(35, '232417070055', 'Mei', 2026, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(36, '232417070055', 'Juni', 2026, 2, 'belum_bayar', '2026-02-09 22:22:37', '2026-02-09 22:22:37'),
(37, '242517070055', 'Juli', 2024, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(38, '242517070055', 'Agustus', 2024, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(39, '242517070055', 'September', 2024, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(40, '242517070055', 'Oktober', 2024, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(41, '242517070055', 'November', 2024, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(42, '242517070055', 'Desember', 2024, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(43, '242517070055', 'Januari', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(44, '242517070055', 'Februari', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(45, '242517070055', 'Maret', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(46, '242517070055', 'April', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(47, '242517070055', 'Mei', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(48, '242517070055', 'Juni', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(49, '242517070055', 'Juli', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(50, '242517070055', 'Agustus', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(51, '242517070055', 'September', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(52, '242517070055', 'Oktober', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(53, '242517070055', 'November', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(54, '242517070055', 'Desember', 2025, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(55, '242517070055', 'Januari', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(56, '242517070055', 'Februari', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(57, '242517070055', 'Maret', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(58, '242517070055', 'April', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(59, '242517070055', 'Mei', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(60, '242517070055', 'Juni', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(61, '242517070055', 'Juli', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(62, '242517070055', 'Agustus', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(63, '242517070055', 'September', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(64, '242517070055', 'Oktober', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(65, '242517070055', 'November', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(66, '242517070055', 'Desember', 2026, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(67, '242517070055', 'Januari', 2027, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(68, '242517070055', 'Februari', 2027, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(69, '242517070055', 'Maret', 2027, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(70, '242517070055', 'April', 2027, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(71, '242517070055', 'Mei', 2027, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47'),
(72, '242517070055', 'Juni', 2027, 3, 'belum_bayar', '2026-02-09 22:46:47', '2026-02-09 22:46:47');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_petugas` (`id_petugas`),
  ADD KEY `id_spp` (`id_spp`),
  ADD KEY `pembayaran_ibfk_2` (`nisn`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nisn` (`nisn`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD KEY `id_kelas` (`id_kelas`),
  ADD KEY `id_spp` (`id_spp`);

--
-- Indexes for table `spp`
--
ALTER TABLE `spp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tanggungan`
--
ALTER TABLE `tanggungan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_spp` (`id_spp`),
  ADD KEY `tanggungan_ibfk_1` (`nisn`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `spp`
--
ALTER TABLE `spp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tanggungan`
--
ALTER TABLE `tanggungan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`nisn`) REFERENCES `siswa` (`nisn`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pembayaran_ibfk_3` FOREIGN KEY (`id_spp`) REFERENCES `spp` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `siswa_ibfk_2` FOREIGN KEY (`id_spp`) REFERENCES `spp` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tanggungan`
--
ALTER TABLE `tanggungan`
  ADD CONSTRAINT `tanggungan_ibfk_1` FOREIGN KEY (`nisn`) REFERENCES `siswa` (`nisn`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tanggungan_ibfk_2` FOREIGN KEY (`id_spp`) REFERENCES `spp` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
