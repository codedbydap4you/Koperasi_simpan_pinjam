<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'anggota') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Ambil id_anggota dari tabel users berdasarkan session id_user atau username
$id_user = $_SESSION['id_user'] ?? '';
$qUser = mysqli_query($koneksi, "SELECT id_anggota FROM users WHERE id_user = '$id_user'");
$rUser = mysqli_fetch_assoc($qUser);

$id_ref = $_SESSION['id_ref'] ?? $rUser['id_anggota'] ?? null;

if (!$id_ref) {
    die("Data anggota tidak ditemukan pada user ini.");
}

// Ambil id_anggota format integer untuk tabel simpanan/pinjaman (karena foreign key kadang integer)
$id_anggota_int = intval(preg_replace('/[^0-9]/', '', (string)$id_ref));

// Ambil data anggota
$qAnggota = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = '$id_ref'");
$anggota = mysqli_fetch_assoc($qAnggota);

// 1. Total Simpanan
$qSimpanan = mysqli_query($koneksi, "
    SELECT 
        SUM(CASE WHEN tipe = 'setoran' THEN jumlah ELSE 0 END) - 
        SUM(CASE WHEN tipe = 'penarikan' THEN jumlah ELSE 0 END) as total_simpanan
    FROM simpanan WHERE anggota_id = '$id_anggota_int'
");
$rSimpanan = mysqli_fetch_assoc($qSimpanan);
$total_simpanan = $rSimpanan['total_simpanan'] ?? 0;

// 2. Pinjaman Aktif
$qPinjamanAktif = mysqli_query($koneksi, "
    SELECT SUM(total_pinjaman) as total_pinjaman_aktif
    FROM pinjaman 
    WHERE id_anggota = '$id_anggota_int' AND status = 'dicairkan'
");
$rPinjamanAktif = mysqli_fetch_assoc($qPinjamanAktif);
$total_pinjaman_aktif = $rPinjamanAktif['total_pinjaman_aktif'] ?? 0;

// 3. Sisa Pinjaman
$qSisaPinjaman = mysqli_query($koneksi, "
    SELECT SUM(sisa_pinjaman) as total_sisa
    FROM pinjaman 
    WHERE id_anggota = '$id_anggota_int' AND status = 'dicairkan'
");
$rSisaPinjaman = mysqli_fetch_assoc($qSisaPinjaman);
$total_sisa_pinjaman = $rSisaPinjaman['total_sisa'] ?? 0;

// 4. Jenis Simpanan
$qJenisSimpanan = mysqli_query($koneksi, "
    SELECT COUNT(DISTINCT id_jenis_simpanan) as jumlah_jenis
    FROM simpanan 
    WHERE anggota_id = '$id_anggota_int'
");
$rJenisSimpanan = mysqli_fetch_assoc($qJenisSimpanan);
$jumlah_jenis_simpanan = $rJenisSimpanan['jumlah_jenis'] ?? 0;

// Portofolio Simpanan
$qPortfolio = mysqli_query($koneksi, "
    SELECT 
        js.nama_jenis,
        SUM(CASE WHEN s.tipe = 'setoran' THEN s.jumlah ELSE 0 END) - 
        SUM(CASE WHEN s.tipe = 'penarikan' THEN s.jumlah ELSE 0 END) as saldo,
        MAX(s.tanggal) as update_terakhir,
        js.id
    FROM simpanan s
    JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
    WHERE s.anggota_id = '$id_anggota_int'
    GROUP BY s.id_jenis_simpanan, js.nama_jenis, js.id
");
$portfolioData = [];
while($row = mysqli_fetch_assoc($qPortfolio)) {
    $portfolioData[] = $row;
}

// 5 Transaksi Terakhir
$qTrans = mysqli_query($koneksi, "
    SELECT s.*, js.nama_jenis
    FROM simpanan s
    JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
    WHERE s.anggota_id = '$id_anggota_int'
    ORDER BY s.id DESC LIMIT 5
");

// Helper Tanggal Indo
function formatTanggalIndo($tanggal) {
    if (empty($tanggal)) return '-';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $split = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}
?>

<!-- Include FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .rounded-4 { border-radius: 1rem !important; }
    .bg-opacity-10 { --bs-bg-opacity: 0.1; }
    .card-hover { transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out; }
    .card-hover:hover { transform: translateY(-5px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
</style>

<div class="container-fluid py-3">
    
    <!-- 1. HEADER DASHBOARD -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1 text-dark fw-bold">Selamat Datang, <?= htmlspecialchars($anggota['nama'] ?? 'Anggota') ?></h3>
            <div>
                <span class="badge text-bg-secondary fs-6 me-1"><?= htmlspecialchars($id_ref) ?></span>
                <?php if(($anggota['status'] ?? '') == 'aktif'): ?>
                    <span class="badge text-bg-success fs-6">• Aktif</span>
                <?php else: ?>
                    <span class="badge text-bg-danger fs-6">• Nonaktif</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 2. WELCOME TEXT -->
    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(135deg, #f0f7fa 0%, #e3f2fd 100%);">
        <div class="card-body p-4 d-flex align-items-center">
            <div class="me-4 text-primary" style="font-size: 2.5rem;">
                <i class="fa fa-wallet"></i>
            </div>
            <div>
                <p class="text-muted mb-0 fs-5">Mari kelola simpanan dan pinjaman Anda dengan mudah, aman, dan transparan melalui dashboard koperasi digital.</p>
            </div>
        </div>
    </div>

    <!-- 3. CARD RINGKASAN KEUANGAN -->
    <div class="row mb-4">
        <!-- Card 1 -->
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card card-hover border-0 shadow-sm rounded-4 h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase mb-1">Total Simpanan</div>
                            <div class="h4 mb-0 fw-bold text-dark">Rp <?= number_format($total_simpanan, 0, ',', '.') ?></div>
                        </div>
                        <div class="text-success bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="fa fa-wallet fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card card-hover border-0 shadow-sm rounded-4 h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase mb-1">Pinjaman Aktif</div>
                            <div class="h4 mb-0 fw-bold text-dark">Rp <?= number_format($total_pinjaman_aktif, 0, ',', '.') ?></div>
                        </div>
                        <div class="text-primary bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fa fa-hand-holding-dollar fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card card-hover border-0 shadow-sm rounded-4 h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase mb-1">Sisa Pinjaman</div>
                            <div class="h4 mb-0 fw-bold text-danger">Rp <?= number_format($total_sisa_pinjaman, 0, ',', '.') ?></div>
                        </div>
                        <div class="text-danger bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="fa fa-money-bill-wave fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 4 -->
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card card-hover border-0 shadow-sm rounded-4 h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase mb-1">Jenis Simpanan</div>
                            <div class="h4 mb-0 fw-bold text-dark"><?= $jumlah_jenis_simpanan ?> <span class="fs-6 text-muted fw-normal">jenis</span></div>
                        </div>
                        <div class="text-info bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="fa fa-layer-group fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. PORTFOLIO SIMPANAN -->
    <h5 class="fw-bold text-dark mb-3">Portfolio Simpanan</h5>
    <div class="row mb-4">
        <?php 
        $colors = ['success', 'primary', 'warning', 'info', 'danger'];
        if(count($portfolioData) > 0):
            foreach($portfolioData as $index => $p): 
                $color = $colors[$index % count($colors)];
                // Progress percentage relative to total (max 100%)
                $percentage = $total_simpanan > 0 ? ($p['saldo'] / $total_simpanan) * 100 : 0;
        ?>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm rounded-4 border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold text-secondary"><?= htmlspecialchars($p['nama_jenis']) ?></span>
                        <span class="fw-bold text-dark">Rp <?= number_format($p['saldo'], 0, ',', '.') ?></span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-<?= $color ?>" role="progressbar" style="width: <?= $percentage ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php 
            endforeach; 
        else: 
        ?>
        <div class="col-12">
            <div class="alert alert-light text-muted border rounded-4 shadow-sm">Belum ada portofolio simpanan.</div>
        </div>
        <?php endif; ?>
    </div>

    <!-- 5. BAGIAN BAWAH DASHBOARD (2 KOLOM) -->
    <div class="row mb-5">
        <!-- Kiri: Riwayat Transaksi -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm rounded-4 border-0 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="m-0 fw-bold text-dark"><i class="fa fa-history me-2 text-muted"></i> Riwayat Transaksi Terbaru</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-sm">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Kode Transaksi</th>
                                    <th>Tanggal</th>
                                    <th>Jenis Simpanan</th>
                                    <th class="text-end pe-4">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($qTrans) > 0): while($trx = mysqli_fetch_assoc($qTrans)): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <?php if($trx['tipe'] == 'setoran'): ?>
                                                <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">
                                                    <i class="fa fa-arrow-down"></i>
                                                </div>
                                            <?php else: ?>
                                                <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2 me-3">
                                                    <i class="fa fa-arrow-up"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <span class="d-block fw-bold"><?= htmlspecialchars($trx['kode_transaksi']) ?></span>
                                                <?php if($trx['tipe'] == 'setoran'): ?>
                                                    <span class="badge text-bg-success bg-opacity-10 text-success border border-success border-opacity-25" style="font-size:0.7em;">Setoran</span>
                                                <?php else: ?>
                                                    <span class="badge text-bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25" style="font-size:0.7em;">Penarikan</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= formatTanggalIndo($trx['tanggal']) ?></td>
                                    <td><?= htmlspecialchars($trx['nama_jenis']) ?></td>
                                    <td class="text-end pe-4 fw-bold <?= $trx['tipe'] == 'setoran' ? 'text-success' : 'text-danger' ?>">
                                        <?= $trx['tipe'] == 'setoran' ? '+' : '-' ?> Rp <?= number_format($trx['jumlah'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                                <?php endwhile; else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada riwayat transaksi.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kanan: Jenis Simpanan Saya -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm rounded-4 border-0 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="m-0 fw-bold text-dark"><i class="fa fa-chart-pie me-2 text-muted"></i> Jenis Simpanan Saya</h6>
                </div>
                <div class="card-body pt-0">
                    <div class="list-group list-group-flush border-top">
                        <?php 
                        if(count($portfolioData) > 0):
                            foreach($portfolioData as $js): 
                        ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                                    <i class="fa fa-piggy-bank"></i>
                                </div>
                                <div>
                                    <span class="d-block fw-bold text-dark"><?= htmlspecialchars($js['nama_jenis']) ?></span>
                                    <small class="text-muted">Update: <?= formatTanggalIndo($js['update_terakhir']) ?></small>
                                </div>
                            </div>
                            <span class="badge text-bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2 fs-6">
                                Rp <?= number_format($js['saldo'], 0, ',', '.') ?>
                            </span>
                        </div>
                        <?php 
                            endforeach; 
                        else: 
                        ?>
                        <div class="text-center text-muted py-4">Data kosong.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>

<?php include '../includes/footer.php'; ?>
