<!-- SIDEBAR -->
<div class="col-md-3 col-lg-2 d-md-block bg-white sidebar shadow-sm p-0" style="min-height: 100vh;">
    
    <div class="p-3 border-bottom">
        <h6 class="text-muted">MENU</h6>
    </div>

    <ul class="nav flex-column p-2">

        <!-- DASHBOARD -->
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>index.php">Dashboard</a>
        </li>

        <!-- DATA ANGGOTA -->
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>modules/anggota/tampil_anggota.php">
                👤 Data Anggota
            </a>
        </li>

        <!-- MASTER DATA -->
        <li class="nav-item mt-3">
            <a class="nav-link text-dark" data-bs-toggle="collapse" href="#masterMenu">
                ⚙️ Master Data
            </a>
            <div class="collapse" id="masterMenu">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/jenis_simpanan/index.php">
                            Jenis Simpanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/jenis_pinjaman/index.php">
                            Jenis Pinjaman
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/petugas/tampil_petugas.php">
                            Data Petugas
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- TRANSAKSI -->
        <li class="nav-item mt-2">
            <a class="nav-link text-dark" data-bs-toggle="collapse" href="#transaksiMenu">
                💰 Transaksi
            </a>
            <div class="collapse" id="transaksiMenu">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/setoran/index.php">
                            Setoran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/penarikan/index.php">
                            Penarikan
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- PINJAMAN -->
        <li class="nav-item mt-2">
            <a class="nav-link text-dark" data-bs-toggle="collapse" href="#pinjamanMenu">
                📄 Pinjaman
            </a>
            <div class="collapse" id="pinjamanMenu">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/pinjaman/pengajuan.php">
                            Pengajuan Pinjaman
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/pinjaman/persetujuan.php">
                            Persetujuan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/pinjaman/pencairan.php">
                            Pencairan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/angsuran/index.php">
                            Pembayaran Angsuran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/denda/index.php">
                            Denda Keterlambatan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/pinjaman/pelunasan.php">
                            Pelunasan Pinjaman
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- LAPORAN -->
        <li class="nav-item mt-3">
            <a class="nav-link text-dark" data-bs-toggle="collapse" href="#laporanMenu">
                📊 Laporan
            </a>
            <div class="collapse" id="laporanMenu">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/laporan/simpanan.php">
                            Laporan Simpanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/laporan/pinjaman.php">
                            Laporan Pinjaman
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/laporan/angsuran.php">
                            Laporan Angsuran
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- PENGATURAN -->
        <li class="nav-item mt-3">
            <a class="nav-link text-dark" data-bs-toggle="collapse" href="#pengaturanMenu">
                ⚙️ Pengaturan
            </a>
            <div class="collapse" id="pengaturanMenu">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>modules/pengaturan/index.php">
                            Pengaturan Sistem
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- LOGOUT -->
        <li class="nav-item mt-4">
            <a class="nav-link text-danger" href="<?= BASE_URL ?>auth/logout.php">
                🚪 Logout
            </a>
        </li>

    </ul>
</div>

<!-- CONTENT START -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">