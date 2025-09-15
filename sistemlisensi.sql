-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2025 at 11:33 AM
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
-- Database: `sistemlisensi`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(17, 'admin', '$2y$10$CZqJYxbDCoRYAfraLWwSiepIAKl7ULcgnXShRrgeRJezOQG0mFWay');

-- --------------------------------------------------------

--
-- Table structure for table `ebooks`
--

CREATE TABLE `ebooks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `harga_1_bulan` decimal(10,0) NOT NULL,
  `harga_12_bulan` decimal(10,0) NOT NULL,
  `harga_permanen` decimal(10,0) NOT NULL,
  `penerbit_id` bigint(20) UNSIGNED NOT NULL,
  `persentase_royalti` decimal(5,2) NOT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `link_ebook` varchar(255) DEFAULT NULL,
  `sinopsis` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `penulis_id` bigint(20) UNSIGNED DEFAULT NULL,
  `naskah_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ebooks`
--

INSERT INTO `ebooks` (`id`, `judul`, `tahun_terbit`, `harga_1_bulan`, `harga_12_bulan`, `harga_permanen`, `penerbit_id`, `persentase_royalti`, `cover`, `link_ebook`, `sinopsis`, `created_at`, `updated_at`, `penulis_id`, `naskah_id`) VALUES
(41, 'The Mirror', '2008', 40000, 50000, 60000, 32, 20.00, 'covers/4NjqPCoqckMEuAjhNrKHFR5PzmCv8H8WxgGjnBBu.jpg', 'ebooks/9mH2tLgkNHKEATEnW5MQsQjgnRClOKaLwJo8JdGi.pdf', 'Ebook The Mirror', '2024-11-11 05:12:07', '2024-11-11 05:12:07', 17, 52);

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
-- Table structure for table `lisensi`
--

CREATE TABLE `lisensi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `role_user` enum('pembaca','pelanggan') DEFAULT NULL,
  `ebook_id` bigint(20) UNSIGNED NOT NULL,
  `link_ebook` varchar(255) NOT NULL,
  `waktu_mulai` datetime NOT NULL,
  `waktu_berakhir` datetime DEFAULT NULL,
  `status` enum('valid','expired') NOT NULL,
  `durasi` int(11) NOT NULL COMMENT 'Durasi in months',
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lisensi`
--

INSERT INTO `lisensi` (`id`, `transaksi_id`, `user_id`, `role_user`, `ebook_id`, `link_ebook`, `waktu_mulai`, `waktu_berakhir`, `status`, `durasi`, `jumlah`, `created_at`, `updated_at`) VALUES
(89, 89, 4, 'pembaca', 41, 'ebooks/9mH2tLgkNHKEATEnW5MQsQjgnRClOKaLwJo8JdGi.pdf', '2024-11-11 12:12:57', '2025-11-11 12:12:57', 'valid', 12, 1, '2024-11-11 05:13:16', '2024-11-11 05:13:16'),
(90, 91, 17, 'pelanggan', 41, 'ebooks/9mH2tLgkNHKEATEnW5MQsQjgnRClOKaLwJo8JdGi.pdf', '2024-11-21 12:17:21', '2024-12-21 12:17:21', 'valid', 1, 1, '2024-11-21 05:17:21', '2024-11-21 05:17:21');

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
(11, '2014_10_12_000000_create_users_table', 1),
(12, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(13, '2019_08_19_000000_create_failed_jobs_table', 1),
(14, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(15, '2024_08_01_103407_create_penulis_table', 1),
(16, '2024_08_01_110738_add_timestamps_to_penulis_table', 2),
(17, '2024_08_01_111226_add_timestamps_to_penulis_table', 3),
(18, '2024_08_01_111439_remove_alamat_from_penulis_table', 4),
(19, '2024_08_06_080114_create_admins_table', 5),
(20, '2024_08_07_050356_create_penerbits_table', 6),
(21, '2024_08_07_151139_change_no_telepon_penerbit_to_integer', 7),
(23, '2024_08_09_070152_create_ebooks_table', 8),
(24, '2024_08_11_061558_create_naskahs_table', 9),
(25, '2024_08_11_062153_add_judul_to_naskahs_table', 10),
(26, '2024_08_11_062901_add_judul_column_to_naskahs_table', 11),
(27, '2024_08_11_152303_add_penerbit_id_to_naskahs_table', 12),
(28, '2024_08_11_152543_add_penerbitt_id_to_naskahs_table', 13),
(29, '2024_08_11_152639_add_penerbittt_id_to_naskahs_table', 14),
(30, '2024_08_11_153027_add_penerbit_id_to_naskahs_table', 14),
(31, '2024_08_13_102647_create_pelanggans_table', 15),
(32, '2024_08_13_134346_add_nama_pelanggan_to_pelanggans_table', 16),
(33, '2024_09_09_060226_add_penulis_id_to_ebooks_table', 17),
(34, '2024_09_09_071059_add_naskah_id_to_ebooks_table', 18),
(35, '2024_09_18_101046_create_transaksi_ebooks_table', 19),
(36, '2024_09_21_215525_create_licenses_table', 20),
(37, '2024_09_21_220151_create_lisensis_table', 21),
(38, '2024_09_22_165443_create_pembaca_table', 22),
(39, '2024_09_22_200259_modify_transaksiebook_table', 23);

-- --------------------------------------------------------

--
-- Table structure for table `naskahs`
--

CREATE TABLE `naskahs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penulis_id` bigint(20) UNSIGNED NOT NULL,
  `penerbit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `naskah` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `naskahs`
--

INSERT INTO `naskahs` (`id`, `penulis_id`, `penerbit_id`, `judul`, `naskah`, `created_at`, `updated_at`) VALUES
(52, 17, 32, 'The Mirror', 'naskahs/CZ6lwzIsvDXMBGsQB7w5t1H4HWzxN2NQoFshzDaS.pdf', '2024-11-11 05:11:17', '2024-11-11 05:11:17'),
(53, 17, 32, 'The Black Ship', 'naskahs/Ty5RB6KWfD83p7wBuyD59e1Z4cjv9QaG4MaxroCg.pdf', '2024-11-21 03:51:04', '2024-11-21 03:51:04');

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
-- Table structure for table `pelanggans`
--

CREATE TABLE `pelanggans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username_pelanggan` varchar(255) NOT NULL,
  `password_pelanggan` varchar(255) NOT NULL,
  `email_pelanggan` varchar(255) NOT NULL,
  `nama_pelanggan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggans`
--

INSERT INTO `pelanggans` (`id`, `username_pelanggan`, `password_pelanggan`, `email_pelanggan`, `nama_pelanggan`, `created_at`, `updated_at`) VALUES
(16, 'Ahmad', '$2y$10$HMGQyo5nOlEv2cb372v37eb44E5H0RuoQ7sZgdN5wFyheVfco1Szm', 'ahmad@gmail.com', 'Ahmad', '2024-11-03 03:59:52', '2024-11-03 03:59:52'),
(17, 'Ramadhan', '$2y$10$LVaOjbSyc2exjthIEtoU/Oe13/eoiJ.Y.liJLHgDwN1R3UPdPqP/m', 'rama@gmail.com', 'Ramadhan', '2024-11-03 04:00:31', '2024-11-10 09:45:29');

-- --------------------------------------------------------

--
-- Table structure for table `pembaca`
--

CREATE TABLE `pembaca` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username_pembaca` varchar(255) NOT NULL,
  `nama_pembaca` varchar(255) NOT NULL,
  `email_pembaca` varchar(255) NOT NULL,
  `password_pembaca` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembaca`
--

INSERT INTO `pembaca` (`id`, `username_pembaca`, `nama_pembaca`, `email_pembaca`, `password_pembaca`, `created_at`, `updated_at`) VALUES
(4, 'Lukas', 'Lukas', 'lukas@gmail.com', '$2y$10$xPP1kA1VN8I.GbxHOQdGIOyd00hr4Dnai7gmJqUqqW7HnEP8wiZHa', '2024-11-10 10:42:44', '2024-11-10 10:42:55'),
(5, 'Celes', 'Celes', 'celes@gmail.com', '$2y$10$DCD.8yibtPbjX16vVkL0XOMPK63dJ8nAIgO2n6lHMUdJogtmlvzEe', '2024-11-11 01:23:27', '2024-11-11 01:23:27');

-- --------------------------------------------------------

--
-- Table structure for table `penerbits`
--

CREATE TABLE `penerbits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `nama_penerbit` varchar(255) NOT NULL,
  `alamat_penerbit` varchar(255) NOT NULL,
  `no_telepon_penerbit` varchar(15) NOT NULL,
  `email_penerbit` varchar(255) NOT NULL,
  `password_penerbit` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penerbits`
--

INSERT INTO `penerbits` (`id`, `username`, `nama_penerbit`, `alamat_penerbit`, `no_telepon_penerbit`, `email_penerbit`, `password_penerbit`, `created_at`, `updated_at`) VALUES
(32, 'Nasya', 'Nasya Sekar', 'Kamandaka', '081335446789', 'nasya@gmail.com', '$2y$10$7ruGTgF02pbaOp4yaOzoheNkqqv3xJ22uFye1UxQTQijQ917TOJ4C', '2024-11-03 04:29:53', '2024-11-10 09:46:20'),
(33, 'Erlangga', 'Erlangga', 'Jogja', '08123456790', 'erlangga@gmail.com', '$2y$10$409/Jt5NxOl6nNhg1TT0j.qKm4D.DOmxQtkAfHU9BWiS.7gIBKN.G', '2024-11-11 01:21:15', '2024-11-11 01:21:15');

-- --------------------------------------------------------

--
-- Table structure for table `penulis`
--

CREATE TABLE `penulis` (
  `id_penulis` bigint(20) UNSIGNED NOT NULL,
  `usernamepenulis` varchar(255) NOT NULL,
  `namapenulis` varchar(255) NOT NULL,
  `alamatpenulis` varchar(255) NOT NULL,
  `noteleponpenulis` varchar(15) NOT NULL,
  `emailpenulis` varchar(255) NOT NULL,
  `passwordpenulis` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penulis`
--

INSERT INTO `penulis` (`id_penulis`, `usernamepenulis`, `namapenulis`, `alamatpenulis`, `noteleponpenulis`, `emailpenulis`, `passwordpenulis`) VALUES
(17, 'Kamil', 'Kamil', 'Kaliurang', '081390235569', 'Kamil@gmail.com', '$2y$10$ws276wLyrS3PSoDumdNreu3bwdtIMc1vOO62QL/Sp95XVsuLW/8Ya'),
(18, 'Mila', 'Mila', 'Jepara', '081334554998', 'mila@gmail.com', '$2y$10$dhTPUxdPbOEFtwFyFtoFlemLdikT.d3.H1ETr5VK1dxRMmxo5cbcS');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_ebooks`
--

CREATE TABLE `transaksi_ebooks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_user` enum('pembaca','pelanggan') NOT NULL,
  `ebook_id` bigint(20) UNSIGNED NOT NULL,
  `penerbit_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah_1_bulan` int(11) NOT NULL DEFAULT 0,
  `jumlah_12_bulan` int(11) NOT NULL DEFAULT 0,
  `jumlah_permanen` int(11) NOT NULL DEFAULT 0,
  `bukti_pembayaran` varchar(255) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi_ebooks`
--

INSERT INTO `transaksi_ebooks` (`id`, `user_id`, `role_user`, `ebook_id`, `penerbit_id`, `jumlah_1_bulan`, `jumlah_12_bulan`, `jumlah_permanen`, `bukti_pembayaran`, `total_harga`, `status`, `created_at`, `updated_at`) VALUES
(89, 17, 'pelanggan', 41, 32, 0, 1, 0, 'bukti_pembayaran/VMQWNOkopjZxCvgdp0ppkTZEFY7RwcEiltOsw56c.jpg', 50000, 'Berhasil', '2024-11-11 05:12:47', '2024-11-11 05:12:57'),
(90, 17, 'pelanggan', 41, 32, 0, 1, 0, 'bukti_pembayaran/uikKKlw7sP5pPvNJLSnbFf9y3reGWLkfMn9MMNQf.jpg', 50000, 'Ditolak', '2024-11-21 04:47:31', '2024-11-21 05:15:48'),
(91, 17, 'pelanggan', 41, 32, 1, 0, 0, 'bukti_pembayaran/uBcf58E75wZLJOB3BHR6Sb2eGKewArk0bU3j2YhK.jpg', 40000, 'Berhasil', '2024-11-21 05:17:15', '2024-11-21 05:17:21');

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
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_username_unique` (`username`);

--
-- Indexes for table `ebooks`
--
ALTER TABLE `ebooks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ebooks_penerbit_id_foreign` (`penerbit_id`),
  ADD KEY `ebooks_penulis_id_foreign` (`penulis_id`),
  ADD KEY `ebooks_naskah_id_foreign` (`naskah_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `lisensi`
--
ALTER TABLE `lisensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lisensi_transaksi_id_foreign` (`transaksi_id`),
  ADD KEY `lisensi_ebook_id_foreign` (`ebook_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `naskahs`
--
ALTER TABLE `naskahs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `naskahs_penulis_id_foreign` (`penulis_id`),
  ADD KEY `naskahs_penerbit_id_foreign` (`penerbit_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pelanggans`
--
ALTER TABLE `pelanggans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pelanggans_username_pelanggan_unique` (`username_pelanggan`),
  ADD UNIQUE KEY `pelanggans_email_pelanggan_unique` (`email_pelanggan`);

--
-- Indexes for table `pembaca`
--
ALTER TABLE `pembaca`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pembaca_username_pembaca_unique` (`username_pembaca`),
  ADD UNIQUE KEY `pembaca_email_pembaca_unique` (`email_pembaca`);

--
-- Indexes for table `penerbits`
--
ALTER TABLE `penerbits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_penerbit` (`email_penerbit`),
  ADD UNIQUE KEY `penerbits_nama_penerbit_unique` (`nama_penerbit`);

--
-- Indexes for table `penulis`
--
ALTER TABLE `penulis`
  ADD PRIMARY KEY (`id_penulis`),
  ADD UNIQUE KEY `penulis_usernamepenulis_unique` (`usernamepenulis`),
  ADD UNIQUE KEY `penulis_emailpenulis_unique` (`emailpenulis`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `transaksi_ebooks`
--
ALTER TABLE `transaksi_ebooks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_ebooks_ebook_id_foreign` (`ebook_id`),
  ADD KEY `transaksi_ebooks_penerbit_id_foreign` (`penerbit_id`);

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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `ebooks`
--
ALTER TABLE `ebooks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lisensi`
--
ALTER TABLE `lisensi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `naskahs`
--
ALTER TABLE `naskahs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `pelanggans`
--
ALTER TABLE `pelanggans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `pembaca`
--
ALTER TABLE `pembaca`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `penerbits`
--
ALTER TABLE `penerbits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `penulis`
--
ALTER TABLE `penulis`
  MODIFY `id_penulis` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaksi_ebooks`
--
ALTER TABLE `transaksi_ebooks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ebooks`
--
ALTER TABLE `ebooks`
  ADD CONSTRAINT `ebooks_naskah_id_foreign` FOREIGN KEY (`naskah_id`) REFERENCES `naskahs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ebooks_penerbit_id_foreign` FOREIGN KEY (`penerbit_id`) REFERENCES `penerbits` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ebooks_penulis_id_foreign` FOREIGN KEY (`penulis_id`) REFERENCES `penulis` (`id_penulis`) ON DELETE CASCADE;

--
-- Constraints for table `lisensi`
--
ALTER TABLE `lisensi`
  ADD CONSTRAINT `lisensi_ebook_id_foreign` FOREIGN KEY (`ebook_id`) REFERENCES `ebooks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lisensi_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_ebooks` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `naskahs`
--
ALTER TABLE `naskahs`
  ADD CONSTRAINT `naskahs_penerbit_id_foreign` FOREIGN KEY (`penerbit_id`) REFERENCES `penerbits` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `naskahs_penulis_id_foreign` FOREIGN KEY (`penulis_id`) REFERENCES `penulis` (`id_penulis`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi_ebooks`
--
ALTER TABLE `transaksi_ebooks`
  ADD CONSTRAINT `transaksi_ebooks_ebook_id_foreign` FOREIGN KEY (`ebook_id`) REFERENCES `ebooks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_ebooks_penerbit_id_foreign` FOREIGN KEY (`penerbit_id`) REFERENCES `penerbits` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
