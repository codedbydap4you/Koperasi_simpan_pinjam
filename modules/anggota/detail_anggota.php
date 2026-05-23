<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

$id_anggota = isset($_GET['id']) ? $_GET['id'] : '';

if(empty($id_anggota)){
    echo "<script>alert('Pilih anggota terlebih dahulu!'); window.location='tampil_anggota.php';</script>";
    exit;
}

// AMBIL DATA ANGGOTA & USERS
$qAnggota = mysqli_query($koneksi, "
    SELECT a.*, u.username, u.role
    FROM anggota a
    LEFT JOIN users u ON a.id_anggota = u.id_anggota
    WHERE a.id_anggota = '$id_anggota'
");

if(mysqli_num_rows($qAnggota) == 0){
    echo "<script>alert('Data anggota tidak ditemukan!'); window.location='tampil_anggota.php';</script>";
    exit;
}

$anggota = mysqli_fetch_assoc($qAnggota);

// SIMPANAN SUMMARY
// a.id_anggota itu format A001. Sementara di transaksi/simpanan itu int 1.
// Cari nilai INT dari id_anggota
$id_anggota_int = intval(preg_replace('/[^0-9]/', '', $id_anggota));

// Total Simpanan
$qTotalSimpanan = mysqli_query($koneksi, "
    SELECT 
        SUM(CASE WHEN tipe = 'setoran' THEN jumlah ELSE 0 END) - 
        SUM(CASE WHEN tipe = 'penarikan' THEN jumlah ELSE 0 END) as total_simpanan
    FROM simpanan WHERE anggota_id = '$id_anggota_int'
");
$rTotalSimpanan = mysqli_fetch_assoc($qTotalSimpanan);
$total_simpanan = $rTotalSimpanan['total_simpanan'] ?? 0;

// Jenis Simpanan Aktif (HANYA YANG SALDO > 0)
$qJenisSimpanan = mysqli_query($koneksi, "
    SELECT 
        js.id,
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

// PINJAMAN SUMMARY
// id_anggota di tabel pinjaman adalah VARCHAR(10) format A001, A002, dst
$qPinjamanSum = mysqli_query($koneksi, "
    SELECT 
        COUNT(*) as total_kali_pinjam,
        SUM(CASE WHEN status = 'lunas' THEN 1 ELSE 0 END) as total_lunas,
        SUM(CASE WHEN status IN ('dicairkan', 'lunas') THEN total_pinjaman ELSE 0 END) as total_hutang,
        SUM(CASE WHEN status IN ('dicairkan', 'lunas') THEN sisa_pinjaman ELSE 0 END) as total_sisa
    FROM pinjaman WHERE id_anggota = '$id_anggota' AND status NOT IN ('menunggu', 'ditolak')
");
$pinjamanSum = mysqli_fetch_assoc($qPinjamanSum);
$total_pinjam = $pinjamanSum['total_hutang'] ?? 0;
$sisa_pinjam = $pinjamanSum['total_sisa'] ?? 0;
$sudah_dibayar = $total_pinjam - $sisa_pinjam;
$aktif_pinjam = ($pinjamanSum['total_kali_pinjam'] ?? 0) - ($pinjamanSum['total_lunas'] ?? 0);

// PAGINATION PINJAMAN AKTIF
$limit_pinjam = 6;
$page_pinjam = isset($_GET['page_pinjam']) ? (int)$_GET['page_pinjam'] : 1;
if ($page_pinjam < 1) $page_pinjam = 1;
$offset_pinjam = ($page_pinjam - 1) * $limit_pinjam;

// Count total pinjaman aktif (dicairkan)
$qCountPinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pinjaman WHERE id_anggota = '$id_anggota' AND status = 'dicairkan'");
$rCountPinjam = mysqli_fetch_assoc($qCountPinjam);
$total_pinjam_aktif = $rCountPinjam['total'] ?? 0;
$total_pages_pinjam = ceil($total_pinjam_aktif / $limit_pinjam);

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="container-fluid py-3">
    
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <h4 class="mb-0 text-gray-800">Dashboard Profil Anggota</h4>
        <div>
            <a href="tampil_anggota.php" class="btn btn-sm btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
            <button onclick="window.print()" class="btn btn-sm btn-info text-white"><i class="fa fa-print"></i> Cetak Profil</button>
            <?php if($_SESSION['role'] == 'admin'): ?>
            <a href="edit_anggota.php?id=<?= $id_anggota ?>" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i> Edit Data</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- ROW 1: PROFIL & INFO PRIBADI -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-5 mb-4 mb-md-0">
            <div class="card shadow-sm h-100 py-2">
                <div class="card-body text-center">
                    <?php if(!empty($anggota['foto']) && file_exists('../../uploads/'.$anggota['foto'])): ?>
                        <img class="img-profile rounded-circle mb-3 shadow" src="../../uploads/<?= $anggota['foto'] ?>" alt="Profile Picture" width="120" height="120" style="object-fit:cover;">
                    <?php else: ?>
                        <!-- Avatar Default -->
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow" style="width:120px; height:120px; font-size:48px;">
                            <i class="fa fa-user"></i>
                        </div>
                    <?php endif; ?>
                    <h5 class="font-weight-bold mb-1"><?= htmlspecialchars($anggota['nama']) ?></h5>
                    <p class="text-muted mb-2"><?= htmlspecialchars($id_anggota) ?></p>
                    
                    <?php if($anggota['status'] == 'aktif'): ?>
                        <span class="badge text-bg-success px-3 py-2 rounded-pill"><i class="fa fa-check-circle"></i> Aktif</span>
                    <?php else: ?>
                        <span class="badge text-bg-danger px-3 py-2 rounded-pill"><i class="fa fa-times-circle"></i> Nonaktif</span>
                    <?php endif; ?>
                    
                    <hr>
                    <div class="d-flex justify-content-between text-sm mt-3">
                        <span class="text-muted">Bergabung sejak:</span>
                        <span class="font-weight-bold text-dark"><?= !empty($anggota['tanggal_daftar']) ? date('d M Y', strtotime($anggota['tanggal_daftar'])) : '-' ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-8 col-md-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fa fa-id-card me-2"></i> Informasi Pribadi</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm m-0">
                        <tbody>
                            <tr>
                                <th width="30%" class="text-muted">Nama Lengkap</th>
                                <td width="5%">:</td>
                                <td><strong><?= htmlspecialchars($anggota['nama']) ?></strong></td>
                            </tr>
                            <tr>
                                <th class="text-muted">NIK</th>
                                <td>:</td>
                                <td><?= htmlspecialchars($anggota['nik'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Tempat, Tgl Lahir</th>
                                <td>:</td>
                                <td><?= htmlspecialchars($anggota['tempat_lahir'] ?? '-') ?>, <?= !empty($anggota['tanggal_lahir']) ? date('d M Y', strtotime($anggota['tanggal_lahir'])) : '-' ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Jenis Kelamin</th>
                                <td>:</td>
                                <td><?= ($anggota['j_kel'] == 'L') ? 'Laki-laki' : 'Perempuan' ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">No. Telepon / HP</th>
                                <td>:</td>
                                <td><?= htmlspecialchars($anggota['no_tlp']) ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Email</th>
                                <td>:</td>
                                <td><?= htmlspecialchars($anggota['email'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Pekerjaan</th>
                                <td>:</td>
                                <td><?= htmlspecialchars($anggota['pekerjaan'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Alamat Lengkap</th>
                                <td>:</td>
                                <td><?= nl2br(htmlspecialchars($anggota['alamat'])) ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Username (Sistem)</th>
                                <td>:</td>
                                <td><span class="badge text-bg-secondary"><?= htmlspecialchars($anggota['username'] ?? 'Belum ada') ?></span></td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <?php if(!empty($anggota['foto_ktp']) && file_exists('../../uploads/'.$anggota['foto_ktp'])): ?>
                    <hr>
                    <div class="mt-3">
                        <h6 class="font-weight-bold text-secondary mb-2"><i class="fa fa-id-card-o"></i> Dokumen KTP</h6>
                        <img src="../../uploads/<?= $anggota['foto_ktp'] ?>" alt="Foto KTP" class="img-fluid rounded border shadow-sm" style="max-height: 250px; object-fit: contain;">
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 2: SIMPANAN & TRANSAKSI -->
    <div class="row mb-4">
        <!-- KIRI: JENIS SIMPANAN AKTIF -->
        <div class="col-xl-6">
            <h6 class="font-weight-bold text-gray-800 mb-3"><i class="fa fa-piggy-bank me-2 text-success"></i> Jenis Simpanan Aktif</h6>
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body p-3">
                    <div class="list-group list-group-flush">
                        <?php 
                        $has_active = false;
                        while($js = mysqli_fetch_assoc($qJenisSimpanan)): 
                            $has_active = true;
                        ?>
                            <div class="list-group-item px-0 py-2 border-bottom">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div>
                                        <h6 class="font-weight-bold mb-0" style="font-size: 13px;"><?= htmlspecialchars($js['nama_jenis']) ?></h6>
                                        <small class="text-muted" style="font-size: 11px;"><?= $js['trx_count'] ?> transaksi</small>
                                    </div>
                                    <span class="badge bg-success text-white" style="font-size: 10px; padding: 3px 5px;">Aktif</span>
                                </div>
                                <div class="fw-bold text-primary" style="font-size: 14px;">
                                    Rp <?= number_format($js['saldo'] ?? 0, 0, ',', '.') ?>
                                </div>
                            </div>
                        <?php 
                        endwhile;
                        if(!$has_active):
                        ?>
                            <div class="text-center text-muted py-4">
                                <i class="fa fa-inbox" style="font-size: 2rem; opacity: 0.5;"></i>
                                <p class="mt-2 mb-0" style="font-size: 13px;">Tidak ada simpanan aktif</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- KANAN: 5 TRANSAKSI TERAKHIR -->
        <div class="col-xl-6">
            <h6 class="font-weight-bold text-gray-800 mb-3"><i class="fa fa-history me-2 text-secondary"></i> Riwayat 5 Transaksi Simpanan Terakhir</h6>
            <div class="card shadow-sm h-100">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover m-0 text-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kode / Jenis</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $qTrans = mysqli_query($koneksi, "
                                    SELECT s.*, js.nama_jenis
                                    FROM simpanan s
                                    LEFT JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
                                    WHERE s.anggota_id = '$id_anggota_int'
                                    ORDER BY s.id DESC LIMIT 5
                                ");
                                if(mysqli_num_rows($qTrans) > 0):
                                    while($trx = mysqli_fetch_assoc($qTrans)):
                                ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($trx['tanggal'])) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($trx['kode_transaksi']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($trx['nama_jenis']) ?></small>
                                    </td>
                                    <td>Rp <?= number_format($trx['jumlah'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php if($trx['tipe'] == 'setoran'): ?>
                                            <span class="badge text-bg-success"><i class="fa fa-arrow-down"></i> Setor</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-danger"><i class="fa fa-arrow-up"></i> Tarik</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile; 
                                else: 
                                ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada riwayat transaksi.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 3: PINJAMAN AKTIF & RINGKASAN PINJAMAN -->
    <div class="row">
            <h6 class="font-weight-bold text-gray-800 mt-4 mb-3"><i class="fa fa-hand-holding-usd me-2 text-primary"></i> Data Perkreditan (Pinjaman)</h6>

        <!-- KIRI: RINGKASAN PINJAMAN -->
        <div class="col-xl-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ringkasan Pinjaman</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="text-xs font-weight-bold text-muted text-uppercase mb-1">Total Hutang Keseluruhan (Historis)</div>
                        <div class="h5 font-weight-bold text-gray-800">Rp <?= number_format($total_pinjam, 0, ',', '.') ?></div>
                    </div>
                    <div class="mb-3">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Sudah Dibayar</div>
                        <div class="h5 font-weight-bold text-success">Rp <?= number_format($sudah_dibayar, 0, ',', '.') ?></div>
                    </div>
                    <div class="mb-3">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Sisa Piutang Saat Ini</div>
                        <div class="h5 font-weight-bold text-danger">Rp <?= number_format($sisa_pinjam, 0, ',', '.') ?></div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between text-sm">
                        <span class="text-muted">Status Kredit:</span>
                        <span class="font-weight-bold">
                            <span class="badge text-bg-primary"><?= $aktif_pinjam ?> Aktif</span> 
                            <span class="badge text-bg-success"><?= $pinjamanSum['total_lunas'] ?? 0 ?> Lunas</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- KANAN: PINJAMAN AKTIF LIST -->
        <div class="col-xl-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Pinjaman Aktif (Belum Lunas)</h6>
                    <?php if($_SESSION['role'] == 'petugas'): ?>
                    <a href="../pinjaman/pengajuan.php" class="btn btn-sm btn-outline-primary d-print-none"><i class="fa fa-plus"></i> Pinjaman Baru</a>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover m-0 text-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Pinjaman</th>
                                    <th>Jenis</th>
                                    <th>Tgl Cair</th>
                                    <th>Total Tagihan</th>
                                    <th>Sisa Piutang</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $qPinjamanList = mysqli_query($koneksi, "
                                    SELECT p.*, jp.nama_jenis
                                    FROM pinjaman p
                                    LEFT JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id
                                    WHERE p.id_anggota = '$id_anggota' AND p.status IN ('dicairkan')
                                    ORDER BY p.id DESC
                                    LIMIT $limit_pinjam OFFSET $offset_pinjam
                                ");
                                if(mysqli_num_rows($qPinjamanList) > 0):
                                    while($pl = mysqli_fetch_assoc($qPinjamanList)):
                                        // Cek denda
                                        $id_p = $pl['id'];
                                        $qTelat = mysqli_query($koneksi, "SELECT COUNT(*) as telat FROM angsuran WHERE id_pinjaman='$id_p' AND status_bayar='terlambat'");
                                        $rTelat = mysqli_fetch_assoc($qTelat);
                                        $is_telat = ($rTelat['telat'] > 0);
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($pl['kode_pinjaman']) ?></strong></td>
                                    <td><?= htmlspecialchars($pl['nama_jenis']) ?></td>
                                    <td><?= !empty($pl['tanggal_pencairan']) ? date('d/m/Y', strtotime($pl['tanggal_pencairan'])) : '-' ?></td>
                                    <td>Rp <?= number_format($pl['total_pinjaman'], 0, ',', '.') ?></td>
                                    <td class="text-danger font-weight-bold">Rp <?= number_format($pl['sisa_pinjaman'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php if($is_telat): ?>
                                            <span class="badge text-bg-danger">Terlambat</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-primary">Berjalan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="../pinjaman/angsuran.php?id_pinjaman=<?= $pl['id'] ?>" class="btn bi bi-cash btn-sm btn-info text-white" title="Bayar Angsuran"></a>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada pinjaman yang sedang berjalan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- PAGINATION PINJAMAN -->
                    <?php if ($total_pages_pinjam > 1): ?>
                    <nav aria-label="Pagination pinjaman" class="d-flex justify-content-end p-3 border-top">
                        <ul class="pagination pagination-sm mb-0">
                            <!-- Previous Link -->
                            <li class="page-item <?= ($page_pinjam <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= ($page_pinjam <= 1) ? '#' : '?page_pinjam=' . ($page_pinjam - 1) ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            
                            <!-- Page Numbers -->
                            <?php for($i = 1; $i <= $total_pages_pinjam; $i++): ?>
                            <li class="page-item <?= ($page_pinjam == $i) ? 'active' : '' ?>">
                                <a class="page-link" href="?page_pinjam=<?= $i ?>"><?= $i ?></a>
                            </li>
                            <?php endfor; ?>
                            
                            <!-- Next Link -->
                            <li class="page-item <?= ($page_pinjam >= $total_pages_pinjam) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= ($page_pinjam >= $total_pages_pinjam) ? '#' : '?page_pinjam=' . ($page_pinjam + 1) ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Utilities for Borders */
.border-left-primary { border-left: .25rem solid #4e73df!important; }
.border-left-success { border-left: .25rem solid #1cc88a!important; }
.border-left-info { border-left: .25rem solid #36b9cc!important; }
.border-left-warning { border-left: .25rem solid #f6c23e!important; }
.text-gray-800 { color: #5a5c69!important; }

/* Print Styles */
@media print {
    .d-print-none { display: none !important; }
    body { background-color: white !important; }
    .card { border: 1px solid #ddd !important; box-shadow: none !important; }
    .sidebar, .navbar { display: none !important; }
    .container-fluid { width: 100% !important; max-width: 100% !important; padding: 0 !important; }
    main { margin-left: 0 !important; padding: 0 !important; }
}
</style>

<?php include '../../includes/footer.php'; ?>
