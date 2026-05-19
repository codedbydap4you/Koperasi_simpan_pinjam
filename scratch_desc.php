<?php
include 'config/koneksi.php';
$q = mysqli_query($koneksi, 'DESCRIBE anggota');
while($r = mysqli_fetch_assoc($q)) {
    echo $r['Field'] . " - " . $r['Type'] . "\n";
}
?>
