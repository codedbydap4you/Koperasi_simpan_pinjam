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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Pinjaman</title>
    <!-- Use bootstrap for quick styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            @page { size: landscape; margin: 20mm; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
        body { font-family: "Times New Roman", Times, serif; font-size: 14px; background: #fff; }
        .kop-surat { border-bottom: 3px solid #000; padding-bottom: 15px; margin-bottom: 20px; text-align: center; }
        .tabel-laporan th { background-color: #f8f9fa !important; }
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

    <h4 class="text-center fw-bold mb-4">LAPORAN REKAPITULASI PINJAMAN ANGGOTA</h4>
    <p class="mb-2"><strong>Tanggal Cetak:</strong> <?= date('d-m-Y H:i:s') ?></p>
    <p class="mb-3"><strong>Dicetak Oleh:</strong> <?= $_SESSION['username'] ?? 'Admin' ?></p>

    <!-- TABEL -->
    <table class="table table-bordered tabel-laporan">
        <thead>
            <tr>
                <th>No</th>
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
            $no = 1;
            if (count($data_tabel) > 0): 
                foreach ($data_tabel as $row): 
                    $status_text = $row['status'];
                    if ($status_text == 'menunggu') $status_text = 'diajukan';
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['kode_pinjaman']) ?></td>
                    <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                    <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                    <td>Rp <?= number_format($row['calc_jumlah_pinjaman'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['calc_sisa_pokok'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['calc_sudah_dibayar'], 0, ',', '.') ?></td>
                    <td><?= $row['tenor'] ?> Bln</td>
                    <td><?= $row['bunga'] ?>%</td>
                    <td><?= $row['tanggal_pencairan'] ? date('d-m-Y', strtotime($row['tanggal_pencairan'])) : '-' ?></td>
                    <td><?= ucfirst($status_text) ?></td>
                </tr>
            <?php 
                endforeach; 
            else: 
            ?>
                <tr>
                    <td colspan="11" class="text-center text-muted">Belum ada data laporan pinjaman</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if (count($data_tabel) > 0): ?>
        <tfoot>
            <tr class="fw-bold">
                <td colspan="4" class="text-end">TOTAL KESELURUHAN</td>
                <td>Rp <?= number_format($stat_total_pinjaman, 0, ',', '.') ?></td>
                <td>Rp <?= number_format($stat_total_sisa, 0, ',', '.') ?></td>
                <td>Rp <?= number_format($stat_total_dibayar, 0, ',', '.') ?></td>
                <td colspan="4"></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>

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
