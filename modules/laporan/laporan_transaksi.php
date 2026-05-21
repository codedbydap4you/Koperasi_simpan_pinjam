<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

// Filter Variables
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';
$filter_anggota = isset($_GET['id_anggota']) ? $_GET['id_anggota'] : '';
$filter_tipe = isset($_GET['tipe']) ? $_GET['tipe'] : '';

// Build Query
$where = "WHERE 1=1";
if ($tgl_awal != '' && $tgl_akhir != '') {
    $where .= " AND (s.tanggal BETWEEN '" . mysqli_real_escape_string($koneksi, $tgl_awal) . "' AND '" . mysqli_real_escape_string($koneksi, $tgl_akhir) . "')";
}
if ($filter_anggota != '') {
    $where .= " AND s.anggota_id = '" . mysqli_real_escape_string($koneksi, $filter_anggota) . "'";
}
if ($filter_tipe != '') {
    $where .= " AND s.tipe = '" . mysqli_real_escape_string($koneksi, $filter_tipe) . "'";
}

// Pagination variables
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Count total records
$result_count = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM simpanan s
    JOIN anggota a ON CAST(SUBSTRING(a.id_anggota, 2) AS UNSIGNED) = s.anggota_id
    JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
    $where
");
$row_count = mysqli_fetch_assoc($result_count);
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $limit);

// Stats query (across all pages matching the filters)
$q_stats = "
    SELECT 
        SUM(IF(s.tipe='setoran', s.jumlah, 0)) AS total_setoran,
        SUM(IF(s.tipe='penarikan', s.jumlah, 0)) AS total_penarikan
    FROM simpanan s
    JOIN anggota a ON CAST(SUBSTRING(a.id_anggota, 2) AS UNSIGNED) = s.anggota_id
    JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
    $where
";
$result_stats = mysqli_query($koneksi, $q_stats);
$row_stats = mysqli_fetch_assoc($result_stats);
$stat_total_setoran = floatval($row_stats['total_setoran'] ?? 0);
$stat_total_penarikan = floatval($row_stats['total_penarikan'] ?? 0);
$stat_selisih = $stat_total_setoran - $stat_total_penarikan;

// MAIN QUERY WITH LIMIT & OFFSET
$q_laporan = "
    SELECT 
        s.*,
        a.id_anggota as kode_anggota,
        a.nama as nama_anggota,
        js.nama_jenis,
        (SELECT SUM(IF(s2.tipe='setoran', s2.jumlah, -s2.jumlah)) 
         FROM simpanan s2 
         WHERE s2.anggota_id = s.anggota_id 
           AND s2.id_jenis_simpanan = s.id_jenis_simpanan 
           AND s2.id < s.id) AS saldo_sebelum
    FROM simpanan s
    JOIN anggota a ON CAST(SUBSTRING(a.id_anggota, 2) AS UNSIGNED) = s.anggota_id
    JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
    $where
    ORDER BY s.tanggal ASC, s.id ASC
    LIMIT $limit OFFSET $offset
";

$result = mysqli_query($koneksi, $q_laporan);

$data_tabel = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $saldo_sebelum = floatval($row['saldo_sebelum'] ?? 0);
        $jumlah = floatval($row['jumlah']);
        
        if ($row['tipe'] == 'setoran') {
            $saldo_setelah = $saldo_sebelum + $jumlah;
        } else {
            $saldo_setelah = $saldo_sebelum - $jumlah;
        }
        
        $row['calc_saldo_sebelum'] = $saldo_sebelum;
        $row['calc_saldo_setelah'] = $saldo_setelah;
        $data_tabel[] = $row;
    }
}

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
        <h4 class="mb-0">Laporan Transaksi Simpanan</h4>
        <?php if ($role == 'admin'): ?>
        <div>
            <a href="cetak_transaksi.php?tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>&id_anggota=<?= $filter_anggota ?>&tipe=<?= $filter_tipe ?>" target="_blank" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill"></i> Cetak PDF</a>
        </div>
        <?php endif; ?>
    </div>
      <?php if ($role == 'admin'): ?>
    <!-- FILTER CARD -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body bg-light rounded">
            <form method="GET" action="" class="row gx-2 gy-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label text-xs fw-bold mb-1">Dari Tanggal</label>
                    <input type="date" class="form-control form-control-sm" name="tgl_awal" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label text-xs fw-bold mb-1">Sampai Tanggal</label>
                    <input type="date" class="form-control form-control-sm" name="tgl_akhir" value="<?= $tgl_akhir ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label text-xs fw-bold mb-1">Anggota</label>
                    <select class="form-select form-select-sm" name="id_anggota">
                        <option value="">Semua Anggota</option>
                        <?php
                        $q_anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama ASC");
                        while($a = mysqli_fetch_assoc($q_anggota)){
                            $val_id = intval(preg_replace('/[^0-9]/', '', $a['id_anggota']));
                            $selected = ($filter_anggota == $val_id) ? 'selected' : '';
                            echo "<option value='{$val_id}' {$selected}>{$a['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-xs fw-bold mb-1">Jenis Transaksi</label>
                    <select class="form-select form-select-sm" name="tipe">
                        <option value="">Semua Transaksi</option>
                        <option value="setoran" <?= $filter_tipe == 'setoran' ? 'selected' : '' ?>>Setoran</option>
                        <option value="penarikan" <?= $filter_tipe == 'penarikan' ? 'selected' : '' ?>>Penarikan</option>
                    </select>
                </div>
                <div class="col-12 mt-3 text-end">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel-fill"></i> Filter</button>
                    <a href="laporan_transaksi.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- DATA TABLE -->
            <div class="table-responsive">
                <table class="table table-sm table-striped table-hover table-bordered text-sm m-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Anggota</th>
                            <th>Jenis Simpanan</th>
                            <th>Jenis Transaksi</th>
                            <th>Jumlah</th>
                            <th>Saldo Awal</th>
                            <th>Saldo Akhir</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($data_tabel) > 0): ?>
                            <?php foreach ($data_tabel as $row): 
                                $badge = $row['tipe'] == 'setoran' ? 'text-bg-success' : 'text-bg-danger';
                                $icon = $row['tipe'] == 'setoran' ? 'bi-arrow-down' : 'bi-arrow-up';
                            ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($row['kode_transaksi']) ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                                    <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                                    <td><span class="badge <?= $badge ?>"><i class="bi <?= $icon ?>"></i> <?= ucfirst($row['tipe']) ?></span></td>
                                    <td class="fw-bold">Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                                    <td>Rp <?= number_format($row['calc_saldo_sebelum'], 0, ',', '.') ?></td>
                                    <td class="text-success fw-bold">Rp <?= number_format($row['calc_saldo_setelah'], 0, ',', '.') ?></td>
                                    <td><small><?= htmlspecialchars($row['keterangan']) ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4"><i class="bi bi-info-circle me-1"></i> Belum ada data transaksi yang sesuai.</td>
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

    <?php if ($role == 'admin'): ?>
    <!-- SUMMARY FOOTER -->
    <?php if (count($data_tabel) > 0): ?>
        <div class="alert alert-info border-0 shadow-sm mt-4 mb-4 text-center">
            <div class="row">
                <div class="col-md-4">
                    <h6 class="mb-1 text-muted"><i class="bi bi-arrow-down-circle text-success me-1"></i> Total Setoran</h6>
                    <h4 class="fw-bold mb-0 text-success">Rp <?= number_format($stat_total_setoran, 0, ',', '.') ?></h4>
                </div>
                <div class="col-md-4 border-start">
                    <h6 class="mb-1 text-muted"><i class="bi bi-arrow-up-circle text-danger me-1"></i> Total Penarikan</h6>
                    <h4 class="fw-bold mb-0 text-danger">Rp <?= number_format($stat_total_penarikan, 0, ',', '.') ?></h4>
                </div>
                <div class="col-md-4 border-start">
                    <h6 class="mb-1 text-muted"><i class="bi bi-wallet2 text-primary me-1"></i> Selisih (Setoran - Penarikan)</h6>
                    <h4 class="fw-bold mb-0 text-primary">Rp <?= number_format($stat_selisih, 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <?php endif; ?>

</div>

<?php include '../../includes/footer.php'; ?>
