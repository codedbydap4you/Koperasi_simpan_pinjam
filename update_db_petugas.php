<?php
include 'config/koneksi.php';

$query = "ALTER TABLE petugas_koperasi ADD COLUMN foto_ktp VARCHAR(255) NULL AFTER ket";
if (mysqli_query($koneksi, $query)) {
    echo "Column foto_ktp added successfully to petugas_koperasi.";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
