<?php
include 'config/koneksi.php';

// Cari 1 angsuran yang statusnya belum_bayar dan jatuh temponya masih di masa depan
$q = mysqli_query($koneksi, "SELECT id_angsuran FROM angsuran WHERE status_bayar = 'belum_bayar' LIMIT 1");

if (mysqli_num_rows($q) > 0) {
    $row = mysqli_fetch_assoc($q);
    $id = $row['id_angsuran'];
    
    // Mundurkan jatuh_tempo ke 5 hari yang lalu agar dianggap terlambat
    mysqli_query($koneksi, "UPDATE angsuran SET jatuh_tempo = DATE_SUB(CURDATE(), INTERVAL 5 DAY) WHERE id_angsuran = '$id'");
    
    echo "<script>alert('Simulasi Berhasil! 1 Angsuran telah dimundurkan jatuh temponya menjadi 5 hari yang lalu. Silakan cek halaman denda.'); window.location='modules/pinjaman/denda.php';</script>";
} else {
    echo "<script>alert('Tidak ada angsuran yang bisa disimulasikan. Pastikan Anda sudah mencairkan minimal 1 pinjaman.'); window.location='modules/pinjaman/denda.php';</script>";
}
?>
