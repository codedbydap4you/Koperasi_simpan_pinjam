<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

// Filter Variables
$filter_anggota = isset($_GET['id_anggota']) ? $_GET['id_anggota'] : '';
$filter_jenis = isset($_GET['id_jenis_simpanan']) ? $_GET['id_jenis_simpanan'] : '';

// Build Query
$where = "WHERE 1=1";
if ($filter_anggota != '') {
    $where .= " AND s.anggota_id = '" . mysqli_real_escape_string($koneksi, $filter_anggota) . "'";
}
if ($filter_jenis != '') {
    $where .= " AND s.id_jenis_simpanan = '" . mysqli_real_escape_string($koneksi, $filter_jenis) . "'";
}

// GROUP BY query
$q_laporan = "
    SELECT 
        a.id_anggota as kode_anggota,
        a.nama,
        js.nama_jenis,
        SUM(IF(s.tipe='setoran', s.jumlah, 0)) - SUM(IF(s.tipe='penarikan', s.jumlah, 0)) AS saldo,
        MAX(s.created_at) as terakhir_update
    FROM simpanan s
    JOIN anggota a ON CAST(SUBSTRING(a.id_anggota, 2) AS UNSIGNED) = s.anggota_id
    JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
    $where
    GROUP BY s.anggota_id, s.id_jenis_simpanan
    HAVING saldo != 0
    ORDER BY a.nama ASC, js.nama_jenis ASC
";

// Pagination variables
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$result = mysqli_query($koneksi, $q_laporan);
$total_keseluruhan = 0;
$data_tabel = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $total_keseluruhan += $row['saldo'];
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
        <h4 class="mb-0">Laporan Simpanan Anggota</h4>
         <?php if ($role == 'admin'): ?>
        <div>
            <a href="cetak_simpanan.php?id_anggota=<?= $filter_anggota ?>&id_jenis_simpanan=<?= $filter_jenis ?>" target="_blank" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill"></i> Cetak</a>
            <a href="export_simpanan.php?id_anggota=<?= $filter_anggota ?>&id_jenis_simpanan=<?= $filter_jenis ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel-fill"></i> Excel</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- FILTER CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row gx-3 gy-2 align-items-center">
                <div class="col-sm-4">
                    <label class="visually-hidden" for="id_anggota">Anggota</label>
                    <select class="form-select" id="id_anggota" name="id_anggota">
                        <option value="">-- Semua Anggota --</option>
                        <?php
                        $q_anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama ASC");
                        while($a = mysqli_fetch_assoc($q_anggota)){
                            $val_id = intval(preg_replace('/[^0-9]/', '', $a['id_anggota']));
                            $selected = ($filter_anggota == $val_id) ? 'selected' : '';
                            echo "<option value='{$val_id}' {$selected}>{$a['id_anggota']} - {$a['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-sm-4">
                    <label class="visually-hidden" for="id_jenis_simpanan">Jenis Simpanan</label>
                    <select class="form-select" id="id_jenis_simpanan" name="id_jenis_simpanan">
                        <option value="">-- Semua Jenis Simpanan --</option>
                        <?php
                        $q_jenis = mysqli_query($koneksi, "SELECT * FROM jenis_simpanan ORDER BY nama_jenis ASC");
                        while($j = mysqli_fetch_assoc($q_jenis)){
                            $selected = ($filter_jenis == $j['id']) ? 'selected' : '';
                            echo "<option value='{$j['id']}' {$selected}>{$j['nama_jenis']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel-fill"></i> Filter</button>
                    <a href="laporan_transaksi.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
               
            </form>
        </div>
    </div>

    <!-- DATA TABLE -->
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID Anggota</th>
                            <th>Nama Anggota</th>
                            <th>Jenis Simpanan</th>
                            <th>Saldo</th>
                            <th>Terakhir Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($data_tabel) > 0): ?>
                            <?php foreach ($paginated_data as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['kode_anggota']) ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                                    <td>Rp <?= number_format($row['saldo'], 0, ',', '.') ?></td>
                                    <td><?= date('d-m-Y H:i:s', strtotime($row['terakhir_update'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data laporan</td>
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
            <?php if (count($data_tabel) > 0): ?>
                <div class="alert alert-info border-0 shadow-sm mt-4 mb-0 text-center">
                    <h5 class="mb-1">Total Simpanan Keseluruhan:</h5>
                    <h3 class="fw-bold mb-0 text-primary">Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></h3>
                </div>
            <?php endif; ?>
            <?php endif; ?>

</div>

<?php include '../../includes/footer.php'; ?>
