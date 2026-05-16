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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Angsuran</title>
    <!-- Use bootstrap for quick styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            @page { size: landscape; margin: 15mm; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
        body { font-family: "Times New Roman", Times, serif; font-size: 13px; background: #fff; }
        .kop-surat { border-bottom: 3px solid #000; padding-bottom: 15px; margin-bottom: 20px; text-align: center; }
        .table-laporan th { background-color: #e9ecef !important; }
        .group-header { background-color: #f8f9fa !important; font-weight: bold; }
    </style>
</head>
<body onload="window.print()">

<div class="container-fluid mt-4">
    <div class="text-end mb-3 no-print">
        <button onclick="window.print()" class="btn btn-primary">Print Laporan</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h2>KOPERASI SIMPAN PINJAM</h2>
        <p class="mb-0">Jl. Contoh Alamat No. 123, Kota Anda</p>
        <p class="mb-0">Telp: (021) 1234567 | Email: info@koperasi.com</p>
    </div>

    <h4 class="text-center fw-bold mb-4">LAPORAN PEMBAYARAN ANGSURAN</h4>
    
    <div class="row mb-4">
        <div class="col-6">
            <p class="mb-1"><strong>Rentang Tanggal:</strong> 
                <?= ($tgl_awal && $tgl_akhir) ? date('d-m-Y', strtotime($tgl_awal)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir)) : 'Keseluruhan' ?>
            </p>
            <p class="mb-1"><strong>Tanggal Cetak:</strong> <?= date('d-m-Y H:i:s') ?></p>
        </div>
        <div class="col-6 text-end">
            <p class="mb-1"><strong>Dicetak Oleh:</strong> <?= $_SESSION['username'] ?? 'Admin' ?></p>
        </div>
    </div>

    <!-- TABEL DATA -->
    <?php if (count($data_tabel) > 0): ?>
        <table class="table table-bordered table-laporan table-sm">
            <thead>
                <tr>
                    <th width="5%">Ke-</th>
                    <th width="10%">Jatuh Tempo</th>
                    <th width="12%">Pokok</th>
                    <th width="12%">Bunga</th>
                    <th width="12%">Denda</th>
                    <th width="12%">Total Tagihan</th>
                    <th width="12%">Tgl Bayar</th>
                    <th width="10%">Status</th>
                    <th width="15%">Telat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data_tabel as $id_pinjaman => $group): ?>
                    <!-- Group Header -->
                    <tr class="group-header">
                        <td colspan="9">
                            [<?= htmlspecialchars($group['kode_pinjaman']) ?>] - 
                            Anggota: <?= htmlspecialchars($group['kode_anggota']) ?> (<?= htmlspecialchars($group['nama_anggota']) ?>) - 
                            <?= htmlspecialchars($group['nama_jenis']) ?> | 
                            Total Tagihan Grup: Rp <?= number_format($group['total_angsuran_pinjaman'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <!-- Detail Angsuran -->
                    <?php foreach($group['angsuran'] as $angs): 
                        $keterlambatan = '-';
                        if ($angs['status_bayar'] == 'terlambat') {
                            $keterlambatan = $angs['hari_telat'] . ' Hari';
                        } elseif ($angs['status_bayar'] == 'lunas' && $angs['hari_telat'] > 0) {
                            $keterlambatan = $angs['hari_telat'] . ' Hari';
                        }
                    ?>
                    <tr>
                        <td class="text-center"><?= $angs['angsuran_ke'] ?></td>
                        <td><?= date('d-m-Y', strtotime($angs['jatuh_tempo'])) ?></td>
                        <td>Rp <?= number_format($angs['pokok'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($angs['bunga'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($angs['calc_denda'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($angs['calc_total'], 0, ',', '.') ?></td>
                        <td><?= $angs['tanggal_bayar'] ? date('d-m-Y', strtotime($angs['tanggal_bayar'])) : '-' ?></td>
                        <td><?= str_replace('_', ' ', strtoupper($angs['status_bayar'])) ?></td>
                        <td><?= $keterlambatan ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="5" class="text-end fs-5">TOTAL KESELURUHAN (SESUAI FILTER) :</td>
                    <td colspan="4" class="fs-5">Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>
    <?php else: ?>
        <div class="alert alert-warning text-center">Belum ada data laporan angsuran.</div>
    <?php endif; ?>

    <!-- TTD -->
    <div class="row mt-5">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p>Mengetahui,</p>
            <p class="mb-5">Pengurus Koperasi</p>
            <p><strong>(.......................................)</strong></p>
        </div>
    </div>
</div>

</body>
</html>
