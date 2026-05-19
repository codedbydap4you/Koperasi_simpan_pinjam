<?php
include 'config/koneksi.php';

$query = "ALTER TABLE anggota ADD COLUMN foto_ktp VARCHAR(255) NULL AFTER foto";
if (mysqli_query($koneksi, $query)) {
    echo "Column foto_ktp added successfully.";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
