-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 22 Bulan Mei 2026 pada 14.37
-- Versi server: 9.1.0
-- Versi PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `koperasi_simpan_pinjam`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota`
--

DROP TABLE IF EXISTS `anggota`;
CREATE TABLE IF NOT EXISTS `anggota` (
  `id_anggota` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text,
  `tgl_lhr` date DEFAULT NULL,
  `tmp_lhr` varchar(50) DEFAULT NULL,
  `j_kel` enum('L','P') DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `no_tlp` varchar(15) DEFAULT NULL,
  `ket` text,
  `foto` varchar(255) DEFAULT NULL,
  `foto_ktp` varchar(255) DEFAULT NULL,
  `nik` varchar(30) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tanggal_daftar` date DEFAULT NULL,
  PRIMARY KEY (`id_anggota`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `nama`, `alamat`, `tgl_lhr`, `tmp_lhr`, `j_kel`, `status`, `no_tlp`, `ket`, `foto`, `foto_ktp`, `nik`, `tempat_lahir`, `tanggal_lahir`, `pekerjaan`, `email`, `tanggal_daftar`) VALUES
('A001', 'Ubaidilah Baru', 'Jl.Potrobangsan 10', '2026-04-11', 'Magelang', 'L', 'aktif', '0987654321', '-', '1779158373_profil_muachh.jpeg', '1779158373_ktp_logosmk-removebg-preview.png', '888888', 'Magelang', '2026-04-11', 'pelajar', 'briandekkk@fd.com', NULL),
('A002', 'Reno', 'Jl. Kemerdekaan', '2026-05-16', 'Magelang', 'P', 'aktif', '0987654321', 'Anggota C', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('A003', 'Daffa', 'Jl. Kemerdekaan', '2026-05-16', 'Magelang', 'L', 'aktif', '0987654321', 'PPP', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('A004', 'Thalita Hasna Humaira', 'Jl. Sudiro', '2013-11-08', 'Magelang', 'P', 'aktif', '089733', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `angsuran`
--

DROP TABLE IF EXISTS `angsuran`;
CREATE TABLE IF NOT EXISTS `angsuran` (
  `id_angsuran` int NOT NULL AUTO_INCREMENT,
  `id_pinjaman` int DEFAULT NULL,
  `angsuran_ke` int DEFAULT NULL,
  `jatuh_tempo` date DEFAULT NULL,
  `hari_telat` int DEFAULT '0',
  `pokok` decimal(15,2) DEFAULT NULL,
  `bunga` decimal(15,2) DEFAULT NULL,
  `total_angsuran` decimal(15,2) DEFAULT NULL,
  `denda` decimal(15,2) DEFAULT '0.00',
  `tanggal_bayar` datetime DEFAULT NULL,
  `status_bayar` enum('belum_bayar','lunas','terlambat') DEFAULT 'belum_bayar',
  `nominal_dibayar` decimal(15,2) DEFAULT '0.00',
  PRIMARY KEY (`id_angsuran`),
  KEY `id_pinjaman` (`id_pinjaman`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `angsuran`
--

INSERT INTO `angsuran` (`id_angsuran`, `id_pinjaman`, `angsuran_ke`, `jatuh_tempo`, `hari_telat`, `pokok`, `bunga`, `total_angsuran`, `denda`, `tanggal_bayar`, `status_bayar`, `nominal_dibayar`) VALUES
(2, 1, 1, '2026-06-16', 1, 500000.00, 125000.00, 625000.00, 0.00, '2026-05-16 07:28:37', 'lunas', 0.00),
(3, 1, 2, '2026-07-16', 0, 500000.00, 125000.00, 625000.00, 0.00, '2026-05-16 07:52:23', 'lunas', 625000.00),
(4, 1, 3, '2026-08-16', 0, 500000.00, 125000.00, 625000.00, 0.00, '2026-05-16 07:52:23', 'lunas', 625000.00),
(5, 1, 4, '2026-09-16', 0, 500000.00, 125000.00, 625000.00, 0.00, '2026-05-16 07:52:23', 'lunas', 625000.00),
(6, 1, 5, '2026-10-16', 0, 500000.00, 125000.00, 625000.00, 0.00, '2026-05-16 07:52:23', 'lunas', 625000.00),
(7, 1, 6, '2026-11-16', 0, 500000.00, 125000.00, 625000.00, 0.00, '2026-05-16 07:52:23', 'lunas', 625000.00),
(8, 1, 7, '2026-12-16', 0, 500000.00, 125000.00, 625000.00, 0.00, '2026-05-16 07:52:23', 'lunas', 625000.00),
(9, 1, 8, '2027-01-16', 0, 500000.00, 125000.00, 625000.00, 0.00, '2026-05-16 07:52:23', 'lunas', 625000.00),
(10, 1, 9, '2027-02-16', 0, 500000.00, 125000.00, 625000.00, 0.00, '2026-05-16 07:52:23', 'lunas', 625000.00),
(11, 1, 10, '2027-03-16', 0, 500000.00, 125000.00, 625000.00, 0.00, '2026-05-16 07:52:23', 'lunas', 625000.00),
(13, 16, 1, '2026-06-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:01:18', 'lunas', 375000.00),
(14, 16, 2, '2026-07-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:01:23', 'lunas', 375000.00),
(15, 16, 3, '2026-08-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(16, 16, 4, '2026-09-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(17, 16, 5, '2026-10-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(18, 16, 6, '2026-11-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(19, 16, 7, '2026-12-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(20, 16, 8, '2027-01-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(21, 16, 9, '2027-02-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(22, 16, 10, '2027-03-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(23, 16, 11, '2027-04-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(24, 16, 12, '2027-05-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(25, 16, 13, '2027-06-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(26, 16, 14, '2027-07-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(27, 16, 15, '2027-08-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(28, 16, 16, '2027-09-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(29, 16, 17, '2027-10-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(30, 16, 18, '2027-11-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(31, 16, 19, '2027-12-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(32, 16, 20, '2028-01-16', 0, 250000.00, 125000.00, 375000.00, 0.00, '2026-05-16 11:12:05', 'lunas', 375000.00),
(33, 17, 1, '2026-06-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 12:26:26', 'lunas', 7.25),
(34, 17, 2, '2026-07-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(35, 17, 3, '2026-08-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(36, 17, 4, '2026-09-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(37, 17, 5, '2026-10-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(38, 17, 6, '2026-11-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(39, 17, 7, '2026-12-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(40, 17, 8, '2027-01-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(41, 17, 9, '2027-02-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(42, 17, 10, '2027-03-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(43, 17, 11, '2027-04-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(44, 17, 12, '2027-05-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(45, 17, 13, '2027-06-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(46, 17, 14, '2027-07-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(47, 17, 15, '2027-08-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(48, 17, 16, '2027-09-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(49, 17, 17, '2027-10-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(50, 17, 18, '2027-11-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(51, 17, 19, '2027-12-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(52, 17, 20, '2028-01-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(53, 17, 21, '2028-02-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(54, 17, 22, '2028-03-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(55, 17, 23, '2028-04-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(56, 17, 24, '2028-05-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(57, 17, 25, '2028-06-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(58, 17, 26, '2028-07-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(59, 17, 27, '2028-08-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(60, 17, 28, '2028-09-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(61, 17, 29, '2028-10-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(62, 17, 30, '2028-11-16', 0, 5.00, 2.25, 7.25, 0.00, '2026-05-16 13:14:36', 'lunas', 7.25),
(63, 18, 1, '2026-05-11', 5, 1000.00, 25.00, 1025.00, 51.25, '2026-05-16 13:28:23', 'lunas', 1076.25),
(64, 22, 1, '2026-06-17', 0, 11.00, 0.28, 11.28, 0.00, NULL, 'belum_bayar', 0.00),
(65, 23, 1, '2026-06-17', 0, 909.09, 300.00, 1209.09, 0.00, '2026-05-17 14:15:30', 'lunas', 1209.09),
(66, 23, 2, '2026-07-17', 0, 909.09, 300.00, 1209.09, 0.00, '2026-05-17 14:15:34', 'lunas', 1209.09),
(67, 23, 3, '2026-08-17', 0, 909.09, 300.00, 1209.09, 0.00, NULL, 'belum_bayar', 0.00),
(68, 23, 4, '2026-09-17', 0, 909.09, 300.00, 1209.09, 0.00, NULL, 'belum_bayar', 0.00),
(69, 23, 5, '2026-10-17', 0, 909.09, 300.00, 1209.09, 0.00, NULL, 'belum_bayar', 0.00),
(70, 23, 6, '2026-11-17', 0, 909.09, 300.00, 1209.09, 0.00, '2026-05-22 02:47:19', 'lunas', 1209.09),
(71, 23, 7, '2026-12-17', 0, 909.09, 300.00, 1209.09, 0.00, NULL, 'belum_bayar', 0.00),
(72, 23, 8, '2027-01-17', 0, 909.09, 300.00, 1209.09, 0.00, NULL, 'belum_bayar', 0.00),
(73, 23, 9, '2027-02-17', 0, 909.09, 300.00, 1209.09, 0.00, NULL, 'belum_bayar', 0.00),
(74, 23, 10, '2027-03-17', 0, 909.09, 300.00, 1209.09, 0.00, NULL, 'belum_bayar', 0.00),
(75, 23, 11, '2027-04-17', 0, 909.09, 300.00, 1209.09, 0.00, NULL, 'belum_bayar', 0.00),
(76, 21, 1, '2026-06-21', 0, 200.00, 15.00, 215.00, 0.00, NULL, 'belum_bayar', 0.00),
(77, 21, 2, '2026-07-21', 0, 200.00, 15.00, 215.00, 0.00, NULL, 'belum_bayar', 0.00),
(78, 21, 3, '2026-08-21', 0, 200.00, 15.00, 215.00, 0.00, NULL, 'belum_bayar', 0.00),
(79, 21, 4, '2026-09-21', 0, 200.00, 15.00, 215.00, 0.00, NULL, 'belum_bayar', 0.00),
(80, 21, 5, '2026-10-21', 0, 200.00, 15.00, 215.00, 0.00, NULL, 'belum_bayar', 0.00),
(81, 20, 1, '2026-06-21', 0, 1.00, 0.02, 1.02, 0.00, NULL, 'belum_bayar', 0.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `denda_pembayaran`
--

DROP TABLE IF EXISTS `denda_pembayaran`;
CREATE TABLE IF NOT EXISTS `denda_pembayaran` (
  `id_denda` int NOT NULL AUTO_INCREMENT,
  `id_angsuran` int DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `total_denda` decimal(15,2) DEFAULT NULL,
  `dibayar_oleh` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_denda`),
  KEY `id_angsuran` (`id_angsuran`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `denda_pembayaran`
--

INSERT INTO `denda_pembayaran` (`id_denda`, `id_angsuran`, `tanggal_bayar`, `total_denda`, `dibayar_oleh`) VALUES
(2, 63, '2026-05-16 13:28:23', 51.25, 'admin1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_pinjaman`
--

DROP TABLE IF EXISTS `jenis_pinjaman`;
CREATE TABLE IF NOT EXISTS `jenis_pinjaman` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) DEFAULT NULL,
  `nama_jenis` varchar(100) NOT NULL,
  `max_pinjaman` decimal(15,2) NOT NULL,
  `tenor_max` int NOT NULL,
  `bunga` decimal(5,2) NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `jenis_pinjaman`
--

INSERT INTO `jenis_pinjaman` (`id`, `kode`, `nama_jenis`, `max_pinjaman`, `tenor_max`, `bunga`, `status`) VALUES
(1, 'UMUM', 'Pinjaman Umum', 10000000.00, 24, 2.50, 'aktif'),
(2, 'PENDIDIKAN', 'Pinjaman Pendidikan', 15000000.00, 36, 1.50, 'aktif'),
(3, 'USAHA', 'Pinjaman Modal Usaha', 25000000.00, 36, 2.00, 'aktif'),
(4, 'MENDESAK', 'Pinjaman Mendesak', 5000000.00, 12, 3.00, 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_simpanan`
--

DROP TABLE IF EXISTS `jenis_simpanan`;
CREATE TABLE IF NOT EXISTS `jenis_simpanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) NOT NULL,
  `nama_jenis` varchar(100) NOT NULL,
  `deskripsi` text,
  `minimum` decimal(12,2) NOT NULL,
  `maksimum` decimal(12,2) DEFAULT NULL,
  `bagi_hasil` decimal(5,2) DEFAULT '0.00',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `jenis_simpanan`
--

INSERT INTO `jenis_simpanan` (`id`, `kode`, `nama_jenis`, `deskripsi`, `minimum`, `maksimum`, `bagi_hasil`, `status`) VALUES
(1, 'HAJI', 'Simpanan Haji', 'Tabungan untuk biaya haji', 50000.00, NULL, 3.50, 'aktif'),
(2, 'UMROH', 'Simpanan Umroh', 'Tabungan untuk biaya umroh', 50000.00, NULL, 3.50, 'aktif'),
(3, 'DEPOSITO', 'Simpanan Deposito', 'Simpanan berjangka', 1000000.00, 100000000.00, 5.00, 'aktif'),
(4, 'PENDIDIKAN', 'Simpanan Pendidikan', 'Tabungan biaya sekolah', 25000.00, NULL, 2.50, 'aktif'),
(5, 'HARI_RAYA', 'Simpanan Hari Raya', 'Tabungan kebutuhan lebaran', 20000.00, NULL, 2.00, 'aktif'),
(6, 'POKOK', 'Simpanan Pokok', 'Setoran awal saat daftar anggota', 100000.00, NULL, 0.00, 'aktif'),
(7, 'WAJIB', 'Simpanan Wajib', 'Setoran rutin setiap bulan', 50000.00, NULL, 0.00, 'aktif'),
(8, 'SUKARELA', 'Simpanan Sukarela', 'Bebas setor dan tarik kapan saja', 10000.00, NULL, 1.50, 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelunasan`
--

DROP TABLE IF EXISTS `pelunasan`;
CREATE TABLE IF NOT EXISTS `pelunasan` (
  `id_pelunasan` int NOT NULL AUTO_INCREMENT,
  `id_pinjaman` int DEFAULT NULL,
  `tanggal_pelunasan` datetime DEFAULT NULL,
  `total_dibayar` decimal(15,2) DEFAULT NULL,
  `total_denda` decimal(15,2) DEFAULT NULL,
  `sisa_pinjaman_sebelumnya` decimal(15,2) DEFAULT NULL,
  `diproses_oleh` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_pelunasan`),
  KEY `id_pinjaman` (`id_pinjaman`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pelunasan`
--

INSERT INTO `pelunasan` (`id_pelunasan`, `id_pinjaman`, `tanggal_pelunasan`, `total_dibayar`, `total_denda`, `sisa_pinjaman_sebelumnya`, `diproses_oleh`) VALUES
(1, 1, '2026-05-16 07:52:23', 5625000.00, 0.00, 5625000.00, 'admin1'),
(2, 16, '2026-05-16 11:12:05', 6750000.00, 0.00, 6750000.00, 'admin1'),
(3, 17, '2026-05-16 13:14:36', 210.25, 0.00, 210.25, 'admin1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `petugas_koperasi`
--

DROP TABLE IF EXISTS `petugas_koperasi`;
CREATE TABLE IF NOT EXISTS `petugas_koperasi` (
  `id_petugas` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text,
  `no_tlp` varchar(15) DEFAULT NULL,
  `tmp_lhr` varchar(50) DEFAULT NULL,
  `tgl_lhr` date DEFAULT NULL,
  `j_kel` enum('L','P') DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL,
  `ket` text,
  `foto_ktp` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_petugas`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `petugas_koperasi`
--

INSERT INTO `petugas_koperasi` (`id_petugas`, `nama`, `alamat`, `no_tlp`, `tmp_lhr`, `tgl_lhr`, `j_kel`, `status`, `ket`, `foto_ktp`) VALUES
('P001', 'Muhammad Rasyid', 'Jl. Kemerdekaan', '081234567890', 'Jakarta', '2000-01-01', 'L', 'aktif', 'Petugas Pinjaman', '1779159647_petugasktp_logosmk-removebg-preview.png'),
('P002', 'Budi Santoso', 'Jl. Suriname', '082345678901', 'Bekasi', '2001-02-10', 'L', 'aktif', 'Petugas kasir', NULL),
('P003', 'Siti Aisyah', 'Depok Utara', '083456789012', 'Depok Selatan', '2002-03-15', 'P', 'aktif', 'Petugas simpanan', NULL),
('P004', 'Ubaidilah', 'q', '111', 'Jakarta', '2026-05-29', 'L', 'aktif', '', '1779173280_petugasktp_profile.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pinjaman`
--

DROP TABLE IF EXISTS `pinjaman`;
CREATE TABLE IF NOT EXISTS `pinjaman` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_pinjaman` varchar(20) DEFAULT NULL,
  `id_anggota` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `id_jenis_pinjaman` int DEFAULT NULL,
  `id_petugas` varchar(25) DEFAULT NULL,
  `acc_oleh` varchar(10) DEFAULT NULL,
  `jumlah` decimal(12,2) DEFAULT NULL,
  `tenor` int DEFAULT NULL,
  `bunga` decimal(5,2) DEFAULT NULL,
  `tanggal_pengajuan` date DEFAULT NULL,
  `status` enum('menunggu','diajukan','disetujui','ditolak','dicairkan','lunas') DEFAULT 'menunggu',
  `tanggal_acc` datetime DEFAULT NULL,
  `tanggal_pencairan` datetime DEFAULT NULL,
  `diajukan_oleh` varchar(100) DEFAULT NULL,
  `dicairkan_oleh` varchar(10) DEFAULT NULL,
  `total_bunga` decimal(15,2) DEFAULT '0.00',
  `total_pinjaman` decimal(15,2) DEFAULT '0.00',
  `cicilan_perbulan` decimal(15,2) DEFAULT '0.00',
  `sisa_pinjaman` decimal(15,2) DEFAULT '0.00',
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_pinjaman` (`kode_pinjaman`),
  KEY `id_anggota` (`id_anggota`),
  KEY `id_jenis_pinjaman` (`id_jenis_pinjaman`),
  KEY `id_petugas` (`id_petugas`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pinjaman`
--

INSERT INTO `pinjaman` (`id`, `kode_pinjaman`, `id_anggota`, `id_jenis_pinjaman`, `id_petugas`, `acc_oleh`, `jumlah`, `tenor`, `bunga`, `tanggal_pengajuan`, `status`, `tanggal_acc`, `tanggal_pencairan`, `diajukan_oleh`, `dicairkan_oleh`, `total_bunga`, `total_pinjaman`, `cicilan_perbulan`, `sisa_pinjaman`) VALUES
(1, 'PJM-20260506-0001', 'A001', 1, NULL, '1', 5000000.00, 10, 2.50, '2026-05-01', 'lunas', '2026-05-16 12:09:37', '2026-05-16 07:28:26', NULL, '001', 1250000.00, 6250000.00, 625000.00, 0.00),
(16, 'PJM-20260516-0001', 'A002', 1, 'P001', '1', 5000000.00, 20, 2.50, '2026-05-16', 'lunas', '2026-05-16 10:57:31', '2026-05-16 10:59:49', NULL, '001', 2500000.00, 7500000.00, 375000.00, 0.00),
(17, 'PJM-20260516-0002', 'A002', 2, 'P001', '1', 150.00, 30, 1.50, '2026-05-16', 'lunas', '2026-05-16 11:20:28', '2026-05-16 11:27:10', NULL, '001', 67.50, 217.50, 7.25, 0.00),
(18, 'PJM-20260516-0003', 'A001', 1, 'P001', '1', 1000.00, 1, 2.50, '2026-05-16', 'lunas', '2026-05-16 13:26:47', '2026-05-16 13:27:16', NULL, '001', 25.00, 1025.00, 1025.00, 0.00),
(19, 'PJM-20260517-0001', 'A002', 1, 'P001', '4', 1000.00, 13, 2.50, '2026-05-17', 'disetujui', '2026-05-17 13:09:12', NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00),
(20, 'PJM-20260517-0002', 'A003', 2, 'P001', '1', 1.00, 1, 1.50, '2026-05-17', 'dicairkan', '2026-05-17 12:49:14', '2026-05-21 15:32:16', NULL, '001', 0.02, 1.02, 1.02, 1.02),
(21, 'PJM001', 'A001', 2, NULL, '1', 1000.00, 5, 1.50, '2026-05-17', 'dicairkan', '2026-05-17 13:53:08', '2026-05-21 15:02:34', 'anggota sendiri', '001', 75.00, 1075.00, 215.00, 1075.00),
(22, 'PJM-20260517-0003', 'A001', 1, NULL, '1', 11.00, 1, 2.50, '2026-05-17', 'dicairkan', '2026-05-17 13:58:49', '2026-05-17 14:04:17', 'anggota sendiri', '001', 0.28, 11.28, 11.28, 11.28),
(23, 'PJM-20260517-0004', 'A001', 4, 'P001', '1', 10000.00, 11, 3.00, '2026-05-17', 'dicairkan', '2026-05-17 14:11:30', '2026-05-17 14:12:30', NULL, '001', 3300.00, 13300.00, 1209.09, 9672.73),
(24, 'PJM-20260517-0005', 'A001', 3, NULL, '1', 111.00, 1, 2.00, '2026-05-17', 'disetujui', '2026-05-21 15:50:07', NULL, 'anggota sendiri', NULL, 0.00, 0.00, 0.00, 0.00),
(25, 'PJM-20260519-0001', 'A001', 1, 'P004', NULL, 1.00, 3, 2.50, '2026-05-19', 'menunggu', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `simpanan`
--

DROP TABLE IF EXISTS `simpanan`;
CREATE TABLE IF NOT EXISTS `simpanan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_transaksi` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `anggota_id` int DEFAULT NULL,
  `id_jenis_simpanan` int NOT NULL,
  `tipe` enum('setoran','penarikan') NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `keterangan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_anggota` (`anggota_id`),
  KEY `id_jenis_simpanan` (`id_jenis_simpanan`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `simpanan`
--

INSERT INTO `simpanan` (`id`, `kode_transaksi`, `tanggal`, `anggota_id`, `id_jenis_simpanan`, `tipe`, `jumlah`, `keterangan`, `created_at`) VALUES
(8, 'SET-20260505-0004', '2026-05-05', 2, 1, 'setoran', 2222.00, '', '2026-05-05 04:14:47'),
(6, 'SET-20260505-0002', '2026-05-05', 1, 1, 'setoran', 9999999999.99, '9', '2026-05-05 04:06:02'),
(7, 'SET-20260505-0003', '2026-05-05', 1, 1, 'setoran', 11111.00, '1', '2026-05-05 04:07:31'),
(9, 'SET-20260505-0005', '2026-05-05', 2, 6, 'setoran', 8700.00, '', '2026-05-05 04:27:16'),
(10, 'SET-20260505-0006', '2026-05-05', 1, 3, 'setoran', 999.00, '', '2026-05-05 04:27:32'),
(11, 'TAR-20260505-0001', '2026-05-05', 1, 5, 'penarikan', 100000.00, '', '2026-05-05 04:29:51'),
(12, 'SET-20260506-0001', '2026-05-06', 2, 8, 'setoran', 7890.00, 'ok', '2026-05-06 03:15:27'),
(13, 'SET-20260508-0001', '2026-05-08', 2, 1, 'setoran', 50000.00, '', '2026-05-08 14:05:03'),
(14, 'TAR-20260508-0001', '2026-05-08', 2, 1, 'penarikan', 50000.00, '', '2026-05-08 14:05:35'),
(15, 'TAR-20260508-0002', '2026-05-08', 2, 1, 'penarikan', 0.00, '', '2026-05-08 14:05:57'),
(16, 'SET-20260516-0001', '2026-05-16', 4, 1, 'setoran', 50000.00, '', '2026-05-16 08:29:47'),
(17, 'TAR-20260516-0001', '2026-05-16', 4, 1, 'penarikan', 12000.00, '', '2026-05-16 09:11:58'),
(18, 'SET-20260519-0001', '2026-05-19', 1, 3, 'setoran', 1000000.00, 'aaa', '2026-05-19 06:48:44'),
(19, 'TAR-20260519-0001', '2026-05-19', 2, 1, 'penarikan', 1.00, '', '2026-05-19 06:58:59'),
(20, 'SET-20260519-0002', '2026-05-19', 3, 1, 'setoran', 5555555.00, '', '2026-05-19 11:36:41'),
(21, 'TAR-20260519-0002', '2026-05-19', 2, 1, 'penarikan', 111.00, '', '2026-05-19 11:36:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` varchar(10) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','petugas','anggota') DEFAULT NULL,
  `id_anggota` varchar(10) DEFAULT NULL,
  `id_petugas` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  KEY `id_anggota` (`id_anggota`),
  KEY `id_petugas` (`id_petugas`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `id_anggota`, `id_petugas`) VALUES
('USR001', 'admin1', '827ccb0eea8a706c4c34a16891f84e7b', 'admin', NULL, NULL),
('USR002', 'petugas1', '$2y$10$uoKuyY5Qv7m18sfnTJDtB..WPIHp6rwp3RFpNkkBu.lenkG0ASYaa', 'petugas', NULL, 'P001'),
('USR003', 'anggota1', '$2y$10$gD1l4zP0xqJ6p7vIzoCXzOF9mNbJNHODzFAXIxSdYf14IHdHS4N7G', 'anggota', 'A001', NULL),
('USR004', 'admin2', '827ccb0eea8a706c4c34a16891f84e7b', 'admin', NULL, NULL),
('USR007', 'anggota2', '$2y$10$WS4sL8fCnRKtdNWmItEUq.rJ1e/rbHTz5hOSS.bhKVphbAKHLSEo6', 'anggota', 'A005', NULL),
('USR006', 'petugas9', '$2y$10$zk0C/EbQxobg6QOFYsTfEOsJYIpUSB5ntybRWXEY2kFy66yaDI2E6', 'petugas', NULL, 'P004'),
('USR008', 'anggota3', '$2y$10$6yCOBhCA5Ihkml.6dirgrOu883Up.C8kMGGKLtQXZ9UWELXGWeEcy', 'anggota', 'A005', NULL);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `angsuran`
--
ALTER TABLE `angsuran`
  ADD CONSTRAINT `angsuran_ibfk_1` FOREIGN KEY (`id_pinjaman`) REFERENCES `pinjaman` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `denda_pembayaran`
--
ALTER TABLE `denda_pembayaran`
  ADD CONSTRAINT `denda_pembayaran_ibfk_1` FOREIGN KEY (`id_angsuran`) REFERENCES `angsuran` (`id_angsuran`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pelunasan`
--
ALTER TABLE `pelunasan`
  ADD CONSTRAINT `pelunasan_ibfk_1` FOREIGN KEY (`id_pinjaman`) REFERENCES `pinjaman` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
