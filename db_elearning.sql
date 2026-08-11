-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 05, 2026 at 07:20 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_elearning`
--

-- --------------------------------------------------------

--
-- Table structure for table `absen`
--

CREATE TABLE `absen` (
  `id` bigint UNSIGNED NOT NULL,
  `jadwal_id` bigint NOT NULL,
  `siswa_id` bigint NOT NULL,
  `absen_type` enum('hadir','izin','sakit','alpa') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hadir',
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `absen`
--

INSERT INTO `absen` (`id`, `jadwal_id`, `siswa_id`, `absen_type`, `keterangan`, `created_at`, `updated_at`) VALUES
(2, 3, 3, 'hadir', 'pergi di pasar', '2026-06-30 05:22:36', '2026-07-21 16:52:44'),
(3, 3, 4, 'hadir', '-', '2026-06-30 05:22:36', '2026-07-21 16:52:44'),
(4, 3, 5, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(5, 3, 6, 'izin', NULL, '2026-06-30 05:22:36', '2026-07-21 16:52:44'),
(6, 3, 7, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(7, 3, 8, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(8, 3, 9, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(9, 3, 10, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(10, 3, 11, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(11, 3, 12, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(12, 3, 13, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(13, 3, 14, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(14, 3, 15, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(15, 3, 16, 'hadir', NULL, '2026-06-30 05:22:36', '2026-06-30 05:22:36'),
(16, 6, 3, 'izin', 'acara keluarga', '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(17, 6, 4, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(18, 6, 5, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(19, 6, 6, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(20, 6, 7, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(21, 6, 8, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(22, 6, 9, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(23, 6, 10, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(24, 6, 11, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(25, 6, 12, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(26, 6, 13, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(27, 6, 14, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(28, 6, 15, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(29, 6, 16, 'hadir', NULL, '2026-07-03 20:14:42', '2026-07-03 20:14:42'),
(30, 1, 17, 'izin', 'ke pasarki', '2026-07-06 03:52:28', '2026-07-06 04:14:09'),
(31, 1, 18, 'alpa', 'kabur', '2026-07-06 03:52:28', '2026-07-06 04:14:09'),
(32, 1, 19, 'hadir', NULL, '2026-07-06 03:52:28', '2026-07-06 03:52:28'),
(33, 1, 20, 'hadir', NULL, '2026-07-06 03:52:28', '2026-07-06 03:52:28'),
(34, 1, 21, 'hadir', NULL, '2026-07-06 03:52:28', '2026-07-06 03:52:28'),
(35, 1, 22, 'izin', NULL, '2026-07-06 03:52:28', '2026-07-06 04:50:43'),
(36, 1, 23, 'hadir', NULL, '2026-07-06 03:52:28', '2026-07-06 03:52:28'),
(37, 1, 24, 'izin', NULL, '2026-07-06 03:52:28', '2026-07-06 04:50:43'),
(38, 1, 25, 'hadir', NULL, '2026-07-06 03:52:28', '2026-07-06 03:52:28'),
(39, 1, 26, 'hadir', NULL, '2026-07-06 03:52:28', '2026-07-06 03:52:28'),
(40, 1, 27, 'hadir', NULL, '2026-07-06 03:52:28', '2026-07-06 03:52:28'),
(41, 1, 28, 'hadir', NULL, '2026-07-06 03:52:28', '2026-07-06 03:52:28');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id` bigint UNSIGNED NOT NULL,
  `nip` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jk` enum('L','P') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'L',
  `no_hp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id`, `nip`, `nama`, `jk`, `no_hp`, `alamat`, `created_at`, `updated_at`) VALUES
(3, '19760701 200701 2 032', 'NURJANNAH.L, S.Pd,Gr', 'P', '085796603002', 'Dusun Balang-balang Desa Maharayya Kec.Bontomatene', '2026-06-11 08:47:35', '2026-06-11 08:47:35'),
(4, '19860501 202221 2 036', 'DIAN EGA ANI WAHYUNI, S.Pd,Gr', 'P', '085389766661', 'Bontojaya, Desa Bonea Timur Kec. Bontomanai', '2026-06-11 08:48:01', '2026-06-11 08:48:01'),
(5, '19851104 202221 2 016', 'NUR AENI,S.Pd,Gr', 'P', '085299231885', 'Batu Bullung Desa Bonea makmur Kec. Bontomanai', '2026-06-11 08:48:27', '2026-06-11 08:48:27'),
(6, '19740616 202321 2 001', 'ROSMINAH, S.Pd,Gr', 'P', 'Bontojaya, Desa Bonea Timur Kec. Bontomanai', '081340154481', '2026-06-11 08:48:57', '2026-06-11 08:48:57'),
(7, '19730320 202421 2 002', 'NIRWANA, S.Pd.I,Gr', 'P', '085343839611', 'Bontonaraja Desa Bonea makmur Kec.Bontomanai', '2026-06-11 08:49:25', '2026-06-11 08:49:25'),
(8, '19980502 202421 2 013', 'RITA ARIANTI, S.Pd,Gr', 'P', '081523656156', 'Dusun Balang-balang Desa Maharayya Kec.Bontomatene', '2026-06-11 08:49:59', '2026-06-11 08:49:59'),
(9, '19880507 202521 2 106', 'HASNIATI, S.Pd.I,Gr', 'P', '082323115577', 'Lembang Bau Desa Bonea Timur Kec.Bontomanai', '2026-06-11 08:50:44', '2026-06-11 08:50:44'),
(10, '-', 'ASTUTI INDRIANI,S.Pd', 'P', '-', '-', '2026-06-11 08:51:04', '2026-06-11 08:51:04'),
(11, 'Nip. 19930109 202521 2 096', 'MITRAWATI, S.Pd', 'P', '082343781011', 'Lembang Bau Desa Bonea Timur Kec.Bontomanai', '2026-06-11 08:51:24', '2026-06-11 08:51:24'),
(12, '19870724 202521 2 106', 'KARWANI, S.Pd.I', 'P', '082190234029', 'Lembang Bau Desa Bonea Timur Kec.Bontomanai', '2026-06-11 08:51:55', '2026-06-11 08:51:55'),
(13, '19920703 202521 1 079', 'MUHAMMAD NURDIN, S.Pd', 'L', '081244611148', 'Teko Desa Bontokoraang Kec.Bontomanai', '2026-06-11 08:52:36', '2026-06-11 08:52:36'),
(14, '19910111 202521 2 145', 'Gr. NUR HIKMA, S.Pd', 'P', '082347158470', 'Tambera Jaya Desa Bonea makmur Kec.Bontomanai', '2026-06-11 08:53:00', '2026-06-11 08:53:00'),
(15, '-', 'HASMIN', 'L', '-', '-', '2026-06-11 08:53:19', '2026-06-11 08:53:19');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `media_belajar_id` bigint NOT NULL,
  `kelas_id` bigint NOT NULL,
  `guru_id` bigint NOT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id`, `tanggal`, `jam`, `media_belajar_id`, `kelas_id`, `guru_id`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, '2026-06-18', '00:00:00', 4, 1, 3, 'tes', '2026-06-15 09:26:08', '2026-06-15 09:26:08'),
(2, '2026-06-18', '00:00:00', 6, 1, 4, 'Bangun Ruangan', '2026-06-16 18:22:12', '2026-06-17 08:28:21'),
(3, '2026-07-26', '08:30:00', 10, 2, 12, 'Belajar IPA', '2026-06-20 03:37:20', '2026-07-26 02:51:56'),
(4, '2026-06-30', '00:00:00', 9, 1, 12, 'Jadwal Mengjar', '2026-06-30 04:31:10', '2026-06-30 04:31:10'),
(6, '2026-07-04', '08:00:00', 9, 2, 6, 'pengelolaan limbah', '2026-07-03 20:09:04', '2026-07-03 20:09:04'),
(7, '2026-07-26', '19:00:00', 10, 2, 3, 'pengelolaan limbah', '2026-07-26 02:57:36', '2026-07-26 02:57:36');

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_siswa`
--

CREATE TABLE `jawaban_siswa` (
  `id` bigint UNSIGNED NOT NULL,
  `media_belajar_id` bigint NOT NULL,
  `soal_id` bigint NOT NULL,
  `siswa_id` bigint NOT NULL,
  `jawaban` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jawaban_siswa`
--

INSERT INTO `jawaban_siswa` (`id`, `media_belajar_id`, `soal_id`, `siswa_id`, `jawaban`, `created_at`, `updated_at`) VALUES
(1, 1, 9, 17, 'a', '2026-06-16 04:48:21', '2026-06-16 06:27:12'),
(4, 1, 10, 17, 'a', '2026-06-16 06:19:56', '2026-06-16 06:35:06'),
(5, 1, 9, 20, 'd', '2026-06-16 06:36:08', '2026-06-16 06:36:28'),
(6, 1, 10, 20, 'b', '2026-06-16 06:36:19', '2026-06-16 06:36:19'),
(7, 3, 15, 20, 'b', '2026-06-20 03:41:27', '2026-06-20 03:41:27'),
(8, 3, 16, 20, 'b', '2026-06-20 03:41:45', '2026-06-20 03:41:45'),
(9, 3, 19, 3, 'b', '2026-07-26 02:58:43', '2026-07-26 02:58:43');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'IV', '2026-06-10 08:30:25', '2026-06-11 08:37:55'),
(2, 'V', '2026-06-10 08:31:14', '2026-06-11 08:38:04');

-- --------------------------------------------------------

--
-- Table structure for table `media_belajar`
--

CREATE TABLE `media_belajar` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `thumbanil` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_youtube` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media_belajar`
--

INSERT INTO `media_belajar` (`id`, `judul`, `deskripsi`, `thumbanil`, `link_youtube`, `created_at`, `updated_at`) VALUES
(4, 'Mengenal Rantai Makanan', '<h3 data-path-to-node=\"7\">🎭 Peran dalam Rantai Makanan</h3><p data-path-to-node=\"8\">Di dalam setiap rantai makanan, makhluk hidup memiliki tugas dan perannya masing-masing, yaitu:</p><ul data-path-to-node=\"9\"><li><p data-path-to-node=\"9,0,0\"><b data-path-to-node=\"9,0,0\" data-index-in-node=\"0\">🌱 Produsen (Penghasil Makanan):</b> Makhluk hidup yang bisa membuat makanannya sendiri melalui bantuan sinar matahari (fotosintesis).</p><ul data-path-to-node=\"9,0,1\"><li><p data-path-to-node=\"9,0,1,0,0\"><i data-path-to-node=\"9,0,1,0,0\" data-index-in-node=\"0\">Contoh:</i> Rumput, padi, pohon, dan tumbuhan hijau lainnya.</p></li></ul></li><li><p data-path-to-node=\"9,1,0\"><b data-path-to-node=\"9,1,0\" data-index-in-node=\"0\">🐇 Konsumen (Pemakai):</b> Makhluk hidup yang tidak bisa membuat makanan sendiri dan harus memakan makhluk hidup lain. Konsumen terbagi menjadi beberapa tingkat:</p><ul data-path-to-node=\"9,1,1\"><li><p data-path-to-node=\"9,1,1,0,0\"><b data-path-to-node=\"9,1,1,0,0\" data-index-in-node=\"0\">Konsumen Tingkat I:</b> Hewan pemakan tumbuhan (Herbivora) seperti belalang, ulat, tikus, atau sapi.</p></li><li><p data-path-to-node=\"9,1,1,1,0\"><b data-path-to-node=\"9,1,1,1,0\" data-index-in-node=\"0\">Konsumen Tingkat II:</b> Hewan pemakan daging (Karnivora/Omnivora) yang memakan konsumen tingkat I. Contohnya katak, ayam, atau burung kecil.</p></li><li><p data-path-to-node=\"9,1,1,2,0\"><b data-path-to-node=\"9,1,1,2,0\" data-index-in-node=\"0\">Konsumen Puncak:</b> Hewan predator yang tidak dimakan oleh hewan lain, seperti elang, harimau, atau singa.</p></li></ul></li><li><p data-path-to-node=\"9,2,0\"><b data-path-to-node=\"9,2,0\" data-index-in-node=\"0\">🍄 Pengurai (Dekomposer):</b> Makhluk hidup yang bertugas menguraikan sisa-sisa tubuh makhluk hidup yang sudah mati agar nutrisinya bisa kembali menyuburkan tanah untuk tumbuhan.</p><ul data-path-to-node=\"9,2,1\"><li><p data-path-to-node=\"9,2,1,0,0\"><i data-path-to-node=\"9,2,1,0,0\" data-index-in-node=\"0\">Contoh:</i> Cacing tanah, jamur, dan bakteri.</p></li></ul></li></ul><h3 data-path-to-node=\"11\">🧩 Contoh Rantai Makanan di Sawah</h3><p data-path-to-node=\"12\">Agar lebih mudah dimengerti, mari kita lihat contoh rantai makanan yang sering terjadi di ekosistem sawah:</p><blockquote data-path-to-node=\"13\"><p data-path-to-node=\"13,0\"><b data-path-to-node=\"13,0\" data-index-in-node=\"0\">Padi ➡️ Tikus ➡️ Ular ➡️ Burung Elang ➡️ Jamur (Pengurai)</b></p></blockquote><p data-path-to-node=\"14\"><b data-path-to-node=\"14\" data-index-in-node=\"0\">Penjelasannya:</b></p><ol start=\"1\" data-path-to-node=\"15\"><li><p data-path-to-node=\"15,0,0\"><b data-path-to-node=\"15,0,0\" data-index-in-node=\"0\">Padi</b> (Produsen) dimakan oleh <b data-path-to-node=\"15,0,0\" data-index-in-node=\"29\">Tikus</b>.</p></li><li><p data-path-to-node=\"15,1,0\"><b data-path-to-node=\"15,1,0\" data-index-in-node=\"0\">Tikus</b> (Konsumen Tingkat I) dimakan oleh <b data-path-to-node=\"15,1,0\" data-index-in-node=\"40\">Ular</b>.</p></li><li><p data-path-to-node=\"15,2,0\"><b data-path-to-node=\"15,2,0\" data-index-in-node=\"0\">Ular</b> (Konsumen Tingkat II) dimakan oleh <b data-path-to-node=\"15,2,0\" data-index-in-node=\"40\">Burung Elang</b>.</p></li><li><p data-path-to-node=\"15,3,0\">Saat <b data-path-to-node=\"15,3,0\" data-index-in-node=\"5\">Burung Elang</b> (Konsumen Puncak) mati, tubuhnya akan diuraikan oleh <b data-path-to-node=\"15,3,0\" data-index-in-node=\"71\">Jamur/Bakteri</b> (Pengurai) dan menjadi pupuk bagi tanaman padi.</p></li></ol><h3 data-path-to-node=\"17\">🎯 Tujuan Pembelajaran</h3><p data-path-to-node=\"18\">Setelah mempelajari materi ini, diharapkan siswa mampu:</p><ol start=\"1\" data-path-to-node=\"19\"><li><p data-path-to-node=\"19,0,0\">Memahami pengertian dari rantai makanan.</p></li><li><p data-path-to-node=\"19,1,0\">Menyebutkan peran makhluk hidup dalam sebuah ekosistem (Produsen, Konsumen, Pengurai).</p></li><li><p data-path-to-node=\"19,2,0\">Membuat contoh urutan rantai makanan pada berbagai ekosistem (seperti ekosistem sawah, hutan, atau laut).</p></li></ol>', '6a2b60210f649.png', 'https://www.youtube.com/watch?v=Ibv6duDhWeU', '2026-06-11 17:25:53', '2026-06-11 17:25:53'),
(10, 'DILLA', '<p>TESTESTES</p>', '6a65e630387cc.png', 'https://youtu.be/nkMMrEggDD4?si=aEVSBj1T2o3RruHL', '2026-07-26 02:49:20', '2026-07-26 02:49:20');

--
-- Triggers `media_belajar`
--
DELIMITER $$
CREATE TRIGGER `del_soal` AFTER DELETE ON `media_belajar` FOR EACH ROW DELETE FROM soal WHERE media_belajar_id = OLD.id
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(3, '2026_05_18_222411_create_master_data_table', 1),
(4, '2026_05_18_223133_create_media_belajar_table', 2),
(5, '2026_05_18_223452_create_jadwal_table', 2),
(6, '2026_06_16_113118_create_jawaban_siswa_table', 3),
(7, '2026_06_30_124411_create_absen_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint UNSIGNED NOT NULL,
  `nis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jk` enum('L','P') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'L',
  `kelas_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nama`, `jk`, `kelas_id`, `created_at`, `updated_at`) VALUES
(3, '03552122', 'AHLAN AIMAR', 'L', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(4, '03562122', 'AINUN AZZAHRA', 'P', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(5, '03572122', 'AINUN MUGFIRAH', 'P', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(6, '03582122', 'ALBY ALFARIL SAHRUL', 'L', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(7, '03592122', 'ALIFA', 'P', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(8, '03602122', 'AMRIADI', 'L', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(9, '03612122', 'ASRAL GHIFARI', 'L', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(10, '03622122', 'GYAN ARDHANI', 'L', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(11, '03402021', 'HAFIDZUN AMANAH', 'L', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(12, '03412021', 'IRSAL', 'L', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(13, '03632122', 'NOVA ARIANTI', 'P', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(14, '03642122', 'NUR UBAY', 'L', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(15, '03652122', 'RAFA REYNANDA', 'L', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(16, '03672122', 'UFAIRA NUR AFIFAH', 'P', 2, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(17, '03702223', 'ABYAN ARKAN', 'L', 1, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(18, '03712223', 'ADIRA AZZAHRA HUSRI', 'P', 1, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(19, '03722223', 'ANDI ADARA QAISARA', 'P', 1, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(20, '03732223', 'ANNISA HUFAIRA', 'P', 1, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(21, '03742223', 'ANUGRA RAMADANA', 'L', 1, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(22, '03752223', 'ATHAYA NAJIB ZAHIRULHAQ', 'L', 1, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(23, '03762223', 'BILAL ANUGRAH', 'L', 1, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(24, '03772223', 'MUHAMMAD FADLI', 'L', 1, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(25, '03782223', 'MUHAMMAD IQBAL', 'L', 1, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(26, '03792223', 'NABIL AL  MUQTADIR', 'L', 1, '2026-06-11 16:00:00', '2026-06-11 16:00:00'),
(27, '03802223', 'RIWANSYAH', 'L', 1, '2026-06-11 16:00:00', '2026-06-15 09:43:32'),
(28, '03812223', 'SYAHDAN AL FARIQ', 'L', 1, '2026-06-11 16:00:00', '2026-06-15 09:43:47');

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id` bigint UNSIGNED NOT NULL,
  `media_belajar_id` bigint NOT NULL,
  `soal` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pilihan_a` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pilihan_b` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pilihan_c` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pilihan_d` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` enum('a','b','c','d') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id`, `media_belajar_id`, `soal`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `pilihan_d`, `jawaban`, `created_at`, `updated_at`) VALUES
(9, 4, '<p><span style=\"color: rgb(31, 31, 31); font-family: &quot;Google Sans Flex&quot;, &quot;Google Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 15px; white-space: pre-wrap;\">Dalam sebuah ekosistem sawah, urutan rantai makanan yang benar adalah...</span></p>', '<p>Padi → Katak → Belalang → Ular</p>', '<p>Belalang → Padi → Ular → Katak</p>', '<p>Ular → Katak → Belalang → Padi</p>', '<p>Padi → Belalang → Katak → Ular</p>', 'd', '2026-06-15 08:53:48', '2026-06-15 08:53:48'),
(10, 4, '<p><span style=\"color: rgb(31, 31, 31); font-family: &quot;Google Sans Flex&quot;, &quot;Google Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 15px; white-space: pre-wrap;\">Dalam sebuah ekosistem sawah, manakah organisme yang memiliki peran paling krusial sebagai penyedia energi utama bagi seluruh rantai makanan?</span></p>', '<p>Padi</p>', '<p>Belalang</p>', '<p>Jamur</p>', '<p>Burung Elang</p>', 'b', '2026-06-15 08:53:48', '2026-06-15 08:53:48'),
(19, 10, '<p>SIAPAKAHA DILLA</p>', '<p>MANUSIA</p>', '<p>HEWAN</p>', '<p>ANAK ORANG</p>', '<p>ANAK MAMA</p>', 'a', '2026-07-26 02:49:20', '2026-07-26 02:49:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('admin','guru','siswa','kepsek') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'siswa',
  `data_id` bigint DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `level`, `data_id`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'admin', NULL, '$2y$10$PlNxkeNa97daylc48kfO5OuxPBTV3wMdTNJ9gV8WLzesNr5V8yNWi', '2026-06-10 07:35:49', '2026-06-10 07:35:49'),
(2, 'NURJANNAH.L, S.Pd,Gr', '111', 'guru', 3, '$2y$10$0eJvmKeOIKsH.IkW0FWjpOc4f2ko5AHvs2EpqOMnPzLavFXsWyqL2', '2026-06-15 09:33:28', '2026-06-15 09:33:28'),
(3, 'ABYAN ARKAN', '03702223', 'siswa', 17, '$2y$10$RgWJe46UNmHfj.ouB3DWI.Xs8uz5nFykAqT67iSKzEN6F3CRxYMRi', '2026-06-15 09:35:24', '2026-06-15 09:35:24'),
(4, 'ADIRA AZZAHRA HUSRI', '03712223', 'siswa', 18, '$2y$10$xu4CT54vbIyGUPMT/SLJQ.KkDip76beJK.hrZcYZ.TYkk0yk0LTQ6', '2026-06-15 09:35:50', '2026-06-15 09:35:50'),
(5, 'ANDI ADARA QAISARA', '03722223', 'siswa', 19, '$2y$10$7EqYltEHpPjJsAWqzLX/y.gC3S4fAjkVF6WU4.QyVl/5zWEZvJJhe', '2026-06-15 09:36:11', '2026-06-15 09:36:11'),
(6, 'ANNISA HUFAIRA', '03732223', 'siswa', 20, '$2y$10$cZE1dNM5UZAy3iY5uNl5neEg/eIAOJJBQx2QEKJqaxW31SDZyij0W', '2026-06-15 09:36:31', '2026-06-15 09:36:31'),
(7, 'ANUGRA RAMADANA', '03742223', 'siswa', 21, '$2y$10$qbeB/YdXMNSmSrqF85eAnOXm8Y1eRcMe8zhGpUOKvRwVZQtbx9lyu', '2026-06-15 09:36:51', '2026-06-15 09:36:51'),
(8, 'ATHAYA NAJIB ZAHIRULHAQ', '03752223', 'siswa', 22, '$2y$10$Nl8M0S/Y.3xNvKF.bYBVmOexYEpP2yTTMXMK71xDdzMnkVY3o78.q', '2026-06-15 09:37:08', '2026-06-15 09:37:08'),
(9, 'BILAL ANUGRAH', '03762223', 'siswa', 23, '$2y$10$VYAIUmKYmTjX1i1B6p4WEueukPs/ceMp56xHYTjTfcM/qmr5BVUtS', '2026-06-15 09:37:28', '2026-06-15 09:37:28'),
(10, 'MUHAMMAD FADLI', '03772223', 'siswa', 24, '$2y$10$1tgt9acaHKkA1uu/BXKUneb5g46mR0BnIhpfMatowNENr1GnMgr0e', '2026-06-15 09:37:46', '2026-06-15 09:37:46'),
(11, 'MUHAMMAD IQBAL', '03782223', 'siswa', 25, '$2y$10$uZ3tg69/teVer2SnrG1HF./HL9I3lE0qyzJs3QthcyOnYOkJR.3aO', '2026-06-15 09:38:10', '2026-06-15 09:38:10'),
(12, 'NABIL AL MUQTADIR', '03792223', 'siswa', 26, '$2y$10$6hCzYVKUIo8V9Ta5Ww1dA./Hxuq.vmChypKH1oXcPPsBLrCa1FMLq', '2026-06-15 09:42:07', '2026-06-15 09:42:07'),
(14, 'RIWANSYAH', '03802223', 'siswa', 27, '$2y$10$XOTEr7fZX9qZb.hDsKjd3.GT/LL4BXYkyEvqX7jfnVyiOBP0W8E12', '2026-06-15 09:44:00', '2026-06-15 09:44:00'),
(15, 'SYAHDAN AL FARIQ', '03812223', 'siswa', 28, '$2y$10$Zjhg8Lmp7CcW3RTiThMh.esOe4oKYFvLhOUDqoJvOnFCEq956zf9q', '2026-06-15 09:44:24', '2026-06-15 09:44:24'),
(16, 'DIAN EGA ANI WAHYUNI, S.Pd,Gr', '222', 'guru', 4, '$2y$10$xIELCWp0dlfYxyZ1a4pQm.zw1GGbTTFsIcWq/ArsqVjmIZ36H5zy.', '2026-06-15 18:23:26', '2026-06-15 18:23:26'),
(17, 'AHLAN AIMAR', '03552122', 'siswa', 3, '$2y$10$IV9TsFuOgkRZN.c5kD0kju/dYeuemlrA51MUwXXB7CsZTfb26hhRq', '2026-06-20 03:33:59', '2026-06-20 03:33:59'),
(19, 'KARWANI, S,Pd,I', '333', 'guru', 12, '$2y$10$UVqm/PMVfukDxTIbC3OMR.aGVNTTvpr5uCRfJdd7Z.pi1MrsicXZa', '2026-06-20 03:38:19', '2026-06-20 03:38:19'),
(20, 'ROSPINAH, S.Pd, Gr', 'kepsek', 'kepsek', 6, '$2y$10$DbLHo60giuIv4TtE2bp6POH2OswBaUAjgwczVnvwzAMVcGLisYMfS', '2026-06-30 04:10:09', '2026-06-30 04:10:09'),
(22, 'rosminah', 'rosminah', 'guru', 6, '$2y$10$Vr9VUGoqjAnNAdc/olQrsuOrQUQrjuJZdggSX4qI7oxncOKgDUNW.', '2026-07-03 20:13:37', '2026-07-03 20:13:37');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_nilai_siswa`
-- (See below for the actual view)
--
CREATE TABLE `view_nilai_siswa` (
`media_belajar_id` bigint
,`siswa_id` bigint
,`nis` varchar(255)
,`nama_siswa` varchar(255)
,`jk` enum('L','P')
,`kelas_id` bigint
,`judul_media` varchar(255)
,`jumlah_dijawab` bigint
,`jumlah_benar` decimal(23,0)
,`jumlah_salah` decimal(23,0)
,`jumlah_soal` bigint
,`nilai` decimal(29,2)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absen`
--
ALTER TABLE `absen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_belajar`
--
ALTER TABLE `media_belajar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absen`
--
ALTER TABLE `absen`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `media_belajar`
--
ALTER TABLE `media_belajar`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

-- --------------------------------------------------------

--
-- Structure for view `view_nilai_siswa`
--
DROP TABLE IF EXISTS `view_nilai_siswa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_nilai_siswa`  AS SELECT `s`.`media_belajar_id` AS `media_belajar_id`, `js`.`siswa_id` AS `siswa_id`, `sw`.`nis` AS `nis`, `sw`.`nama` AS `nama_siswa`, `sw`.`jk` AS `jk`, `sw`.`kelas_id` AS `kelas_id`, `mb`.`judul` AS `judul_media`, count(`js`.`id`) AS `jumlah_dijawab`, sum((case when (lower(`js`.`jawaban`) = lower(`s`.`jawaban`)) then 1 else 0 end)) AS `jumlah_benar`, sum((case when (lower(`js`.`jawaban`) <> lower(`s`.`jawaban`)) then 1 else 0 end)) AS `jumlah_salah`, (select count(0) from `soal` `sx` where (`sx`.`media_belajar_id` = `s`.`media_belajar_id`)) AS `jumlah_soal`, round(((sum((case when (lower(`js`.`jawaban`) = lower(`s`.`jawaban`)) then 1 else 0 end)) / nullif((select count(0) from `soal` `sx` where (`sx`.`media_belajar_id` = `s`.`media_belajar_id`)),0)) * 100),2) AS `nilai` FROM (((`jawaban_siswa` `js` join `soal` `s` on((`s`.`id` = `js`.`soal_id`))) join `siswa` `sw` on((`sw`.`id` = `js`.`siswa_id`))) left join `media_belajar` `mb` on((`mb`.`id` = `s`.`media_belajar_id`))) GROUP BY `s`.`media_belajar_id`, `js`.`siswa_id`, `sw`.`nis`, `sw`.`nama`, `sw`.`jk`, `sw`.`kelas_id`, `mb`.`judul` ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
