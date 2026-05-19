<?php
include 'config/koneksi.php';
$tables = ['pinjaman', 'angsuran'];
foreach($tables as $t) {
    echo "TABLE: $t\n";
    $q = mysqli_query($koneksi, "DESCRIBE $t");
    while($r = mysqli_fetch_assoc($q)) {
        echo $r['Field'] . " - " . $r['Type'] . "\n";
    }
    echo "\n";
}
?>
