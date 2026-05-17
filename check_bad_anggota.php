<?php
include 'config/koneksi.php';
$r = mysqli_query($koneksi, "SELECT id, id_petugas, id_anggota FROM pinjaman WHERE id_anggota='3' OR id_anggota=3");
echo "BAD ANGGOTA 3:\n";
while($row = mysqli_fetch_assoc($r)) print_r($row);
?>
