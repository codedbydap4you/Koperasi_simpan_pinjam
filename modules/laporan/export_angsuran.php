<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';
$filter_anggota = isset($_GET['id_anggota']) ? $_GET['id_anggota'] : '';
$filter_jenis = isset($_GET['id_jenis_pinjaman']) ? $_GET['id_jenis_pinjaman'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

$where = "WHERE 1=1";
if ($tgl_awal != '' && $tgl_akhir != '') {
    $where .= " AND (angs.jatuh_tempo BETWEEN '" . mysqli_real_escape_string($koneksi, $tgl_awal) . "' AND '" . mysqli_real_escape_string($koneksi, $tgl_akhir) . "')";
}
if ($filter_anggota != '') {
    $where .= " AND p.id_anggota = '" . mysqli_real_escape_string($koneksi, $filter_anggota) . "'";
}
if ($filter_jenis != '') {
    $where .= " AND p.id_jenis_pinjaman = '" . mysqli_real_escape_string($koneksi, $filter_jenis) . "'";
}
if ($filter_status != '') {
    $where .= " AND angs.status_bayar = '" . mysqli_real_escape_string($koneksi, $filter_status) . "'";
}

// Update status keterlambatan
$hari_ini = date('Y-m-d');
mysqli_query($koneksi, "UPDATE angsuran SET 
    status_bayar = 'terlambat',
    hari_telat = DATEDIFF('$hari_ini', jatuh_tempo)
    WHERE jatuh_tempo < '$hari_ini' AND status_bayar = 'belum_bayar'
");

$q_laporan = "
    SELECT 
        angs.*, 
        p.kode_pinjaman, 
        a.nama as nama_anggota, 
        a.id_anggota as kode_anggota,
        jp.nama_jenis 
    FROM angsuran angs
    JOIN pinjaman p ON angs.id_pinjaman = p.id
    LEFT JOIN anggota a ON a.id_anggota = CONCAT('A', LPAD(p.id_anggota, 3, '0'))
    LEFT JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id
    $where
    ORDER BY p.id DESC, angs.angsuran_ke ASC
";

$result = mysqli_query($koneksi, $q_laporan);
$total_keseluruhan = 0;
$data_tabel = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $denda_aktual = floatval($row['denda']);
        if ($row['status_bayar'] == 'terlambat') {
            $denda_aktual = $row['total_angsuran'] * 0.01 * $row['hari_telat'];
        }
        $total_aktual = floatval($row['pokok']) + floatval($row['bunga']) + $denda_aktual;
        
        $row['calc_denda'] = $denda_aktual;
        $row['calc_total'] = $total_aktual;
        $total_keseluruhan += $total_aktual;
        
        $id_pinjaman = $row['id_pinjaman'];
        if (!isset($data_tabel[$id_pinjaman])) {
            $data_tabel[$id_pinjaman] = [
                'kode_pinjaman' => $row['kode_pinjaman'],
                'kode_anggota' => $row['kode_anggota'],
                'nama_anggota' => $row['nama_anggota'],
                'nama_jenis' => $row['nama_jenis'],
                'total_angsuran_pinjaman' => 0,
                'angsuran' => []
            ];
        }
        
        $data_tabel[$id_pinjaman]['total_angsuran_pinjaman'] += $total_aktual;
        $data_tabel[$id_pinjaman]['angsuran'][] = $row;
    }
}

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Angsuran_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <h3>Laporan Pembayaran Angsuran Pinjaman</h3>
    <p>Rentang Tanggal: <?= ($tgl_awal && $tgl_akhir) ? date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)) : 'Keseluruhan' ?></p>
    <p>Tanggal Cetak: <?= date('d-m-Y H:i:s') ?></p>
    <table border="1" cellpadding="5">
        <thead>
            <tr style="background-color: #cccccc;">
                <th>Kode Pinjaman</th>
                <th>Nama Anggota</th>
                <th>Jenis Pinjaman</th>
                <th>Ke-</th>
                <th>Jatuh Tempo</th>
                <th>Pokok</th>
                <th>Bunga</th>
                <th>Denda</th>
                <th>Total Tagihan</th>
                <th>Tgl Bayar</th>
                <th>Status</th>
                <th>Keterlambatan (Hari)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (count($data_tabel) > 0): 
                foreach ($data_tabel as $id_pinjaman => $group): 
                    foreach($group['angsuran'] as $angs): 
                        $keterlambatan = '-';
                        if ($angs['status_bayar'] == 'terlambat') {
                            $keterlambatan = $angs['hari_telat'];
                        } elseif ($angs['status_bayar'] == 'lunas' && $angs['hari_telat'] > 0) {
                            $keterlambatan = $angs['hari_telat'];
                        }
            ?>
                <tr>
                    <td><?= htmlspecialchars($group['kode_pinjaman']) ?></td>
                    <td><?= htmlspecialchars($group['nama_anggota']) ?></td>
                    <td><?= htmlspecialchars($group['nama_jenis']) ?></td>
                    <td align="center"><?= $angs['angsuran_ke'] ?></td>
                    <td><?= date('d-m-Y', strtotime($angs['jatuh_tempo'])) ?></td>
                    <td><?= $angs['pokok'] ?></td>
                    <td><?= $angs['bunga'] ?></td>
                    <td><?= $angs['calc_denda'] ?></td>
                    <td><?= $angs['calc_total'] ?></td>
                    <td><?= $angs['tanggal_bayar'] ? date('d-m-Y', strtotime($angs['tanggal_bayar'])) : '-' ?></td>
                    <td><?= str_replace('_', ' ', strtoupper($angs['status_bayar'])) ?></td>
                    <td align="center"><?= $keterlambatan ?></td>
                </tr>
            <?php 
                    endforeach;
                endforeach; 
            else: 
            ?>
                <tr>
                    <td colspan="12">Belum ada data laporan angsuran</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if (count($data_tabel) > 0): ?>
        <tfoot>
            <tr style="font-weight: bold;">
                <td colspan="8" align="right">TOTAL KESELURUHAN (SESUAI FILTER)</td>
                <td><?= $total_keseluruhan ?></td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</body>
</html>
