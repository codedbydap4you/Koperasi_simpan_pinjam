<?php
include 'config/koneksi.php';

echo "Memulai setup DB sisa...<br>";

// 3. Modifikasi ENUM status pinjaman
mysqli_query($koneksi, "ALTER TABLE pinjaman MODIFY COLUMN status ENUM('menunggu', 'diajukan', 'disetujui', 'ditolak', 'dicairkan', 'lunas') DEFAULT 'menunggu'") or die("Gagal ubah ENUM: ".mysqli_error($koneksi));
echo "ENUM status diubah.<br>";

// 4. Drop angsuran lama
mysqli_query($koneksi, "DROP TABLE IF EXISTS angsuran") or die("Gagal drop angsuran: ".mysqli_error($koneksi));
echo "Tabel angsuran lama dihapus.<br>";

// 5. Buat angsuran baru
$q_create_angsuran = "
CREATE TABLE angsuran (
    id_angsuran INT AUTO_INCREMENT PRIMARY KEY,
    id_pinjaman INT,
    angsuran_ke INT,
    jatuh_tempo DATE,
    pokok DECIMAL(15,2),
    bunga DECIMAL(15,2),
    total_angsuran DECIMAL(15,2),
    denda DECIMAL(15,2) DEFAULT 0,
    tanggal_bayar DATETIME NULL,
    status_bayar ENUM('belum_bayar','lunas','terlambat') DEFAULT 'belum_bayar',
    FOREIGN KEY (id_pinjaman) REFERENCES pinjaman(id) ON DELETE CASCADE
) ENGINE=InnoDB;
";
mysqli_query($koneksi, $q_create_angsuran) or die("Gagal buat tabel angsuran: ".mysqli_error($koneksi));
echo "Tabel angsuran baru berhasil dibuat.<br>";

echo "Semua eksekusi DB berhasil!<br>";
?>
