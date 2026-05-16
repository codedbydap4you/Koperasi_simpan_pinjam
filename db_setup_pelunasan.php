<?php
include 'config/koneksi.php';

echo "Memulai modifikasi DB untuk Modul Pelunasan...<br>";

// CREATE TABLE pelunasan
$q_create = "
CREATE TABLE IF NOT EXISTS pelunasan (
    id_pelunasan INT AUTO_INCREMENT PRIMARY KEY,
    id_pinjaman INT,
    tanggal_pelunasan DATETIME,
    total_dibayar DECIMAL(15,2),
    total_denda DECIMAL(15,2),
    sisa_pinjaman_sebelumnya DECIMAL(15,2),
    diproses_oleh VARCHAR(20),
    FOREIGN KEY (id_pinjaman) REFERENCES pinjaman(id) ON DELETE CASCADE
) ENGINE=InnoDB;
";

if(mysqli_query($koneksi, $q_create)){
    echo "Tabel pelunasan berhasil dibuat/diverifikasi.<br>";
} else {
    echo "Gagal buat tabel pelunasan: " . mysqli_error($koneksi) . "<br>";
}

echo "Semua eksekusi DB Pelunasan berhasil!<br>";
?>
