<?php
include 'config/koneksi.php';
$r = mysqli_query($koneksi, "SELECT id, id_petugas, id_anggota FROM pinjaman WHERE id_petugas='3' OR id_petugas=3");
echo "BAD DATA 3:\n";
while($row = mysqli_fetch_assoc($r)) print_r($row);
?>
