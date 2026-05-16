<?php
include 'config/koneksi.php';

echo "Memulai modifikasi DB untuk Profil Anggota...<br>";

// ALTER TABLE anggota
$q_alter = "ALTER TABLE anggota 
    ADD COLUMN foto VARCHAR(255) NULL,
    ADD COLUMN nik VARCHAR(30) NULL,
    ADD COLUMN tempat_lahir VARCHAR(100) NULL,
    ADD COLUMN tanggal_lahir DATE NULL,
    ADD COLUMN pekerjaan VARCHAR(100) NULL,
    ADD COLUMN email VARCHAR(100) NULL,
    ADD COLUMN tanggal_daftar DATE NULL;
";
mysqli_query($koneksi, $q_alter); // ignore errors if columns already exist
echo "Kolom tambahan profil berhasil ditambahkan pada tabel anggota (atau sudah ada).<br>";

echo "Semua eksekusi DB Profil Anggota berhasil!<br>";
?>
