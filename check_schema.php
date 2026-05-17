<?php
include 'config/koneksi.php';
$r = mysqli_query($koneksi, 'DESCRIBE users');
while($row = mysqli_fetch_assoc($r)) {
    print_r($row);
}
?>
