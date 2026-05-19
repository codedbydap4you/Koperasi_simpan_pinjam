<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

$filter_anggota = isset($_GET['id_anggota']) ? $_GET['id_anggota'] : '';
$filter_jenis = isset($_GET['id_jenis_simpanan']) ? $_GET['id_jenis_simpanan'] : '';

$where = "WHERE 1=1";
if ($filter_anggota != '') {
    $where .= " AND s.anggota_id = '" . mysqli_real_escape_string($koneksi, $filter_anggota) . "'";
}
if ($filter_jenis != '') {
    $where .= " AND s.id_jenis_simpanan = '" . mysqli_real_escape_string($koneksi, $filter_jenis) . "'";
}

$q_laporan = "
    SELECT 
        a.id_anggota as kode_anggota,
        a.nama,
        js.nama_jenis,
        SUM(IF(s.tipe='setoran', s.jumlah, 0)) - SUM(IF(s.tipe='penarikan', s.jumlah, 0)) AS saldo,
        MAX(s.created_at) as terakhir_update
    FROM simpanan s
    JOIN anggota a ON CAST(SUBSTRING(a.id_anggota, 2) AS UNSIGNED) = s.anggota_id
    JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
    $where
    GROUP BY s.anggota_id, s.id_jenis_simpanan
    HAVING saldo != 0
    ORDER BY a.nama ASC, js.nama_jenis ASC
";

$result = mysqli_query($koneksi, $q_laporan);
$total_keseluruhan = 0;

// Set Headers for Excel Export
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Simpanan_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <h3>Laporan Simpanan Anggota</h3>
    <p>Tanggal Cetak: <?= date('d-m-Y H:i:s') ?></p>
    <table border="1" cellpadding="5">
        <thead>
            <tr style="background-color: #cccccc;">
                <th>ID Anggota</th>
                <th>Nama Anggota</th>
                <th>Jenis Simpanan</th>
                <th>Saldo</th>
                <th>Terakhir Update</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($result) > 0): 
                while ($row = mysqli_fetch_assoc($result)): 
                    $total_keseluruhan += $row['saldo'];
            ?>
                <tr>
                    <td><?= htmlspecialchars($row['kode_anggota']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                    <td><?= $row['saldo'] ?></td>
                    <td><?= date('d-m-Y', strtotime($row['terakhir_update'])) ?></td>
                </tr>
            <?php 
                endwhile; 
            else: 
            ?>
                <tr>
                    <td colspan="5">Belum ada data laporan</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
        <tfoot>
            <tr>
                <th colspan="3">TOTAL KESELURUHAN</th>
                <th colspan="2"><?= $total_keseluruhan ?></th>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</body>
</html>
