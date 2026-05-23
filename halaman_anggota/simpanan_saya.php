<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'anggota') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Ambil id_anggota format string & integer
$id_user = $_SESSION['id_user'] ?? '';
$qUser = mysqli_query($koneksi, "SELECT id_anggota FROM users WHERE id_user = '$id_user'");
$rUser = mysqli_fetch_assoc($qUser);
$id_ref = $_SESSION['id_ref'] ?? $rUser['id_anggota'] ?? null;
if (!$id_ref) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Data anggota tidak ditemukan pada user ini.</div></div>");
}
$id_anggota_int = intval(preg_replace('/[^0-9]/', '', (string)$id_ref));

// Fungsi Format Tanggal Indo
function formatTanggalIndo($tanggal) {
    if (empty($tanggal)) return '-';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $split = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

// 1. TOTAL SELURUH SIMPANAN
$qTotal = mysqli_query($koneksi, "
    SELECT 
        SUM(CASE WHEN tipe = 'setoran' THEN jumlah ELSE 0 END) - 
        SUM(CASE WHEN tipe = 'penarikan' THEN jumlah ELSE 0 END) as total_saldo,
        COUNT(id) as total_transaksi,
        MAX(tanggal) as update_terakhir
    FROM simpanan 
    WHERE anggota_id = '$id_anggota_int'
");
$rTotal = mysqli_fetch_assoc($qTotal);
$total_saldo = $rTotal['total_saldo'] ?? 0;
$total_transaksi = $rTotal['total_transaksi'] ?? 0;
$update_terakhir = $rTotal['update_terakhir'] ?? null;

// 2. SIMPANAN AKTIF (Jenis-jenis simpanan - HANYA YANG AKTIF/SALDO > 0)
$qJenis = mysqli_query($koneksi, "
    SELECT 
        js.nama_jenis,
        SUM(CASE WHEN s.tipe = 'setoran' THEN s.jumlah ELSE 0 END) - 
        SUM(CASE WHEN s.tipe = 'penarikan' THEN s.jumlah ELSE 0 END) as saldo,
        COUNT(s.id) as trx_count,
        MAX(s.tanggal) as last_trx
    FROM jenis_simpanan js
    LEFT JOIN simpanan s ON js.id = s.id_jenis_simpanan AND s.anggota_id = '$id_anggota_int'
    GROUP BY js.id, js.nama_jenis
    HAVING saldo > 0
    ORDER BY saldo DESC
");

// 3. RIWAYAT TRANSAKSI DENGAN RUNNING BALANCE
// Ambil semua transaksi secara ASCENDING untuk menghitung running balance per transaksi
$qRiwayatAsc = mysqli_query($koneksi, "
    SELECT s.*, js.nama_jenis
    FROM simpanan s
    JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
    WHERE s.anggota_id = '$id_anggota_int'
    ORDER BY s.tanggal ASC, s.id ASC
");

$running_balance = 0;
$history = [];
while($row = mysqli_fetch_assoc($qRiwayatAsc)) {
    if($row['tipe'] == 'setoran') {
        $running_balance += $row['jumlah'];
    } else {
        $running_balance -= $row['jumlah'];
    }
    $row['saldo_setelah'] = $running_balance;
    $history[] = $row;
}

// Balik array agar yang terbaru di atas
$history_desc = array_reverse($history);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .rounded-4 { border-radius: 1rem !important; }
    .bg-gradient-primary { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); }
    .bg-opacity-10 { --bs-bg-opacity: 0.1; }
    .card-hover:hover { transform: translateY(-3px); transition: 0.3s; box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }

     .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
    }
</style>

<div class="container-fluid py-4">
    
    <!-- 1. HEADER HALAMAN -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-dark fw-bold">Simpanan Saya</h3>
        <a href="cetak_buku_simpanan.php" class="btn btn-primary shadow-sm" target="_blank">
            <i class="fa fa-book me-1"></i> Cetak Buku Simpanan
        </a>
    </div>

    <!-- 2. CARD RINGKASAN TOTAL SIMPANAN -->
    <div class="card border-0 shadow-sm rounded-4 mb-3 bg-gradient-primary text-white overflow-hidden position-relative">
        <!-- Decoration -->
        <i class="fa fa-wallet position-absolute text-white" style="font-size: 7rem; right: -1rem; top: -1rem; opacity: 0.1; transform: rotate(-15deg);"></i>
        
        <div class="card-body p-3 position-relative z-1">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <p class="text-white-50 mb-0 small fw-semibold text-uppercase letter-spacing-1" style="font-size: 11px;">Total Simpanan</p>
                    <h3 class="fs-2 fw-bold text-white mb-0">Rp <?= number_format($total_saldo, 0, ',', '.') ?></h3>
                </div>
                <div class="col-md-4 text-md-end mt-2 mt-md-0 border-md-start border-white-50">
                    <div class="mb-1">
                        <span class="text-white-50 d-block" style="font-size: 11px;">Jumlah Transaksi</span>
                        <span class="fs-6 fw-semibold"><?= $total_transaksi ?> Transaksi</span>
                    </div>
                    <div>
                        <span class="text-white-50 d-block" style="font-size: 11px;">Terakhir Update</span>
                        <span class="small" style="font-size: 12px;"><?= $update_terakhir ? formatTanggalIndo($update_terakhir) : '-' ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. BAGIAN KONTEN BAWAH -->
    <div class="row">
        
        <!-- KIRI — SIMPANAN AKTIF -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-2 pb-1 px-3">
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 15px;"><i class="fa fa-piggy-bank text-primary me-2"></i> Simpanan Aktif</h6>
                </div>
                <div class="card-body p-2 pt-0 px-3">
                    <div class="list-group list-group-flush">
                        <?php while($js = mysqli_fetch_assoc($qJenis)): ?>
                            <div class="list-group-item px-0 py-2 border-bottom">
                                <div class="d-flex justify-content-between align-items-center mb-0">
                                    <div>
                                        <h6 class="fw-bold mb-0" style="font-size: 13px;"><?= htmlspecialchars($js['nama_jenis']) ?></h6>
                                        <small class="text-muted" style="font-size: 10px;"><?= $js['trx_count'] ?> trx</small>
                                    </div>
                                    <?php if($js['saldo'] > 0): ?>
                                        <span class="badge bg-success rounded-pill" style="font-size: 9px; padding: 4px 6px;">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill" style="font-size: 9px; padding: 4px 6px;">Tidak Aktif</span>
                                    <?php endif; ?>
                                </div>
                                <div class="fw-bold text-primary mt-1" style="font-size: 14px;">
                                    Rp <?= number_format($js['saldo'] ?? 0, 0, ',', '.') ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- KANAN — RIWAYAT TRANSAKSI SIMPANAN -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-3 pb-1 px-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="fa fa-history text-secondary me-2"></i> Riwayat Simpanan</h6>
                </div>
                <div class="card-body p-3 pt-2">
                    <?php if(count($history_desc) > 0): ?>
                    <div class="table-responsive">
                        <table id="tabelRiwayat" class="table table-striped table-hover table-sm align-middle w-100">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>Tanggal & Kode </th>
                                    <th>Jenis Simpanan</th>
                                    <th>Tipe</th>
                                    <th class="text-end">Nominal</th>
                                    <th class="text-end">Saldo Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($history_desc as $trx): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= formatTanggalIndo($trx['tanggal']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($trx['kode_transaksi']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($trx['nama_jenis']) ?></td>
                                    <td>
                                        <?php if($trx['tipe'] == 'setoran'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success px-2 py-1"><i class="fa fa-arrow-down me-1"></i> Setoran</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-2 py-1"><i class="fa fa-arrow-up me-1"></i> Penarikan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold <?= $trx['tipe'] == 'setoran' ? 'text-success' : 'text-danger' ?>">
                                        <?= $trx['tipe'] == 'setoran' ? '+' : '-' ?> Rp <?= number_format($trx['jumlah'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-end fw-bold text-primary">
                                        Rp <?= number_format($trx['saldo_setelah'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fa fa-folder-open text-muted mb-3" style="font-size: 3rem; opacity: 0.5;"></i>
                            <p class="text-muted fs-5 mb-0">Belum ada transaksi simpanan</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabelRiwayat').DataTable({
        "pageLength": 10,
        "ordering": false,
        "lengthChange": false,
        "info": true,
        "language": {
            "paginate": {
                "previous": "<span aria-hidden='true'>&laquo;</span>",
                "next": "<span aria-hidden='true'>&raquo;</span>"
            },
            "search": "Cari:",
            "info": "Menampilkan _START_ s/d _END_ dari _TOTAL_ transaksi",
            "infoEmpty": "Tidak ada data",
            "zeroRecords": "Tidak ditemukan data yang sesuai"
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
