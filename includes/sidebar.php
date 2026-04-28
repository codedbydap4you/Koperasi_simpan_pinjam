

<!-- SIDEBAR -->
<div class="col-md-3 col-lg-2 d-md-block bg-white sidebar shadow-sm p-0" style="min-height: 100vh;">
    
    <div class="p-3 border-bottom">
        <h6 class="text-muted">MENU</h6>
    </div>

    <ul class="nav flex-column p-2">

        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>index.php">Dashboard</a>

        </li>
        
        <?php if ($role == 'admin' || $role == 'petugas'): ?>
        <li class="nav-item mt-2">
            <small class="text-muted px-2">MASTER DATA</small>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>modules/anggota/tampil_anggota.php">
                👤 Anggota
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>modules/petugas/tampil_petugas.php">
                🧑‍💼 Petugas
            </a>
        </li>
        <?php endif; ?>

        <li class="nav-item mt-3">
            <small class="text-muted px-2">TRANSAKSI</small>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>modules/simpanan/index.php">
                💰 Simpanan
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>modules/pinjaman/index.php">
                📄 Pinjaman
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>modules/angsuran/index.php">
                🧾 Angsuran
            </a>
        </li>

        <li class="nav-item mt-3">
            <small class="text-muted px-2">LAPORAN</small>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= BASE_URL ?>modules/laporan/index.php">
                📊 Laporan
            </a>
        </li>

        <li class="nav-item mt-4">
            <a class="nav-link text-danger" href="<?= BASE_URL ?>auth/logout.php">
                🚪 Keluar
            </a>
        </li>

    </ul>
</div>

<!-- CONTENT START -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">