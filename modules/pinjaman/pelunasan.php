<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

// PROSES PELUNASAN DENGAN TRANSAKSI
if(isset($_POST['proses_pelunasan'])){
    $id_pinjaman = intval($_POST['id_pinjaman']);
    $total_dibayar = floatval($_POST['total_dibayar']);
    $sisa_pinjaman = floatval($_POST['sisa_pinjaman']);
    $total_denda = floatval($_POST['total_denda']);
    $tgl_pelunasan = date('Y-m-d H:i:s');
    $id_petugas = isset($_SESSION['username']) ? $_SESSION['username'] : 'Sistem';

    // Cek apakah pinjaman valid dan belum lunas
    $qCek = mysqli_query($koneksi, "SELECT status FROM pinjaman WHERE id = '$id_pinjaman'");
    $dCek = mysqli_fetch_assoc($qCek);
    if(!$dCek || $dCek['status'] == 'lunas' || $dCek['status'] == 'menunggu' || $dCek['status'] == 'disetujui'){
        echo "<script>alert('Gagal: Pinjaman tidak valid atau sudah lunas!'); window.location='pelunasan.php';</script>";
        exit;
    }

    // Mulai Transaksi
    mysqli_begin_transaction($koneksi);

    try {
        // 1. Update status semua angsuran yang belum bayar/terlambat menjadi lunas
        // Untuk angsuran yang sebelumnya 'belum_bayar', tidak ada denda.
        // Untuk yang 'terlambat', denda terhitung akan dimasukkan jika ingin akurat.
        // Tapi agar sederhana, kita lunas-kan semua dan catat nominalnya.
        $qUpdateAngsuran = "UPDATE angsuran SET 
                            status_bayar = 'lunas',
                            tanggal_bayar = '$tgl_pelunasan',
                            nominal_dibayar = total_angsuran
                            WHERE id_pinjaman = '$id_pinjaman' AND status_bayar != 'lunas'";
        if(!mysqli_query($koneksi, $qUpdateAngsuran)) throw new Exception(mysqli_error($koneksi));

        // 2. Insert tabel pelunasan
        $qInsertPelunasan = "INSERT INTO pelunasan (id_pinjaman, tanggal_pelunasan, total_dibayar, total_denda, sisa_pinjaman_sebelumnya, diproses_oleh) 
                             VALUES ('$id_pinjaman', '$tgl_pelunasan', '$total_dibayar', '$total_denda', '$sisa_pinjaman', '$id_petugas')";
        if(!mysqli_query($koneksi, $qInsertPelunasan)) throw new Exception(mysqli_error($koneksi));

        // 3. Update tabel pinjaman
        $qUpdatePinjaman = "UPDATE pinjaman SET 
                            sisa_pinjaman = 0,
                            status = 'lunas'
                            WHERE id = '$id_pinjaman'";
        if(!mysqli_query($koneksi, $qUpdatePinjaman)) throw new Exception(mysqli_error($koneksi));

        // Commit jika sukses semua
        mysqli_commit($koneksi);
        echo "<script>alert('Pelunasan berhasil diproses!'); window.location='pelunasan.php';</script>";
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($koneksi);
        echo "<script>alert('Terjadi kesalahan, transaksi dibatalkan: " . $e->getMessage() . "'); window.location='pelunasan.php';</script>";
    }
    exit;
}

// UPDATE OTOMATIS: Set angsuran lewat jatuh tempo menjadi 'terlambat' dan hitung hari_telat
$hari_ini = date('Y-m-d');
mysqli_query($koneksi, "UPDATE angsuran SET 
    status_bayar = 'terlambat',
    hari_telat = DATEDIFF('$hari_ini', jatuh_tempo)
    WHERE jatuh_tempo < '$hari_ini' AND status_bayar != 'lunas'
");

// STATISTIK KARTU
$qStat1 = mysqli_query($koneksi, "SELECT COUNT(*) as jml_berjalan, SUM(sisa_pinjaman) as sisa_total FROM pinjaman WHERE status = 'dicairkan'");
$stat1 = mysqli_fetch_assoc($qStat1);

$qStat2 = mysqli_query($koneksi, "SELECT COUNT(*) as jml_lunas FROM pinjaman WHERE status = 'lunas'");
$stat2 = mysqli_fetch_assoc($qStat2);

$qStat3 = mysqli_query($koneksi, "SELECT SUM(total_dibayar) as pelunasan_total FROM pelunasan");
$stat3 = mysqli_fetch_assoc($qStat3);

// Pagination variables
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Count total records
$result_count = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM pinjaman p 
    WHERE p.status = 'dicairkan'
");
$row_count = mysqli_fetch_assoc($result_count);
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $limit);

if ($page > $total_pages && $total_pages > 0) {
    $page = $total_pages;
}
$offset = ($page - 1) * $limit;

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="container-fluid">
    <h4 class="mb-4">Pelunasan Pinjaman Dini / Penuh</h4>

    <!-- STATISTIK KARTU -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Pinjaman Berjalan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($stat1['jml_berjalan'] ?? 0) ?> Pinjaman</div>
                        </div>
                        <div class="col-auto"><i class="fa fa-hand-holding-usd fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-left-success">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pinjaman Lunas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($stat2['jml_lunas'] ?? 0) ?> Pinjaman</div>
                        </div>
                        <div class="col-auto"><i class="fa fa-check-circle fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-left-info">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Dana Pelunasan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($stat3['pelunasan_total'] ?? 0, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto"><i class="fa fa-wallet fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-left-warning">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Sisa Piutang Berjalan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($stat1['sisa_total'] ?? 0, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto"><i class="fa fa-money-bill-wave fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>


       <style>
       .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
    }
</style>

    <!-- TABEL PINJAMAN -->
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pinjaman Untuk Dilunasi</h6>

                <!-- Search Input -->
                <input type="text" id="searchInput" class="form-control mb-3 w-25" placeholder="Cari data...">

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-sm" id="tabelPelunasan">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Pinjaman</th>
                            <th>Anggota</th>
                            <th>Total Pinjaman</th>
                            <th>Sudah Dibayar</th>
                            <th>Sisa Pokok+Bunga</th>
                            <th>Denda Berjalan</th>
                            <th>Status</th>
                            <?php if ($role == 'admin'): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $qPinjaman = mysqli_query($koneksi, "
                            SELECT p.*, a.nama as nama_anggota
                            FROM pinjaman p
                            LEFT JOIN anggota a ON a.id_anggota = p.id_anggota
                            WHERE p.status = 'dicairkan'
                            ORDER BY p.id DESC
                            LIMIT $limit OFFSET $offset
                        ");

                        while($row = mysqli_fetch_assoc($qPinjaman)):
                            $id_pinjaman = $row['id'];
                            
                            // Hitung Denda Berjalan
                            $qDenda = mysqli_query($koneksi, "SELECT SUM((total_angsuran * 0.01) * hari_telat) as total_denda FROM angsuran WHERE id_pinjaman = '$id_pinjaman' AND status_bayar = 'terlambat'");
                            $rDenda = mysqli_fetch_assoc($qDenda);
                            $total_denda = $rDenda['total_denda'] ?? 0;

                            $sudah_dibayar = $row['total_pinjaman'] - $row['sisa_pinjaman'];
                            $total_akhir_pelunasan = $row['sisa_pinjaman'] + $total_denda;

                            // Badge Status
                            $badge = '';
                            if($row['status'] == 'lunas') $badge = '<span class="badge text-bg-success">Lunas</span>';
                            else {
                                // Cek apakah ada yang terlambat
                                if($total_denda > 0) $badge = '<span class="badge text-bg-danger">Terlambat</span>';
                                else $badge = '<span class="badge text-bg-primary">Berjalan</span>';
                            }
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['kode_pinjaman']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_anggota'] ? $row['nama_anggota'] : 'ID '.$row['id_anggota']) ?></td>
                            <td>Rp <?= number_format($row['total_pinjaman'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($sudah_dibayar, 0, ',', '.') ?></td>
                            <td><strong>Rp <?= number_format($row['sisa_pinjaman'], 0, ',', '.') ?></strong></td>
                            <td class="<?= $total_denda > 0 ? 'text-danger fw-bold' : '' ?>">Rp <?= number_format($total_denda, 0, ',', '.') ?></td>
                            <td><?= $badge ?></td>

                            <?php if ($role == 'admin'): ?>
                            <td>
                                <?php if($row['status'] == 'dicairkan'): ?>
                                    <button title="Pelunasan" type="button" class="btn btn-sm btn-success bi bi-cash text-white" data-bs-toggle="modal" data-bs-target="#modalPelunasan<?= $id_pinjaman ?>">
                                        
                                    </button>

                                    <!-- MODAL PELUNASAN -->
                                    <div class="modal fade" id="modalPelunasan<?= $id_pinjaman ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title">Konfirmasi Pelunasan</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form method="post" action="">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id_pinjaman" value="<?= $id_pinjaman ?>">
                                                        <input type="hidden" name="sisa_pinjaman" value="<?= $row['sisa_pinjaman'] ?>">
                                                        <input type="hidden" name="total_denda" value="<?= $total_denda ?>">
                                                        <input type="hidden" name="total_dibayar" value="<?= $total_akhir_pelunasan ?>">

                                                        <p>Rincian pelunasan untuk peminjam <strong><?= htmlspecialchars($row['nama_anggota']) ?></strong> (<?= htmlspecialchars($row['kode_pinjaman']) ?>):</p>
                                                        
                                                        <ul class="list-group mb-3">
                                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                                Total Pinjaman (Awal)
                                                                <span>Rp <?= number_format($row['total_pinjaman'], 0, ',', '.') ?></span>
                                                            </li>
                                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                                Total Sudah Dibayar
                                                                <span>Rp <?= number_format($sudah_dibayar, 0, ',', '.') ?></span>
                                                            </li>
                                                            <li class="list-group-item d-flex justify-content-between align-items-center text-primary fw-bold">
                                                                Sisa Pinjaman
                                                                <span>Rp <?= number_format($row['sisa_pinjaman'], 0, ',', '.') ?></span>
                                                            </li>
                                                            <li class="list-group-item d-flex justify-content-between align-items-center text-danger">
                                                                Total Denda Berjalan
                                                                <span>Rp <?= number_format($total_denda, 0, ',', '.') ?></span>
                                                            </li>
                                                            <li class="list-group-item d-flex justify-content-between align-items-center bg-light fs-5 fw-bold mt-2">
                                                                Total Akhir Dibayar
                                                                <span class="text-success">Rp <?= number_format($total_akhir_pelunasan, 0, ',', '.') ?></span>
                                                            </li>
                                                        </ul>
                                                        <div class="alert alert-warning text-sm mb-0">
                                                            <i class="fa fa-info-circle"></i> Proses ini akan melunasi seluruh riwayat angsuran yang tersisa dan tidak dapat dibatalkan.
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" name="proses_pelunasan" class="btn btn-success">Proses Pelunasan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END MODAL -->
                                <?php else: ?>
                                    <button class="btn btn-sm btn-success bi bi-cash text-white" title="Sudah Lunas" disabled></button>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation example" class="mt-3">
                  <ul class="pagination justify-content-end">
                    <!-- Previous Link -->
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                      <a class="page-link" href="<?= ($page <= 1) ? '#' : '?page=' . ($page - 1) ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                      </a>
                    </li>
                    
                    <!-- Page Numbers -->
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                    
                    <!-- Next Link -->
                    <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                      <a class="page-link" href="<?= ($page >= $total_pages) ? '#' : '?page=' . ($page + 1) ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                      </a>
                    </li>
                  </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>

<style>
.border-left-primary { border-left: .25rem solid #4e73df!important; }
.border-left-success { border-left: .25rem solid #1cc88a!important; }
.border-left-warning { border-left: .25rem solid #f6c23e!important; }
.border-left-info { border-left: .25rem solid #36b9cc!important; }
.text-gray-300 { color: #dddfeb!important; }
.text-gray-800 { color: #5a5c69!important; }
</style>

<script>
    document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tabelPelunasan tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

<?php include '../../includes/footer.php'; ?>
