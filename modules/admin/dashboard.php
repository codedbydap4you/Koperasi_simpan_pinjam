<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}
if ($_SESSION['role'] == 'anggota') {
    header("Location: ../../halaman_anggota/simpanan_saya.php");
    exit;
}

include '../../config/koneksi.php';

$username = $_SESSION['username'] ?? 'Admin';

// 1. Total Anggota
$qAnggota = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM anggota");
$totalAnggota = mysqli_fetch_assoc($qAnggota)['total'];

// 2. Total Simpanan Rp (Setoran - Penarikan)
$qSimpanan = mysqli_query($koneksi, "SELECT 
    SUM(CASE WHEN tipe='setoran' THEN jumlah WHEN tipe='penarikan' THEN -jumlah ELSE 0 END) as total 
    FROM simpanan");
$totalSimpanan = mysqli_fetch_assoc($qSimpanan)['total'] ?? 0;

// 3. Pinjaman Berjalan Rp (Total sisa pinjaman dari pinjaman yang sedang berjalan/dicairkan)
$qPinjamanBerjalan = mysqli_query($koneksi, "SELECT SUM(sisa_pinjaman) as total FROM pinjaman WHERE status = 'dicairkan'");
$totalPinjamanBerjalan = mysqli_fetch_assoc($qPinjamanBerjalan)['total'] ?? 0;

// 4. Angsuran Bulan Ini Rp (Total nominal dibayar bulan ini)
$qAngsuranBulanIni = mysqli_query($koneksi, "SELECT SUM(nominal_dibayar) as total 
    FROM angsuran 
    WHERE status_bayar != 'belum_bayar' 
    AND MONTH(tanggal_bayar) = MONTH(CURRENT_DATE()) 
    AND YEAR(tanggal_bayar) = YEAR(CURRENT_DATE())");
$totalAngsuranBulanIni = mysqli_fetch_assoc($qAngsuranBulanIni)['total'] ?? 0;

// 5. Transaksi Bulan Ini Jml (Jumlah transaksi simpanan dan angsuran di bulan ini)
$qTransaksiSimpanan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM simpanan 
    WHERE MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())");
$qTransaksiAngsuran = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM angsuran 
    WHERE status_bayar != 'belum_bayar' 
    AND MONTH(tanggal_bayar) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_bayar) = YEAR(CURRENT_DATE())");
$jmlTransaksiBulanIni = mysqli_fetch_assoc($qTransaksiSimpanan)['total'] + mysqli_fetch_assoc($qTransaksiAngsuran)['total'];

// 6. Pinjaman Lunas Jml
$qPinjamanLunas = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pinjaman WHERE status = 'lunas'");
$jmlPinjamanLunas = mysqli_fetch_assoc($qPinjamanLunas)['total'];

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<style>
    .card.border-start {
        border-left-width: 4px !important;
    }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1 font-weight-bold text-gray-800">Hello, <?= htmlspecialchars($username) ?> 👋</h3>
            <p class="text-muted mb-0">Selamat datang di Dashboard Utama Koperasi</p>
        </div>
        <div class="text-right">
            <h6 class="mb-0 text-primary font-weight-bold" id="liveClock"></h6>
        </div>
    </div>

    <!-- Cards Row 1 -->
    <div class="row">
        <!-- Total Anggota -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 border-start border-primary shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Anggota</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalAnggota ?> Orang</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-users fa-2x text-gray-300 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Simpanan -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 border-start border-success shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Simpanan (Net)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($totalSimpanan, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-wallet fa-2x text-gray-300 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pinjaman Berjalan -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 border-start border-warning shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pinjaman Berjalan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($totalPinjamanBerjalan, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-hand-holding-usd fa-2x text-gray-300 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cards Row 2 -->
    <div class="row">
        <!-- Angsuran Bulan Ini -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 border-start border-info shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Angsuran Bulan Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($totalAngsuranBulanIni, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-money-bill-wave fa-2x text-gray-300 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaksi Bulan Ini -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 border-start border-danger shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Transaksi Bulan Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlTransaksiBulanIni ?> Transaksi</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-exchange-alt fa-2x text-gray-300 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pinjaman Lunas -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 border-start border-secondary shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Pinjaman Lunas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlPinjamanLunas ?> Pinjaman</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-check-circle fa-2x text-gray-300 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric', 
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit' 
        };
        const formattedDate = now.toLocaleDateString('id-ID', options).replace(/\./g, ':');
        document.getElementById('liveClock').innerHTML = '<i class="fa fa-clock mr-1"></i> ' + formattedDate;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<?php include '../../includes/footer.php'; ?>
