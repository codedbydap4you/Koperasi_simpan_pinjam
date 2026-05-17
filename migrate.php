<?php
include 'config/koneksi.php';

// Fix pinjaman id_petugas
mysqli_query($koneksi, "
    UPDATE pinjaman p 
    JOIN users u ON u.id_user = CONCAT('USR', LPAD(p.id_petugas, 3, '0'))
    SET p.id_petugas = u.id_petugas
    WHERE p.id_petugas REGEXP '^[0-9]+$'
");

// Fix pinjaman id_anggota
mysqli_query($koneksi, "
    UPDATE pinjaman p 
    SET p.id_anggota = CONCAT('A', LPAD(p.id_anggota, 3, '0'))
    WHERE p.id_anggota REGEXP '^[0-9]+$'
");

echo "Migration done";
?>
