-- Database: db_uap_simevent
-- Studi Kasus B: Sistem Manajemen Event & Pendaftaran Peserta (SIM-EVENT)
-- Disusun untuk UAP Pemrograman Berbasis Web - M. Rasya Keizer F (2557071044)

CREATE DATABASE IF NOT EXISTS `db_uap_simevent` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_uap_simevent`;

-- --------------------------------------------------------
-- Struktur Tabel `users`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun panitia default: username = rasya, password = password123
INSERT INTO `users` (`nama`, `email`, `password`) VALUES
('rasya', 'rasya.keizer@students.unila.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE `email` = VALUES(`email`);

-- --------------------------------------------------------
-- Struktur Tabel `peserta_event`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `peserta_event` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kode_tiket` VARCHAR(20) NOT NULL,
  `nama_peserta` VARCHAR(100) NOT NULL,
  `instansi` VARCHAR(100) NOT NULL,
  `jumlah_tiket` INT NOT NULL,
  `jenis_peserta` VARCHAR(30) NOT NULL,
  `fasilitas` VARCHAR(150) NOT NULL,
  `tanggal_daftar` DATE NOT NULL,
  `jam_sesi` TIME NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh awal peserta event
INSERT INTO `peserta_event` (`kode_tiket`, `nama_peserta`, `instansi`, `jumlah_tiket`, `jenis_peserta`, `fasilitas`, `tanggal_daftar`, `jam_sesi`) VALUES
('EVT-VIP-01', 'Aulia Rahman', 'Universitas Lampung', 1, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop, Makan Siang', '2026-12-10', '08:30:00'),
('EVT-REG-02', 'Dina Permatasari', 'Institut Teknologi Sumatera', 2, 'Mahasiswa', 'Sertifikat Cetak, Makan Siang', '2026-12-11', '09:00:00'),
('EVT-STD-03', 'Budi Santoso', 'Politeknik Negeri Lampung', 1, 'Umum', 'Sertifikat Cetak, Modul Workshop', '2026-12-12', '13:00:00'),
('EVT-WKS-04', 'Nadia Putri Lestari', 'Universitas Lampung', 1, 'Mahasiswa', 'Modul Workshop, Makan Siang', '2026-12-13', '13:30:00'),
('EVT-VIP-05', 'Rizky Pratama', 'Umum / Profesional IT', 3, 'Umum', 'Sertifikat Cetak, Modul Workshop, Makan Siang', '2026-12-14', '08:30:00');
