<?php
include 'config/koneksi.php';

$r1 = mysqli_query($koneksi, 'SELECT * FROM users');
echo "USERS:\n";
while($row = mysqli_fetch_assoc($r1)) print_r($row);

$r2 = mysqli_query($koneksi, 'SELECT * FROM petugas_koperasi');
echo "\nPETUGAS:\n";
while($row = mysqli_fetch_assoc($r2)) print_r($row);

$r3 = mysqli_query($koneksi, 'SELECT id, id_petugas, id_anggota, diajukan_oleh FROM pinjaman');
echo "\nPINJAMAN:\n";
while($row = mysqli_fetch_assoc($r3)) print_r($row);
?>
