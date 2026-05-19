<?php
include '../../../config/koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM jenis_pinjaman WHERE id='$id'");

header("Location: index.php");
