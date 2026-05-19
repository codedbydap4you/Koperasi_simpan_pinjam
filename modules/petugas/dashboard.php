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
// If admin tries to access this, we could allow it, but usually this is for petugas.

include '../../config/koneksi.php';

$username = $_SESSION['username'] ?? 'Petugas';

// 1. Total Anggota
$qAnggota = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM anggota");
$totalAnggota = mysqli_fetch_assoc($qAnggota)['total'];

// 2. Total Simpanan Hari Ini Rp (Hanya setoran hari ini)
$qSimpananHariIni = mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM simpanan WHERE tipe='setoran' AND DATE(tanggal) = CURRENT_DATE()");
$totalSimpananHariIni = mysqli_fetch_assoc($qSimpananHariIni)['total'] ?? 0;

// 3. Total Pinjaman Aktif (Jumlah Pinjaman yang sedang berjalan)
$qPinjamanAktif = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pinjaman WHERE status = 'dicairkan'");
$totalPinjamanAktif = mysqli_fetch_assoc($qPinjamanAktif)['total'];

// 4. Pengajuan Menunggu Acc (Jumlah pengajuan pinjaman dengan status menunggu atau diajukan)
$qMenungguAcc = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pinjaman WHERE status IN ('menunggu', 'diajukan')");
$jmlMenungguAcc = mysqli_fetch_assoc($qMenungguAcc)['total'];

// 5. Angsuran Jatuh Tempo Jml (Jumlah angsuran yang belum dibayar dan jatuh temponya lewat atau hari ini)
$qJatuhTempo = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM angsuran WHERE status_bayar = 'belum_bayar' AND jatuh_tempo <= CURRENT_DATE()");
$jmlJatuhTempo = mysqli_fetch_assoc($qJatuhTempo)['total'];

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
            <p class="text-muted mb-0">Selamat datang di Dashboard Petugas</p>
        </div>
        <div class="text-right">
            <h6 class="mb-0 text-primary font-weight-bold" id="liveClock"></h6>
        </div>
    </div>

    <!-- Cards Row -->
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

        <!-- Total Simpanan Hari Ini -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 border-start border-success shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Setoran Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($totalSimpananHariIni, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-hand-holding-usd fa-2x text-gray-300 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pinjaman Aktif -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 border-start border-info shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pinjaman Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalPinjamanAktif ?> Pinjaman</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-file-invoice-dollar fa-2x text-gray-300 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cards Row 2 -->
    <div class="row">
        <!-- Pengajuan Menunggu Acc -->
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-0 border-start border-warning shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pengajuan Menunggu Acc</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlMenungguAcc ?> Berkas</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-clock fa-2x text-gray-300 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Angsuran Jatuh Tempo -->
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-0 border-start border-danger shadow-sm h-100 py-2 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Angsuran Jatuh Tempo</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlJatuhTempo ?> Tagihan</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-exclamation-triangle fa-2x text-gray-300 opacity-50"></i>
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
