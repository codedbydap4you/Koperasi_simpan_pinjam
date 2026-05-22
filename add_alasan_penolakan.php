<?php
// File untuk menambah kolom alasan_penolakan ke tabel pinjaman
include 'config/koneksi.php';

// Cek apakah kolom sudah ada
$result = mysqli_query($koneksi, "SHOW COLUMNS FROM pinjaman LIKE 'alasan_penolakan'");

if(mysqli_num_rows($result) == 0) {
    // Kolom belum ada, tambahkan
    $alter = "ALTER TABLE pinjaman ADD COLUMN alasan_penolakan TEXT DEFAULT NULL AFTER status";
    
    if(mysqli_query($koneksi, $alter)) {
        echo "<h3 style='color: green;'>✓ Kolom 'alasan_penolakan' berhasil ditambahkan ke tabel pinjaman</h3>";
    } else {
        echo "<h3 style='color: red;'>✗ Error: " . mysqli_error($koneksi) . "</h3>";
    }
} else {
    echo "<h3 style='color: blue;'>ℹ Kolom 'alasan_penolakan' sudah ada di tabel pinjaman</h3>";
}

// Tampilkan struktur tabel
echo "<h4>Struktur Tabel Pinjaman:</h4>";
$columns = mysqli_query($koneksi, "SHOW COLUMNS FROM pinjaman");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
while($col = mysqli_fetch_assoc($columns)) {
    echo "<tr>";
    echo "<td>{$col['Field']}</td>";
    echo "<td>{$col['Type']}</td>";
    echo "<td>{$col['Null']}</td>";
    echo "<td>{$col['Key']}</td>";
    echo "<td>{$col['Default']}</td>";
    echo "</tr>";
}
echo "</table>";

echo "<p><a href='modules/pinjaman/persetujuan_pengajuan_adm.php'>← Kembali ke Persetujuan Pengajuan</a></p>";
?>
