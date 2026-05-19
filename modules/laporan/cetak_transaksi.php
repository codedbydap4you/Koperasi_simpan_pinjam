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
$filter_tipe = isset($_GET['tipe']) ? $_GET['tipe'] : '';

$where = "WHERE 1=1";
if ($tgl_awal != '' && $tgl_akhir != '') {
    $where .= " AND (s.tanggal BETWEEN '" . mysqli_real_escape_string($koneksi, $tgl_awal) . "' AND '" . mysqli_real_escape_string($koneksi, $tgl_akhir) . "')";
}
if ($filter_anggota != '') {
    $where .= " AND s.anggota_id = '" . mysqli_real_escape_string($koneksi, $filter_anggota) . "'";
}
if ($filter_tipe != '') {
    $where .= " AND s.tipe = '" . mysqli_real_escape_string($koneksi, $filter_tipe) . "'";
}

$q_laporan = "
    SELECT 
        s.*,
        a.id_anggota as kode_anggota,
        a.nama as nama_anggota,
        js.nama_jenis,
        (SELECT SUM(IF(s2.tipe='setoran', s2.jumlah, -s2.jumlah)) 
         FROM simpanan s2 
         WHERE s2.anggota_id = s.anggota_id 
           AND s2.id_jenis_simpanan = s.id_jenis_simpanan 
           AND s2.id < s.id) AS saldo_sebelum
    FROM simpanan s
    JOIN anggota a ON CAST(SUBSTRING(a.id_anggota, 2) AS UNSIGNED) = s.anggota_id
    JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
    $where
    ORDER BY s.tanggal ASC, s.id ASC
";

$result = mysqli_query($koneksi, $q_laporan);

$stat_total_setoran = 0;
$stat_total_penarikan = 0;

$data_tabel = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $saldo_sebelum = floatval($row['saldo_sebelum'] ?? 0);
        $jumlah = floatval($row['jumlah']);
        
        if ($row['tipe'] == 'setoran') {
            $saldo_setelah = $saldo_sebelum + $jumlah;
            $stat_total_setoran += $jumlah;
        } else {
            $saldo_setelah = $saldo_sebelum - $jumlah;
            $stat_total_penarikan += $jumlah;
        }
        
        $row['calc_saldo_sebelum'] = $saldo_sebelum;
        $row['calc_saldo_setelah'] = $saldo_setelah;
        $data_tabel[] = $row;
    }
}
$stat_selisih = $stat_total_setoran - $stat_total_penarikan;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Transaksi</title>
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

    <h4 class="text-center fw-bold mb-4">LAPORAN TRANSAKSI SIMPANAN</h4>
    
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
    <table class="table table-bordered table-laporan table-sm">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="12%">Kode Transaksi</th>
                <th width="8%">Tanggal</th>
                <th width="15%">Anggota</th>
                <th width="10%">Jenis Simpanan</th>
                <th width="9%">Transaksi</th>
                <th width="10%">Jumlah</th>
                <th width="10%">Saldo Sebelum</th>
                <th width="10%">Saldo Setelah</th>
                <th width="6%">Petugas</th>
                <th width="6%">Ket</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (count($data_tabel) > 0): 
                $no = 1;
                foreach ($data_tabel as $row): 
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['kode_transaksi']) ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                    <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                    <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                    <td><?= ucfirst($row['tipe']) ?></td>
                    <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['calc_saldo_sebelum'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['calc_saldo_setelah'], 0, ',', '.') ?></td>
                    <td class="text-center">-</td>
                    <td><?= htmlspecialchars($row['keterangan']) ?></td>
                </tr>
            <?php 
                endforeach; 
            else: 
            ?>
                <tr>
                    <td colspan="11" class="text-center">Belum ada data laporan transaksi</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if (count($data_tabel) > 0): ?>
    <div class="row mt-4 fw-bold">
        <div class="col-6"></div>
        <div class="col-6">
            <table class="table table-sm table-borderless">
                <tr>
                    <td width="50%" class="text-end">Total Setoran :</td>
                    <td width="50%">Rp <?= number_format($stat_total_setoran, 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td class="text-end">Total Penarikan :</td>
                    <td>Rp <?= number_format($stat_total_penarikan, 0, ',', '.') ?></td>
                </tr>
                <tr class="border-top">
                    <td class="text-end">Selisih (Setoran - Penarikan) :</td>
                    <td>Rp <?= number_format($stat_selisih, 0, ',', '.') ?></td>
                </tr>
            </table>
        </div>
    </div>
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
