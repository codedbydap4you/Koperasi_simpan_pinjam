<?php
include '../../config/koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM petugas_koperasi WHERE id_petugas='$id'");

header("Location: tampil_petugas.php");