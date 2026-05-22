<?php
// File untuk menambah kolom keterangan ke tabel pinjaman
include 'config/koneksi.php';

// Cek apakah kolom sudah ada
$result = mysqli_query($koneksi, "SHOW COLUMNS FROM pinjaman LIKE 'keterangan'");

if(mysqli_num_rows($result) == 0) {
    // Kolom belum ada, tambahkan
    $alter = "ALTER TABLE pinjaman ADD COLUMN keterangan TEXT DEFAULT NULL AFTER diajukan_oleh";
    
    if(mysqli_query($koneksi, $alter)) {
        echo "<h3 style='color: green;'>✓ Kolom 'keterangan' berhasil ditambahkan ke tabel pinjaman</h3>";
    } else {
        echo "<h3 style='color: red;'>✗ Error: " . mysqli_error($koneksi) . "</h3>";
    }
} else {
    echo "<h3 style='color: blue;'>ℹ Kolom 'keterangan' sudah ada di tabel pinjaman</h3>";
}

// Tampilkan struktur tabel
echo "<h4>Struktur Tabel Pinjaman (Relevan):</h4>";
$columns = mysqli_query($koneksi, "SHOW COLUMNS FROM pinjaman");
echo "<table border='1' cellpadding='5' style='font-size: 12px;'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
$relevant_fields = ['diajukan_oleh', 'keterangan', 'dicairkan_oleh', 'total_bunga'];
$found = [];
while($col = mysqli_fetch_assoc($columns)) {
    if(in_array($col['Field'], $relevant_fields) || $found) {
        echo "<tr>";
        echo "<td><strong>{$col['Field']}</strong></td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
        $found[] = $col['Field'];
    }
}
echo "</table>";

echo "<p><a href='modules/pinjaman/persetujuan_pengajuan_adm.php'>← Kembali ke Persetujuan Pengajuan</a></p>";
?>
