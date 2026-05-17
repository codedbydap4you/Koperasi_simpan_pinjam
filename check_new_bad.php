<?php
include 'config/koneksi.php';
$r = mysqli_query($koneksi, "SELECT id, id_petugas, id_anggota FROM pinjaman WHERE id_anggota REGEXP '^[0-9]+$'");
echo "NEW BAD ANGGOTA:\n";
while($row = mysqli_fetch_assoc($r)) print_r($row);

$r2 = mysqli_query($koneksi, "SELECT id, id_petugas, id_anggota FROM pinjaman WHERE id_petugas REGEXP '^[0-9]+$'");
echo "NEW BAD PETUGAS:\n";
while($row = mysqli_fetch_assoc($r2)) print_r($row);
?>
