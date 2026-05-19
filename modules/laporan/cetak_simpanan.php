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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Simpanan</title>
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
    <!-- Tombol Print Manual (disembunyikan saat dicetak) -->
    <div class="text-end mb-3 no-print">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print Laporan</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h2>KOPERASI SIMPAN PINJAM</h2>
        <p class="mb-0">Jl. Contoh Alamat No. 123, Kota Anda</p>
        <p class="mb-0">Telp: (021) 1234567 | Email: info@koperasi.com</p>
    </div>

    <!-- JUDUL -->
    <h4 class="text-center fw-bold mb-4">LAPORAN REKAPITULASI SIMPANAN ANGGOTA</h4>
    <p class="mb-2"><strong>Tanggal Cetak:</strong> <?= date('d-m-Y H:i:s') ?></p>
    <p class="mb-3"><strong>Dicetak Oleh:</strong> <?= $_SESSION['username'] ?? 'Admin' ?></p>

    <!-- TABEL -->
    <table class="table table-bordered tabel-laporan">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">ID Anggota</th>
                <th width="25%">Nama Anggota</th>
                <th width="20%">Jenis Simpanan</th>
                <th width="20%">Saldo</th>
                <th width="15%">Terakhir Update</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if (mysqli_num_rows($result) > 0): 
                while ($row = mysqli_fetch_assoc($result)): 
                    $total_keseluruhan += $row['saldo'];
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['kode_anggota']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                    <td>Rp <?= number_format($row['saldo'], 0, ',', '.') ?></td>
                    <td><?= date('d-m-Y', strtotime($row['terakhir_update'])) ?></td>
                </tr>
            <?php 
                endwhile; 
            else: 
            ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data laporan</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">TOTAL KESELURUHAN SALDO SIMPANAN</th>
                <th colspan="2" class="fw-bold fs-6">Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></th>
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
