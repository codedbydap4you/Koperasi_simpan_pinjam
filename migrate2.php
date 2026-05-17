<?php
include 'config/koneksi.php';
$sql1 = "
    UPDATE pinjaman p 
    JOIN users u ON u.id_user = CONCAT('USR', LPAD(p.id_petugas, 3, '0'))
    SET p.id_petugas = u.id_petugas
    WHERE p.id_petugas REGEXP '^[0-9]+$'
";
if(!mysqli_query($koneksi, $sql1)) {
    echo "Error 1: " . mysqli_error($koneksi) . "\n";
} else {
    echo "Affected 1: " . mysqli_affected_rows($koneksi) . "\n";
}

$sql2 = "
    UPDATE pinjaman p 
    SET p.id_anggota = CONCAT('A', LPAD(p.id_anggota, 3, '0'))
    WHERE p.id_anggota REGEXP '^[0-9]+$'
";
if(!mysqli_query($koneksi, $sql2)) {
    echo "Error 2: " . mysqli_error($koneksi) . "\n";
} else {
    echo "Affected 2: " . mysqli_affected_rows($koneksi) . "\n";
}

// Fallback for id_petugas if id_user not found in users:
// If it was USR001 (which has NO id_petugas), then u.id_petugas is empty!
// Ah! USR001 has id_petugas = empty string!
$sql3 = "
    UPDATE pinjaman 
    SET id_petugas = CONCAT('P', LPAD(id_petugas, 3, '0'))
    WHERE id_petugas REGEXP '^[0-9]+$'
";
if(!mysqli_query($koneksi, $sql3)) {
    echo "Error 3: " . mysqli_error($koneksi) . "\n";
} else {
    echo "Affected 3: " . mysqli_affected_rows($koneksi) . "\n";
}

?>
