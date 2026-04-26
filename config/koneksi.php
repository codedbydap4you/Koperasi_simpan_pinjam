<?php

$koneksi = mysqli_connect("localhost", "root", "", "koperasi_simpan_pinjam");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>