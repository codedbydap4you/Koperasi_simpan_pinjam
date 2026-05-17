<?php
include 'config/koneksi.php';
$r = mysqli_query($koneksi, "SELECT id, id_petugas, id_anggota FROM pinjaman WHERE id_petugas NOT LIKE 'P%' OR id_anggota NOT LIKE 'A%'");
echo "BAD DATA:\n";
while($row = mysqli_fetch_assoc($r)) print_r($row);
?>
