<?php
include 'config/koneksi.php';

echo "Memulai modifikasi DB untuk Modul Denda...<br>";

// 1. ALTER TABLE angsuran
$q_alter = "ALTER TABLE angsuran 
    ADD COLUMN hari_telat INT DEFAULT 0 AFTER jatuh_tempo,
    ADD COLUMN nominal_dibayar DECIMAL(15,2) DEFAULT 0 AFTER status_bayar;
";
mysqli_query($koneksi, $q_alter); // ignore errors if columns already exist
echo "Kolom hari_telat & nominal_dibayar ditambahkan (atau sudah ada).<br>";

// 2. CREATE TABLE denda_pembayaran
$q_create = "
CREATE TABLE IF NOT EXISTS denda_pembayaran (
    id_denda INT AUTO_INCREMENT PRIMARY KEY,
    id_angsuran INT,
    tanggal_bayar DATETIME,
    total_denda DECIMAL(15,2),
    dibayar_oleh VARCHAR(20),
    FOREIGN KEY (id_angsuran) REFERENCES angsuran(id_angsuran) ON DELETE CASCADE
) ENGINE=InnoDB;
";
mysqli_query($koneksi, $q_create) or die("Gagal buat tabel denda_pembayaran: ".mysqli_error($koneksi));
echo "Tabel denda_pembayaran berhasil dibuat/diverifikasi.<br>";

echo "Semua eksekusi DB Denda berhasil!<br>";
?>
