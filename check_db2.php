<?php
include 'config/koneksi.php';
$r = mysqli_query($koneksi, 'SELECT id, id_petugas, id_anggota, diajukan_oleh FROM pinjaman ORDER BY id DESC LIMIT 5');
while($row = mysqli_fetch_assoc($r)) print_r($row);
?>
