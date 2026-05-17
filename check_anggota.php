<?php
include 'config/koneksi.php';
$r = mysqli_query($koneksi, 'SELECT id_anggota, nama FROM anggota');
echo "ANGGOTA:\n";
while($row = mysqli_fetch_assoc($r)) print_r($row);
?>
