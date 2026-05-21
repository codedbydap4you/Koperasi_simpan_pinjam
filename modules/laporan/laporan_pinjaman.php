<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

// Filter Variables
$filter_anggota = isset($_GET['id_anggota']) ? $_GET['id_anggota'] : '';
$filter_jenis = isset($_GET['id_jenis_pinjaman']) ? $_GET['id_jenis_pinjaman'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Build Query
$where = "WHERE 1=1";
if ($filter_anggota != '') {
    $where .= " AND p.id_anggota = '" . mysqli_real_escape_string($koneksi, $filter_anggota) . "'";
}
if ($filter_jenis != '') {
    $where .= " AND p.id_jenis_pinjaman = '" . mysqli_real_escape_string($koneksi, $filter_jenis) . "'";
}
if ($filter_status != '') {
    $where .= " AND p.status = '" . mysqli_real_escape_string($koneksi, $filter_status) . "'";
}

// Pagination variables
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// MAIN QUERY
$q_laporan = "
    SELECT 
        p.*, 
        a.nama as nama_anggota, 
        jp.nama_jenis 
    FROM pinjaman p
    LEFT JOIN anggota a ON a.id_anggota = p.id_anggota
    LEFT JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id
    $where
    ORDER BY p.id DESC
";

$result = mysqli_query($koneksi, $q_laporan);

// Hitung Statistik
$stat_total_pinjaman = 0;
$stat_pinjaman_aktif = 0;
$stat_pinjaman_lunas = 0;
$stat_total_dibayar = 0;
$stat_total_sisa = 0;
$anggota_peminjam = [];

$data_tabel = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Data Perhitungan
        $jumlah_pinjaman = floatval($row['total_pinjaman'] ?? $row['jumlah']);
        $sisa_pokok = floatval($row['sisa_pinjaman'] ?? $jumlah_pinjaman);
        if ($row['status'] == 'lunas') {
            $sisa_pokok = 0;
        }
        $sudah_dibayar = $jumlah_pinjaman - $sisa_pokok;

        // Add to statistics if status is not ditolak/menunggu (or you can include all, but typically only active/approved are counted)
        if (in_array($row['status'], ['dicairkan', 'lunas'])) {
            $stat_total_pinjaman += $jumlah_pinjaman;
            $stat_total_dibayar += $sudah_dibayar;
            $stat_total_sisa += $sisa_pokok;
            $anggota_peminjam[] = $row['id_anggota'];
            
            if ($row['status'] == 'dicairkan') $stat_pinjaman_aktif++;
            if ($row['status'] == 'lunas') $stat_pinjaman_lunas++;
        }

        $row['calc_jumlah_pinjaman'] = $jumlah_pinjaman;
        $row['calc_sisa_pokok'] = $sisa_pokok;
        $row['calc_sudah_dibayar'] = $sudah_dibayar;
        
        $data_tabel[] = $row;
    }
}

$total_records = count($data_tabel);
$total_pages = ceil($total_records / $limit);
$paginated_data = array_slice($data_tabel, $offset, $limit);

// Function to build query URL with page parameter
function page_url($p) {
    $get = $_GET;
    $get['page'] = $p;
    return '?' . http_build_query($get);
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<style>
     .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Laporan Pinjaman Anggota</h4>
        <div>
            <a href="cetak_pinjaman.php?id_anggota=<?= $filter_anggota ?>&id_jenis_pinjaman=<?= $filter_jenis ?>&status=<?= $filter_status ?>" target="_blank" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill"></i> Cetak</a>
            <a href="export_pinjaman.php?id_anggota=<?= $filter_anggota ?>&id_jenis_pinjaman=<?= $filter_jenis ?>&status=<?= $filter_status ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel-fill"></i> Excel</a>
        </div>
    </div>

    <!-- STATISTIK KARTU -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Peminjam</div>
                            <div class="h5 mb-0 fw-bold text-dark"><?= count(array_unique($anggota_peminjam)) ?> Orang</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-people-fill fs-2 text-muted"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Pinjaman Aktif</div>
                            <div class="h5 mb-0 fw-bold text-dark"><?= number_format($stat_pinjaman_aktif) ?> Transaksi</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-hourglass-split fs-2 text-muted"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Pinjaman Lunas</div>
                            <div class="h5 mb-0 fw-bold text-dark"><?= number_format($stat_pinjaman_lunas) ?> Transaksi</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-check-circle-fill fs-2 text-muted"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Sudah Dibayar</div>
                            <div class="h5 mb-0 fw-bold text-dark">Rp <?= number_format($stat_total_dibayar, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto"><i class="bi bi-wallet2 fs-2 text-muted"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row gx-3 gy-2 align-items-center">
                <div class="col-sm-3">
                    <label class="visually-hidden" for="id_anggota">Anggota</label>
                    <select class="form-select" id="id_anggota" name="id_anggota">
                        <option value="">-- Semua Anggota --</option>
                        <?php
                        $q_anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama ASC");
                        while($a = mysqli_fetch_assoc($q_anggota)){
                            $selected = ($filter_anggota == $a['id_anggota']) ? 'selected' : '';
                            echo "<option value='{$a['id_anggota']}' {$selected}>{$a['id_anggota']} - {$a['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-sm-3">
                    <label class="visually-hidden" for="id_jenis_pinjaman">Jenis Pinjaman</label>
                    <select class="form-select" id="id_jenis_pinjaman" name="id_jenis_pinjaman">
                        <option value="">-- Semua Jenis Pinjaman --</option>
                        <?php
                        $q_jenis = mysqli_query($koneksi, "SELECT * FROM jenis_pinjaman ORDER BY nama_jenis ASC");
                        while($j = mysqli_fetch_assoc($q_jenis)){
                            $selected = ($filter_jenis == $j['id']) ? 'selected' : '';
                            echo "<option value='{$j['id']}' {$selected}>{$j['nama_jenis']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-sm-3">
                    <label class="visually-hidden" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">-- Semua Status --</option>
                        <option value="diajukan" <?= $filter_status == 'diajukan' ? 'selected' : '' ?>>Diajukan (Menunggu)</option>
                        <option value="disetujui" <?= $filter_status == 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                        <option value="ditolak" <?= $filter_status == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        <option value="dicairkan" <?= $filter_status == 'dicairkan' ? 'selected' : '' ?>>Dicairkan (Berjalan)</option>
                        <option value="lunas" <?= $filter_status == 'lunas' ? 'selected' : '' ?>>Lunas</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel-fill"></i> Filter</button>
                    <a href="laporan_pinjaman.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- DATA TABLE -->
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped table-hover text-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Pinjaman</th>
                            <th>Nama</th>
                            <th>Jenis Pinjaman</th>
                            <th>Jumlah Pinjaman</th>
                            <th>Sisa Pokok</th>
                            <th>Sudah Dibayar</th>
                            <th>Tenor</th>
                            <th>Bunga</th>
                            <th>Tanggal Cair</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($data_tabel) > 0): ?>
                            <?php foreach ($paginated_data as $row): 
                                // Badge Status Color
                                $badge = 'bg-secondary';
                                $status_text = $row['status'];
                                if ($status_text == 'menunggu' || $status_text == 'diajukan') { $badge = 'text-bg-warning'; $status_text = 'Diajukan'; }
                                elseif ($status_text == 'disetujui') $badge = 'text-bg-info';
                                elseif ($status_text == 'ditolak') $badge = 'text-bg-danger';
                                elseif ($status_text == 'dicairkan') $badge = 'text-bg-primary';
                                elseif ($status_text == 'lunas') $badge = 'text-bg-success';
                            ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($row['kode_pinjaman']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_anggota'] ?? 'ID '.$row['id_anggota']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                                    <td>Rp <?= number_format($row['calc_jumlah_pinjaman'], 0, ',', '.') ?></td>
                                    <td>Rp <?= number_format($row['calc_sisa_pokok'], 0, ',', '.') ?></td>
                                    <td class="text-success fw-bold">Rp <?= number_format($row['calc_sudah_dibayar'], 0, ',', '.') ?></td>
                                    <td><?= $row['tenor'] ?> Bln</td>
                                    <td><?= $row['bunga'] ?>%</td>
                                    <td><?= $row['tanggal_pencairan'] ? date('d-m-Y', strtotime($row['tanggal_pencairan'])) : '-' ?></td>
                                    <td><span class="badge <?= $badge ?>"><?= ucfirst($status_text) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-3">Belum ada data laporan pinjaman</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <nav aria-label="Page navigation example" class="mt-3">
              <ul class="pagination justify-content-end">
                <!-- Previous Link -->
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                  <a class="page-link" href="<?= ($page <= 1) ? '#' : page_url($page - 1) ?>" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                  </a>
                </li>
                
                <!-- Page Numbers -->
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                    <a class="page-link" href="<?= page_url($i) ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                
                <!-- Next Link -->
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                  <a class="page-link" href="<?= ($page >= $total_pages) ? '#' : page_url($page + 1) ?>" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                  </a>
                </li>
              </ul>
            </nav>
            <?php endif; ?>
            
            <?php if (count($data_tabel) > 0): ?>
                <div class="alert alert-info border-0 shadow-sm mt-4 mb-0 text-center">
                    <div class="row">
                        <div class="col-md-4">
                            <h6 class="mb-1 text-muted">Total Jumlah Pinjaman</h6>
                            <h4 class="fw-bold mb-0 text-dark">Rp <?= number_format($stat_total_pinjaman, 0, ',', '.') ?></h4>
                        </div>
                        <div class="col-md-4 border-start">
                            <h6 class="mb-1 text-muted">Total Sisa Pokok</h6>
                            <h4 class="fw-bold mb-0 text-danger">Rp <?= number_format($stat_total_sisa, 0, ',', '.') ?></h4>
                        </div>
                        <div class="col-md-4 border-start">
                            <h6 class="mb-1 text-muted">Total Sudah Dibayar</h6>
                            <h4 class="fw-bold mb-0 text-success">Rp <?= number_format($stat_total_dibayar, 0, ',', '.') ?></h4>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
