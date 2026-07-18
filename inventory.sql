-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2026 at 02:44 AM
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
-- Database: `inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `data_alat`
--

CREATE TABLE `data_alat` (
  `id` int(11) NOT NULL,
  `nama_alat` varchar(255) NOT NULL,
  `merk` varchar(255) NOT NULL,
  `tipe` varchar(255) DEFAULT NULL,
  `SN` varchar(255) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `lokasi_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `tahun_pembelian` year(4) DEFAULT NULL,
  `harga` decimal(15,2) DEFAULT NULL,
  `kondisi` enum('Baik','Rusak Ringan','Rusak Berat','Tidak Berfungsi') DEFAULT 'Baik',
  `status` enum('Tersedia','Dipinjam','Maintenance','Hilang') DEFAULT 'Tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data_alat`
--

INSERT INTO `data_alat` (`id`, `nama_alat`, `merk`, `tipe`, `SN`, `kategori_id`, `lokasi_id`, `supplier_id`, `tahun_pembelian`, `harga`, `kondisi`, `status`) VALUES
(1, 'RF Cutter', 'Dr.Oppel', 'ST-501', 'DOPL-24I-033', 1, 1, 3, '2024', 45000000.00, 'Baik', 'Tersedia'),
(2, 'RF Cutter', 'Dr.Oppel', 'ST-501', 'DOPL-25C-006', 1, 1, 3, '2025', 45000000.00, 'Baik', 'Tersedia'),
(3, 'ECG Machine', 'Philips', 'PageWriter TC70', 'PH-2024-ECG-001', 4, 4, 1, '2024', 35000000.00, 'Baik', 'Dipinjam'),
(4, 'Ultrasound', 'GE Healthcare', 'LOGIQ E10', 'GE-US-2023-055', 2, 2, 4, '2023', 250000000.00, 'Baik', 'Tersedia'),
(5, 'Patient Monitor', 'Mindray', 'BeneView T8', 'MR-PM-2025-012', 4, 2, 2, '2025', 28000000.00, 'Baik', 'Tersedia'),
(6, 'endoscopy', 'dr.camscope', 'DCS Pro LED', 'ph-224', 2, 4, 3, '2025', 125000000.00, 'Baik', 'Tersedia');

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
-- Table structure for table `inventory_items`
--

CREATE TABLE `inventory_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `price` bigint(20) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'Ready',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory_items`
--

INSERT INTO `inventory_items` (`id`, `name`, `sku`, `quantity`, `price`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Laptop ASUS', 'LT-001', 10, 12000000, 'Ready', '2026-07-17 17:36:03', '2026-07-17 17:36:03'),
(2, 'Monitor Dell', 'MN-002', 6, 3500000, 'Ready', '2026-07-17 17:36:03', '2026-07-17 17:36:03'),
(3, 'Keyboard Logitech', 'KB-003', 15, 450000, 'Low Stock', '2026-07-17 17:36:03', '2026-07-17 17:36:03');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
-- Table structure for table `kategori_alat`
--

CREATE TABLE `kategori_alat` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_alat`
--

INSERT INTO `kategori_alat` (`id`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Bedah', 'Peralatan untuk operasi dan tindakan bedah'),
(2, 'Diagnostik', 'Peralatan untuk diagnosis penyakit'),
(3, 'Terapi', 'Peralatan untuk terapi dan pengobatan'),
(4, 'Monitoring', 'Peralatan untuk monitoring pasien'),
(5, 'Lab', 'Peralatan laboratorium medis');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi_penyimpanan`
--

CREATE TABLE `lokasi_penyimpanan` (
  `id` int(11) NOT NULL,
  `nama_ruangan` varchar(100) NOT NULL,
  `gedung` varchar(50) DEFAULT NULL,
  `lantai` varchar(20) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lokasi_penyimpanan`
--

INSERT INTO `lokasi_penyimpanan` (`id`, `nama_ruangan`, `gedung`, `lantai`, `keterangan`) VALUES
(1, 'Ruang Operasi 1', 'Gedung A', '3', 'Ruang operasi utama'),
(2, 'Ruang Rawat Inap', 'Gedung B', '2', 'Ruang perawatan pasien'),
(3, 'Laboratorium', 'Gedung C', '1', 'Lab untuk pemeriksaan'),
(4, 'IGD', 'Gedung A', '1', 'Instalasi Gawat Darurat'),
(5, 'Poli Umum', 'Gedung B', '1', 'Poliklinik umum');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance`
--

CREATE TABLE `maintenance` (
  `id` int(11) NOT NULL,
  `alat_id` int(11) NOT NULL,
  `tgl_maintenance` date NOT NULL,
  `jenis_maintenance` enum('Preventif','Korektif','Kalibrasi','Inspeksi') NOT NULL,
  `teknisi` varchar(100) DEFAULT NULL,
  `biaya` decimal(15,2) DEFAULT NULL,
  `hasil` text DEFAULT NULL,
  `tgl_selesai` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `maintenance`
--

INSERT INTO `maintenance` (`id`, `alat_id`, `tgl_maintenance`, `jenis_maintenance`, `teknisi`, `biaya`, `hasil`, `tgl_selesai`) VALUES
(1, 1, '2026-03-15', 'Preventif', 'Teknisi Dr.Oppel', 2500000.00, 'Kondisi baik, sudah dikalibrasi', '2026-03-15'),
(2, 2, '2026-04-01', 'Kalibrasi', 'Teknisi Dr.Oppel', 2000000.00, 'Kalibrasi selesai, alat siap pakai', '2026-04-01'),
(3, 3, '2026-02-20', 'Preventif', 'Teknisi Philips', 1500000.00, 'Pembersihan dan pengecekan rutin', '2026-02-20'),
(4, 4, '2026-01-10', 'Korektif', 'Teknisi GE', 8500000.00, 'Ganti probe rusak, kondisi normal kembali', '2026-01-12'),
(5, 5, '2026-03-28', 'Inspeksi', 'Teknisi Mindray', 500000.00, 'Inspeksi berkala, tidak ada masalah', '2026-03-28');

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
(4, '2026_07_18_000001_create_inventory_items_table', 2);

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
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `alat_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali_rencana` date NOT NULL,
  `tgl_kembali_aktual` date DEFAULT NULL,
  `status` enum('Dipinjam','Dikembalikan','Terlambat') DEFAULT 'Dipinjam',
  `keperluan` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `alat_id`, `user_id`, `tgl_pinjam`, `tgl_kembali_rencana`, `tgl_kembali_aktual`, `status`, `keperluan`, `keterangan`) VALUES
(1, 3, 2, '2026-04-15', '2026-04-17', NULL, 'Dipinjam', 'Operasi jantung', 'Untuk operasi di ruang OK 1'),
(2, 1, 3, '2026-04-10', '2026-04-12', '2026-04-12', 'Dikembalikan', 'Tindakan bedah minor', 'Sudah dikembalikan dalam kondisi baik'),
(3, 4, 2, '2026-04-01', '2026-04-05', '2026-04-08', 'Dikembalikan', 'USG pasien rawat inap', 'Terlambat 3 hari'),
(4, 5, 3, '2026-04-16', '2026-04-18', NULL, 'Dipinjam', 'Monitoring ICU', 'Pasien kritis'),
(5, 2, 2, '2026-03-20', '2026-03-25', '2026-03-24', 'Dikembalikan', 'Operasi minor', 'Dikembalikan lebih awal');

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

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id` int(11) NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `kontak_person` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id`, `nama_supplier`, `alamat`, `no_telp`, `email`, `kontak_person`) VALUES
(1, 'PT Medical Indo', 'Jl. Sudirman No. 123, Jakarta', '021-12345678', 'info@medicalindo.com', 'Budi Santoso'),
(2, 'CV HealthTech', 'Jl. Gatot Subroto No. 45, Surabaya', '031-87654321', 'sales@healthtech.co.id', 'Siti Aminah'),
(3, 'Dr. Oppel Indonesia', 'Jl. HR Rasuna Said, Jakarta', '021-55556666', 'support@droppel.id', 'Ahmad Fauzi'),
(4, 'Global MedEquip', 'Jl. Thamrin No. 88, Jakarta', '021-99998888', 'contact@globalmed.com', 'Linda Wijaya'),
(5, 'Asia Medical Supply', 'Jl. Diponegoro No. 77, Bandung', '022-44445555', 'info@asiamedical.co.id', 'Rudi Hermawan');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Staff','Dokter','Perawat') NOT NULL,
  `departemen` varchar(100) DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `email`, `password`, `role`, `departemen`, `no_telp`) VALUES
(1, 'Admin System', 'admin@hospital.com', '$2y$10$hashpassword1', 'Admin', 'IT', '081234567890'),
(2, 'Dr. Sarah Johnson', 'sarah.j@hospital.com', '$2y$10$hashpassword2', 'Dokter', 'Bedah', '081234567891'),
(3, 'Ns. Rina Kusuma', 'rina.k@hospital.com', '$2y$10$hashpassword3', 'Perawat', 'IGD', '081234567892'),
(4, 'Staff Inventory', 'inventory@hospital.com', '$2y$10$hashpassword4', 'Staff', 'Logistik', '081234567893'),
(5, 'Dr. Michael Tan', 'michael.t@hospital.com', '$2y$10$hashpassword5', 'Dokter', 'Poli Umum', '081234567894');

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
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2026-07-17 17:36:03', '$2y$12$bayxyUpj42jMDBqIVlM4gewqWVi02g4CSal4qJDi07YiRCHjusgTy', '3ktI6NK6AT', '2026-07-17 17:36:03', '2026-07-17 17:36:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `data_alat`
--
ALTER TABLE `data_alat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `SN` (`SN`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `lokasi_id` (`lokasi_id`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `idx_nama_alat` (`nama_alat`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `inventory_items`
--
ALTER TABLE `inventory_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `inventory_items_sku_unique` (`sku`);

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
-- Indexes for table `kategori_alat`
--
ALTER TABLE `kategori_alat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokasi_penyimpanan`
--
ALTER TABLE `lokasi_penyimpanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `maintenance`
--
ALTER TABLE `maintenance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alat_id` (`alat_id`),
  ADD KEY `idx_tanggal` (`tgl_maintenance`);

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
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alat_id` (`alat_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_tanggal` (`tgl_pinjam`,`tgl_kembali_rencana`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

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
-- AUTO_INCREMENT for table `data_alat`
--
ALTER TABLE `data_alat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_items`
--
ALTER TABLE `inventory_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori_alat`
--
ALTER TABLE `kategori_alat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `lokasi_penyimpanan`
--
ALTER TABLE `lokasi_penyimpanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `maintenance`
--
ALTER TABLE `maintenance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `data_alat`
--
ALTER TABLE `data_alat`
  ADD CONSTRAINT `data_alat_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_alat` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `data_alat_ibfk_2` FOREIGN KEY (`lokasi_id`) REFERENCES `lokasi_penyimpanan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `data_alat_ibfk_3` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `maintenance`
--
ALTER TABLE `maintenance`
  ADD CONSTRAINT `maintenance_ibfk_1` FOREIGN KEY (`alat_id`) REFERENCES `data_alat` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`alat_id`) REFERENCES `data_alat` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
