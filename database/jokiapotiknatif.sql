-- Database: jokiapotiknatif
-- Created for Apotik Joki Native PHP Application

CREATE DATABASE IF NOT EXISTS `jokiapotiknatif` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `jokiapotiknatif`;

-- Table: users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','admin','staff') NOT NULL DEFAULT 'staff',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `keterangan` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: obat_alkes
CREATE TABLE IF NOT EXISTS `obat_alkes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `kadaluarsa` date DEFAULT NULL,
  `supplier` varchar(255) DEFAULT NULL,
  `satuan` varchar(255) DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: laporan_stok
CREATE TABLE IF NOT EXISTS `laporan_stok` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_obat` bigint(20) UNSIGNED NOT NULL,
  `id_staff` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `laporan_stok_id_obat_foreign` (`id_obat`),
  KEY `laporan_stok_id_staff_foreign` (`id_staff`),
  CONSTRAINT `laporan_stok_id_obat_foreign` FOREIGN KEY (`id_obat`) REFERENCES `obat_alkes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `laporan_stok_id_staff_foreign` FOREIGN KEY (`id_staff`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: riwayat_aktivitas
CREATE TABLE IF NOT EXISTS `riwayat_aktivitas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_staff` bigint(20) UNSIGNED NOT NULL,
  `id_obat` bigint(20) UNSIGNED NOT NULL,
  `jenis_aksi` enum('tambah','update','hapus') NOT NULL,
  `tanggal` timestamp NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_aktivitas_id_staff_foreign` (`id_staff`),
  KEY `riwayat_aktivitas_id_obat_foreign` (`id_obat`),
  CONSTRAINT `riwayat_aktivitas_id_staff_foreign` FOREIGN KEY (`id_staff`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `riwayat_aktivitas_id_obat_foreign` FOREIGN KEY (`id_obat`) REFERENCES `obat_alkes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default owner user (password: admin123)
-- Email: owner@apotik.com
-- Password: admin123
-- Note: Password hash untuk "admin123" menggunakan PHP password_hash()
INSERT INTO `users` (`name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
('Owner Apotik', 'owner@apotik.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'owner', 1, NOW(), NOW());

-- Untuk membuat password baru, jalankan di PHP:
-- echo password_hash('admin123', PASSWORD_DEFAULT);

