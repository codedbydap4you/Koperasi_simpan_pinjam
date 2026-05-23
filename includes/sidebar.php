<?php
// Deteksi path URL saat ini untuk menentukan dropdown mana yang harus terbuka
$currentUri = $_SERVER['REQUEST_URI'];

$openMaster    = (strpos($currentUri, '/master/')    !== false || strpos($currentUri, '/petugas/') !== false);
$openTransaksi = (strpos($currentUri, '/transaksi/')  !== false);
$openPinjaman  = (strpos($currentUri, '/pinjaman/')  !== false || strpos($currentUri, '/angsuran/') !== false);
$openLaporan   = (strpos($currentUri, '/laporan/')   !== false);
$openPengaturan= (strpos($currentUri, '/pengaturan/')!== false);  //disesuaikan dengan nama fodler jika ut dropdown
?>

<!-- SIDEBAR -->
<div class="col-md-3 col-lg-2 d-md-block bg-white sidebar shadow-sm p-0" style="min-height: 100vh;">

    <div class="p-3 border-bottom">
        <h6 class="text-muted fw-bold mb-0">MENU</h6>
    </div>
    <ul class="nav flex-column p-2">

        <?php if ($role == 'admin' || $role == 'petugas'): ?>
        <!-- Dashboard Admin--> 
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>index.php">
                🏠 Dashboard
            </a>
        </li>
        <?php endif; ?>

        <?php if ($role == 'admin' || $role == 'petugas'): ?>
        <!-- Data Anggota -->
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>modules/anggota/tampil_anggota.php">
                👤 Data Anggota
            </a>
        </li>
        <?php endif; ?>

        <?php if ($role == 'admin'): ?>
        <!-- Master Data Dropdown -->
        <li class="nav-item">
            <a class="nav-link text-dark d-flex justify-content-between align-items-center"
               data-bs-toggle="collapse" href="#menuMasterData" role="button"
               aria-expanded="<?= $openMaster ? 'true' : 'false' ?>"
               aria-controls="menuMasterData">
                <span>🗂️ Master Data</span>
                <span class="ms-auto">&#x25BE;</span>
            </a>
            <div class="collapse <?= $openMaster ? 'show' : '' ?>" id="menuMasterData">
                <ul class="nav flex-column ms-3 border-start ps-2">
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/master/jenis_simpanan/index.php">
                            💳 Jenis Simpanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/master/jenis_pinjaman/index.php">
                            📋 Jenis Pinjaman
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/petugas/tampil_petugas.php">
                            🧑‍💼 Data Petugas
                        </a>
                    </li>
                </ul>
            </div>
        </li>
        
        <?php endif; ?>

        <?php if ($role == 'admin' || $role == 'petugas'): ?>

        <!-- Transaksi Dropdown -->
        <li class="nav-item">
            <a class="nav-link text-dark d-flex justify-content-between align-items-center"
               data-bs-toggle="collapse" href="#menuTransaksi" role="button"
               aria-expanded="<?= $openTransaksi ? 'true' : 'false' ?>"
               aria-controls="menuTransaksi">
                <span>💰 Transaksi</span>
                <span class="ms-auto">&#x25BE;</span>
            </a>
            <div class="collapse <?= $openTransaksi ? 'show' : '' ?>" id="menuTransaksi">
                <ul class="nav flex-column ms-3 border-start ps-2">
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/transaksi/setoran.php">
                            ⬆️ Setoran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/transaksi/penarikan.php">
                            ⬇️ Penarikan
                        </a>
                    </li>
                       <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/transaksi/koreksi_setoran.php">
                            ⬇️ Koreksi Transaksi
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- Pinjaman Dropdown -->
        <li class="nav-item">
            <a class="nav-link text-dark d-flex justify-content-between align-items-center"
               data-bs-toggle="collapse" href="#menuPinjaman" role="button"
               aria-expanded="<?= $openPinjaman ? 'true' : 'false' ?>"
               aria-controls="menuPinjaman">
                <span>📄 Pinjaman</span>
                <span class="ms-auto">&#x25BE;</span>
            </a>
            <div class="collapse <?= $openPinjaman ? 'show' : '' ?>" id="menuPinjaman">
                <ul class="nav flex-column ms-3 border-start ps-2">
                   
                    <?php if ($role == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/pinjaman/persetujuan_pengajuan_adm.php">
                            📝 Persetujuan Pengajuan
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if ($role == 'petugas'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/pinjaman/pengajuan.php">
                            📝 Pengajuan
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/pinjaman/persetujuan.php">
                            ✅ Data Disetujui
                        </a>
                    </li>
                    
                    <?php if ($role == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/pinjaman/pencairan.php">
                            💵 Pencairan
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/pinjaman/angsuran.php">
                            🧾 Pembayaran Angsuran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/pinjaman/denda.php">
                            ⚠️ Denda Keterlambatan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/pinjaman/pelunasan.php">
                            🏁 Pelunasan Pinjaman
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- Laporan Dropdown -->
        <li class="nav-item">
            <a class="nav-link text-dark d-flex justify-content-between align-items-center"
               data-bs-toggle="collapse" href="#menuLaporan" role="button"
               aria-expanded="<?= $openLaporan ? 'true' : 'false' ?>"
               aria-controls="menuLaporan">
                <span>📊 Laporan</span>
                <span class="ms-auto">&#x25BE;</span>
            </a>
            <div class="collapse <?= $openLaporan ? 'show' : '' ?>" id="menuLaporan">
                <ul class="nav flex-column ms-3 border-start ps-2">
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/laporan/laporan_simpanan.php">
                            📑 Lap. Simpanan
                        </a>
                    </li>

                    <?php if ($role == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/laporan/laporan_pinjaman.php">
                            📑 Lap. Pinjaman
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/laporan/laporan_angsuran.php">
                            📑 Lap. Angsuran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/laporan/laporan_transaksi.php">
                            📑 Lap. Transaksi
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- Pengaturan Dropdown -->
        <li class="nav-item">
            <a class="nav-link text-dark d-flex justify-content-between align-items-center"
               data-bs-toggle="collapse" href="#menuPengaturan" role="button"
               aria-expanded="<?= $openPengaturan ? 'true' : 'false' ?>"
               aria-controls="menuPengaturan">
                <span>⚙️ Pengaturan</span>
                <span class="ms-auto">&#x25BE;</span>
            </a>
            <div class="collapse <?= $openPengaturan ? 'show' : '' ?>" id="menuPengaturan">
                <ul class="nav flex-column ms-3 border-start ps-2">
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>modules/pengaturan/profil.php">
                            👤 Profil
                        </a>
                    </li>
                    <?php if ($role == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-dark py-1" href="<?= BASE_URL ?>cleanup_orphaned_data.php">
                            🧹 Cleanup Data Orphaned
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>

        </li>

        <?php endif; ?>

        <!-- Sidebar Anggota -->
        <?php if ($role == 'anggota'): ?>
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>halaman_anggota/dashboard.php">
                🏠 Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>halaman_anggota/simpanan_saya.php">
                📄 Simpanan Saya
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>halaman_anggota/pinjaman_saya.php">
                🗄️ Pinjaman Saya
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>halaman_anggota/profil_saya.php">
                👤 Profil Saya
            </a>
        </li>
        
        <?php endif; ?>

        <!-- Logout -->
        <li class="nav-item mt-3">
            <a class="nav-link text-danger" href="<?= BASE_URL ?>auth/logout.php">
                🚪 Logout
            </a>
        </li>

    </ul>
</div>

<!-- CONTENT START -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">