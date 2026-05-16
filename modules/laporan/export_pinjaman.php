<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

$filter_anggota = isset($_GET['id_anggota']) ? $_GET['id_anggota'] : '';
$filter_jenis = isset($_GET['id_jenis_pinjaman']) ? $_GET['id_jenis_pinjaman'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

$where = "WHERE 1=1";
if ($filter_anggota != '') {
    $where .= " AND p.id_anggota = '" . mysqli_real_escape_string($koneksi, $filter_anggota) . "'";
}
if ($filter_jenis != '') {
    $where .= " AND p.id_jenis_pinjaman = '" . mysqli_real_escape_string($koneksi, $filter_jenis) . "'";
}
if ($filter_status != '') {
    $where .= " AND p.status = '" . mysqli_real_escape_string($koneksi, $filter_status) . "'";
}

$q_laporan = "
    SELECT 
        p.*, 
        a.nama as nama_anggota, 
        jp.nama_jenis 
    FROM pinjaman p
    LEFT JOIN anggota a ON a.id_anggota = CONCAT('A', LPAD(p.id_anggota, 3, '0'))
    LEFT JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id
    $where
    ORDER BY p.id DESC
";

$result = mysqli_query($koneksi, $q_laporan);

$stat_total_pinjaman = 0;
$stat_total_dibayar = 0;
$stat_total_sisa = 0;
$data_tabel = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $jumlah_pinjaman = floatval($row['total_pinjaman'] ?? $row['jumlah']);
        $sisa_pokok = floatval($row['sisa_pinjaman'] ?? $jumlah_pinjaman);
        if ($row['status'] == 'lunas') {
            $sisa_pokok = 0;
        }
        $sudah_dibayar = $jumlah_pinjaman - $sisa_pokok;

        if (in_array($row['status'], ['dicairkan', 'lunas'])) {
            $stat_total_pinjaman += $jumlah_pinjaman;
            $stat_total_dibayar += $sudah_dibayar;
            $stat_total_sisa += $sisa_pokok;
        }

        $row['calc_jumlah_pinjaman'] = $jumlah_pinjaman;
        $row['calc_sisa_pokok'] = $sisa_pokok;
        $row['calc_sudah_dibayar'] = $sudah_dibayar;
        
        $data_tabel[] = $row;
    }
}

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Pinjaman_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <h3>Laporan Rekapitulasi Pinjaman Anggota</h3>
    <p>Tanggal Cetak: <?= date('d-m-Y H:i:s') ?></p>
    <table border="1" cellpadding="5">
        <thead>
            <tr style="background-color: #cccccc;">
                <th>Kode Pinjaman</th>
                <th>Nama Anggota</th>
                <th>Jenis Pinjaman</th>
                <th>Jumlah Pinjaman</th>
                <th>Sisa Pokok</th>
                <th>Sudah Dibayar</th>
                <th>Tenor</th>
                <th>Bunga</th>
                <th>Tanggal Cair</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (count($data_tabel) > 0): 
                foreach ($data_tabel as $row): 
                    $status_text = $row['status'];
                    if ($status_text == 'menunggu') $status_text = 'diajukan';
            ?>
                <tr>
                    <td><?= htmlspecialchars($row['kode_pinjaman']) ?></td>
                    <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                    <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                    <td><?= $row['calc_jumlah_pinjaman'] ?></td>
                    <td><?= $row['calc_sisa_pokok'] ?></td>
                    <td><?= $row['calc_sudah_dibayar'] ?></td>
                    <td><?= $row['tenor'] ?></td>
                    <td><?= $row['bunga'] ?></td>
                    <td><?= $row['tanggal_pencairan'] ? date('d-m-Y', strtotime($row['tanggal_pencairan'])) : '-' ?></td>
                    <td><?= ucfirst($status_text) ?></td>
                </tr>
            <?php 
                endforeach; 
            else: 
            ?>
                <tr>
                    <td colspan="10">Belum ada data laporan pinjaman</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if (count($data_tabel) > 0): ?>
        <tfoot>
            <tr style="font-weight: bold;">
                <td colspan="3" align="right">TOTAL KESELURUHAN</td>
                <td><?= $stat_total_pinjaman ?></td>
                <td><?= $stat_total_sisa ?></td>
                <td><?= $stat_total_dibayar ?></td>
                <td colspan="4"></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</body>
</html>
