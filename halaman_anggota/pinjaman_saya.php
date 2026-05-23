<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'anggota') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Ambil id_anggota
$id_user = $_SESSION['id_user'] ?? '';
$qUser = mysqli_query($koneksi, "SELECT id_anggota FROM users WHERE id_user = '$id_user'");
$rUser = mysqli_fetch_assoc($qUser);
$id_anggota_login = $rUser['id_anggota'] ?? null;

if (!$id_anggota_login) {
    die("Data anggota tidak ditemukan.");
}

// Query Pinjaman Aktif
$qPinjamanAktif = mysqli_query($koneksi, "
    SELECT p.*, jp.nama_jenis 
    FROM pinjaman p
    JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id
    WHERE p.id_anggota = '$id_anggota_login' 
    AND p.status = 'dicairkan' AND p.sisa_pinjaman > 0
");

// Query Jenis Pinjaman Tersedia
$qJenisPinjaman = mysqli_query($koneksi, "SELECT * FROM jenis_pinjaman WHERE status = 'aktif'");

// Query Riwayat Pengajuan
$qRiwayat = mysqli_query($koneksi, "
    SELECT p.*, jp.nama_jenis 
    FROM pinjaman p
    JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id
    WHERE p.id_anggota = '$id_anggota_login'
    ORDER BY p.id DESC
");

// Helper function
if (!function_exists('formatRupiah')) {
    function formatRupiah($angka){
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}

if (!function_exists('formatTanggalIndo')) {
    function formatTanggalIndo($tanggal) {
        if (empty($tanggal) || $tanggal == '0000-00-00' || $tanggal == '0000-00-00 00:00:00') return '-';
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        $split = explode('-', date('Y-m-d', strtotime($tanggal)));
        return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .rounded-4 { border-radius: 1rem !important; }

    .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
    }
</style>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Pinjaman Saya</h3>
        <a href="pengajuan_anggota.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fa-solid fa-file-circle-plus me-2"></i>Ajukan Pinjaman
        </a>
    </div>

    <div class="row">
        <!-- Kiri - Daftar Pinjaman Aktif dan Riwayat -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-dark">Pinjaman Aktif Saya</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Pinjaman</th>
                                    <th>Jenis Pinjaman</th>
                                    <th>Tanggal Pencairan</th>
                                    <th>Total Pinjaman</th>
                                    <th>Cicilan / Bln</th>
                                    <th>Sisa Pinjaman</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($qPinjamanAktif) > 0): ?>
                                    <?php while($p = mysqli_fetch_assoc($qPinjamanAktif)): ?>
                                    <tr>
                                        <td class="fw-bold text-primary"><?= htmlspecialchars($p['kode_pinjaman']) ?></td>
                                        <td><?= htmlspecialchars($p['nama_jenis']) ?></td>
                                        <td><?= formatTanggalIndo($p['tanggal_pencairan']) ?></td>
                                        <td><?= formatRupiah($p['total_pinjaman']) ?></td>
                                        <td><?= formatRupiah($p['cicilan_perbulan']) ?></td>
                                        <td class="text-danger fw-bold"><?= formatRupiah($p['sisa_pinjaman']) ?></td>
                                        <td>
                                            <span class="badge text-bg-primary">Berjalan</span>
                                        </td>
                                       
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">Tidak ada pinjaman aktif.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Bawah - Data Pengajuan & Riwayat Pinjaman (dipindah ke sini) -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-dark">Data Pengajuan & Riwayat Pinjaman</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Pinjaman</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Jenis Pinjaman</th>
                                    <th>Nominal</th>
                                    <th>Tenor</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($qRiwayat) > 0): ?>
                                    <?php while($r = mysqli_fetch_assoc($qRiwayat)): ?>
                                    <tr>
                                        <td class="fw-bold text-secondary"><?= htmlspecialchars($r['kode_pinjaman']) ?></td>
                                        <td><?= formatTanggalIndo($r['tanggal_pengajuan']) ?></td>
                                        <td><?= htmlspecialchars($r['nama_jenis']) ?></td>
                                        <td><?= formatRupiah($r['jumlah'] ?? $r['total_pinjaman']) ?></td>
                                        <td><?= $r['tenor'] ?> bulan</td>
                                        <td>
                                            <?php 
                                                $status = strtolower($r['status']);
                                                $badgeClass = 'secondary';
                                                $statusDisplay = ucfirst($status);
                                                
                                                // Logika status sesuai folder pinjaman
                                                if($status == 'menunggu') {
                                                    $badgeClass = 'secondary';
                                                    $statusDisplay = 'Menunggu';
                                                }
                                                elseif($status == 'diajukan') {
                                                    $badgeClass = 'warning';
                                                    $statusDisplay = 'Diajukan';
                                                }
                                                elseif($status == 'disetujui') {
                                                    $badgeClass = 'info';
                                                    $statusDisplay = 'Disetujui';
                                                }
                                                elseif($status == 'ditolak') {
                                                    $badgeClass = 'danger';
                                                    $statusDisplay = 'Ditolak';
                                                }
                                                elseif($status == 'dicairkan') {
                                                    // Jika dicairkan tapi sisa > 0, tampilkan "Berjalan"
                                                    if($r['sisa_pinjaman'] > 0) {
                                                        $badgeClass = 'primary';
                                                        $statusDisplay = 'Berjalan';
                                                    } else {
                                                        $badgeClass = 'success';
                                                        $statusDisplay = 'Lunas';
                                                    }
                                                }
                                                elseif($status == 'lunas') {
                                                    $badgeClass = 'success';
                                                    $statusDisplay = 'Lunas';
                                                }
                                            ?>
                                            <span class="badge text-bg-<?= $badgeClass ?>"><?= $statusDisplay ?></span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">Belum ada riwayat pengajuan pinjaman.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kanan - Info Pinjaman -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-dark">Informasi Pinjaman</h5>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Jenis Pinjaman Tersedia</h6>
                    <ul class="list-group mb-4">
                        <?php while($jp = mysqli_fetch_assoc($qJenisPinjaman)): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-start border-0 px-0 mb-2">
                            <div class="ms-2 me-auto">
                                <div class="fw-bold"><?= htmlspecialchars($jp['nama_jenis']) ?></div>
                                <small class="text-muted">Tenor maks: <?= $jp['tenor_max'] ?> bulan | Limit: <?= formatRupiah($jp['max_pinjaman']) ?></small>
                            </div>
                            <span class="badge text-bg-info text-white rounded-pill">Bunga <?= (float)$jp['bunga'] ?>%</span>
                        </li>
                        <?php endwhile; ?>
                    </ul>

                    <h6 class="fw-bold mb-3">Tips Pinjaman</h6>
                    <div class="alert alert-primary border-0 rounded-4" role="alert">
                        <i class="fa-solid fa-lightbulb text-warning mb-2 fs-4"></i>
                        <ul class="mb-0 ps-3 small text-primary-emphasis">
                            <li>Pastikan kemampuan membayar cicilan tepat waktu</li>
                            <li>Gunakan pinjaman untuk kebutuhan produktif</li>
                            <li>Hindari keterlambatan agar tidak terkena denda</li>
                            <li>Periksa kembali nominal dan tenor sebelum mengajukan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>
