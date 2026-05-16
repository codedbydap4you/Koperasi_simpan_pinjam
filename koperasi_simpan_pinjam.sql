-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 16 Bulan Mei 2026 pada 06.08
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
  PRIMARY KEY (`id_anggota`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `nama`, `alamat`, `tgl_lhr`, `tmp_lhr`, `j_kel`, `status`, `no_tlp`, `ket`) VALUES
('A001', 'Ubaidilah', 'Jl.Potrobangsan 10', '2026-04-11', 'Magelang', 'L', 'aktif', '0987654321', '-'),
('A002', 'Reno', 'Jl. Kemerdekaan', '2026-05-16', 'Magelang', 'P', 'aktif', '0987654321', 'Anggota C'),
('A003', 'Daffa', 'Jl. Kemerdekaan', '2026-05-16', 'Magelang', 'L', 'aktif', '0987654321', 'PPP');

-- --------------------------------------------------------

--
-- Struktur dari tabel `angsuran`
--

DROP TABLE IF EXISTS `angsuran`;
CREATE TABLE IF NOT EXISTS `angsuran` (
  `id_angsuran` varchar(10) NOT NULL,
  `id_katagori` varchar(10) DEFAULT NULL,
  `id_anggota` varchar(10) DEFAULT NULL,
  `tgl_pembayaran` date DEFAULT NULL,
  `angsuran_ke` int DEFAULT NULL,
  `besar_angsuran` decimal(15,2) DEFAULT NULL,
  `ket` text,
  PRIMARY KEY (`id_angsuran`),
  KEY `id_anggota` (`id_anggota`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_angsuran`
--

DROP TABLE IF EXISTS `detail_angsuran`;
CREATE TABLE IF NOT EXISTS `detail_angsuran` (
  `id_angsuran` varchar(10) DEFAULT NULL,
  `tgl_jatuh_tempo` date DEFAULT NULL,
  `besar_angsuran` decimal(15,2) DEFAULT NULL,
  `ket` text,
  KEY `id_angsuran` (`id_angsuran`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
  PRIMARY KEY (`id_petugas`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `petugas_koperasi`
--

INSERT INTO `petugas_koperasi` (`id_petugas`, `nama`, `alamat`, `no_tlp`, `tmp_lhr`, `tgl_lhr`, `j_kel`, `status`, `ket`) VALUES
('P001', 'Admin Utama', 'Jl. Kemerdekaan', '081234567890', 'Jakarta', '2000-01-01', 'L', 'aktif', 'Petugas Pinjaman'),
('P002', 'Budi Santoso', 'Jl. Suriname', '082345678901', 'Bekasi', '2001-02-10', 'L', 'aktif', 'Petugas kasir'),
('P003', 'Siti Aisyah', 'Depok Utara', '083456789012', 'Depok Selatan', '2002-03-15', 'P', 'aktif', 'Petugas simpanan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pinjaman`
--

DROP TABLE IF EXISTS `pinjaman`;
CREATE TABLE IF NOT EXISTS `pinjaman` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_pinjaman` varchar(20) DEFAULT NULL,
  `id_anggota` int DEFAULT NULL,
  `id_jenis_pinjaman` int DEFAULT NULL,
  `id_petugas` int DEFAULT NULL,
  `acc_oleh` varchar(10) DEFAULT NULL,
  `jumlah` decimal(12,2) DEFAULT NULL,
  `tenor` int DEFAULT NULL,
  `bunga` decimal(5,2) DEFAULT NULL,
  `tanggal_pengajuan` date DEFAULT NULL,
  `status` enum('menunggu','disetujui','dicairkan','ditolak') DEFAULT 'menunggu',
  `tanggal_acc` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_pinjaman` (`kode_pinjaman`),
  KEY `id_anggota` (`id_anggota`),
  KEY `id_jenis_pinjaman` (`id_jenis_pinjaman`),
  KEY `id_petugas` (`id_petugas`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pinjaman`
--

INSERT INTO `pinjaman` (`id`, `kode_pinjaman`, `id_anggota`, `id_jenis_pinjaman`, `id_petugas`, `acc_oleh`, `jumlah`, `tenor`, `bunga`, `tanggal_pengajuan`, `status`, `tanggal_acc`) VALUES
(1, 'PJM-20260506-0001', 1, 1, 1, '1', 5000000.00, 10, 2.50, '2026-05-01', 'disetujui', '2026-05-16 12:09:37'),
(2, 'PJM-20260506-0002', 1, 1, 1, NULL, 10000000.00, 10, 0.00, '2026-05-06', 'menunggu', NULL),
(3, 'PJM-20260506-0003', 1, 2, 1, NULL, 10000000.00, 10, 1.50, '2026-05-06', 'disetujui', '2026-05-06 11:09:22'),
(4, 'PJM-20260510-0004', 3, 3, 1, NULL, 1000.00, 6, 2.00, '2026-05-10', 'menunggu', NULL),
(5, 'PJM-20260510-0005', 1, 1, 1, '1', 89000.00, 23, 2.50, '2026-05-10', 'ditolak', '2026-05-15 17:09:02'),
(6, 'PJM-20260510-0006', 2, 4, 1, NULL, 12345.00, 0, 3.00, '2026-05-10', 'menunggu', NULL),
(7, 'PJM-20260515-0007', 1, 1, 1, NULL, 10000.00, 1, 2.50, '2026-05-15', 'menunggu', NULL),
(8, 'PJM-20260515-0008', 1, 1, 1, NULL, 10000.00, 11, 2.50, '2026-05-15', 'menunggu', NULL),
(9, 'PJM-20260515-0009', 1, 1, 1, NULL, 10000.00, -2, 2.50, '2026-05-15', 'menunggu', NULL),
(10, 'PJM-20260515-0010', 2, 1, 1, NULL, 10.00, 0, 2.50, '2026-05-15', 'menunggu', NULL),
(11, 'PJM-20260515-0011', 1, 1, 0, '1', 1.00, 1, 2.50, '2026-05-15', 'disetujui', '2026-05-15 17:04:26'),
(12, 'PJM-20260515-0012', 3, 2, 0, '1', 1.00, 1, 1.50, '2026-05-15', 'ditolak', '2026-05-15 17:06:20');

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
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
(15, 'TAR-20260508-0002', '2026-05-08', 2, 1, 'penarikan', 0.00, '', '2026-05-08 14:05:57');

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
('USR002', 'petugas1', '827ccb0eea8a706c4c34a16891f84e7b', 'petugas', NULL, 'P001');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
