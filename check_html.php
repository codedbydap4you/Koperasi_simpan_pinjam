<?php
include 'config/koneksi.php';
$q_persetujuan = mysqli_query($koneksi, "
    SELECT p.id, p.id_petugas, p.id_anggota, a.nama as nama_anggota, pt.nama as nama_petugas
    FROM pinjaman p 
    LEFT JOIN anggota a ON a.id_anggota = p.id_anggota
    LEFT JOIN petugas_koperasi pt ON pt.id_petugas = p.id_petugas
    ORDER BY p.id DESC
");
while($row = mysqli_fetch_assoc($q_persetujuan)) {
    echo "ID " . $row['id'] . ": \n";
    echo "  Anggota raw: " . $row['id_anggota'] . "\n";
    echo "  Anggota HTML: " . htmlspecialchars($row['nama_anggota'] ? $row['nama_anggota'] : 'ID '.$row['id_anggota']) . "\n";
    echo "  Petugas raw: " . $row['id_petugas'] . "\n";
    echo "  Petugas HTML: " . htmlspecialchars($row['nama_petugas'] ? $row['nama_petugas'] : 'ID '.$row['id_petugas']) . "\n\n";
}
?>
