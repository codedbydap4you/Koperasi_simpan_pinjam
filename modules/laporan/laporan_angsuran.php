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
$filter_jenis = isset($_GET['id_jenis_pinjaman']) ? $_GET['id_jenis_pinjaman'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Build Query
$where = "WHERE 1=1";
if ($tgl_awal != '' && $tgl_akhir != '') {
    $where .= " AND (angs.jatuh_tempo BETWEEN '" . mysqli_real_escape_string($koneksi, $tgl_awal) . "' AND '" . mysqli_real_escape_string($koneksi, $tgl_akhir) . "')";
}
if ($filter_anggota != '') {
    $where .= " AND p.id_anggota = '" . mysqli_real_escape_string($koneksi, $filter_anggota) . "'";
}
if ($filter_jenis != '') {
    $where .= " AND p.id_jenis_pinjaman = '" . mysqli_real_escape_string($koneksi, $filter_jenis) . "'";
}
if ($filter_status != '') {
    $where .= " AND angs.status_bayar = '" . mysqli_real_escape_string($koneksi, $filter_status) . "'";
}

// Update status keterlambatan dinamis sebelum diload (seperti di modul denda)
$hari_ini = date('Y-m-d');
mysqli_query($koneksi, "UPDATE angsuran SET 
    status_bayar = 'terlambat',
    hari_telat = DATEDIFF('$hari_ini', jatuh_tempo)
    WHERE jatuh_tempo < '$hari_ini' AND status_bayar = 'belum_bayar'
");

// MAIN QUERY
$q_laporan = "
    SELECT 
        angs.*, 
        p.kode_pinjaman, 
        p.id_anggota as pinjaman_id_anggota,
        a.nama as nama_anggota, 
        a.id_anggota as kode_anggota,
        jp.nama_jenis 
    FROM angsuran angs
    JOIN pinjaman p ON angs.id_pinjaman = p.id
    LEFT JOIN anggota a ON a.id_anggota = CONCAT('A', LPAD(p.id_anggota, 3, '0'))
    LEFT JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id
    $where
    ORDER BY p.id DESC, angs.angsuran_ke ASC
";

$result = mysqli_query($koneksi, $q_laporan);

// Hitung Statistik
$stat_total_angsuran_rp = 0;
$stat_lunas = 0;
$stat_belum_bayar = 0;
$stat_terlambat = 0;
$total_keseluruhan = 0;

$data_tabel = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Hitung denda & total aktual
        $denda_aktual = floatval($row['denda']);
        if ($row['status_bayar'] == 'terlambat') {
            // Hitung denda berjalan: total * 1% * hari telat
            $denda_aktual = $row['total_angsuran'] * 0.01 * $row['hari_telat'];
        }
        
        $total_aktual = floatval($row['pokok']) + floatval($row['bunga']) + $denda_aktual;
        
        $row['calc_denda'] = $denda_aktual;
        $row['calc_total'] = $total_aktual;
        
        // Stats
        $stat_total_angsuran_rp += $total_aktual;
        $total_keseluruhan += $total_aktual;
        
        if ($row['status_bayar'] == 'lunas') $stat_lunas++;
        elseif ($row['status_bayar'] == 'belum_bayar') $stat_belum_bayar++;
        elseif ($row['status_bayar'] == 'terlambat') $stat_terlambat++;
        
        // Group by Pinjaman ID
        $id_pinjaman = $row['id_pinjaman'];
        if (!isset($data_tabel[$id_pinjaman])) {
            $data_tabel[$id_pinjaman] = [
                'kode_pinjaman' => $row['kode_pinjaman'],
                'kode_anggota' => $row['kode_anggota'],
                'nama_anggota' => $row['nama_anggota'],
                'nama_jenis' => $row['nama_jenis'],
                'total_angsuran_pinjaman' => 0,
                'angsuran' => []
            ];
        }
        
        $data_tabel[$id_pinjaman]['total_angsuran_pinjaman'] += $total_aktual;
        $data_tabel[$id_pinjaman]['angsuran'][] = $row;
    }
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
        <h4 class="mb-0">Laporan Angsuran Pinjaman</h4>

        <?php if ($role == 'admin'): ?>
        <div>
            <a href="cetak_angsuran.php?tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>&id_anggota=<?= $filter_anggota ?>&id_jenis_pinjaman=<?= $filter_jenis ?>&status=<?= $filter_status ?>" target="_blank" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill"></i> Cetak </a>
            <a href="export_angsuran.php?tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>&id_anggota=<?= $filter_anggota ?>&id_jenis_pinjaman=<?= $filter_jenis ?>&status=<?= $filter_status ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel-fill"></i> Excel</a>
        </div>
        <?php endif; ?>
    </div>
<?php if ($role == 'admin'): ?>
    <!-- STATISTIK KARTU -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Nilai Angsuran</div>
                            <div class="h5 mb-0 fw-bold text-dark">Rp <?= number_format($stat_total_angsuran_rp, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto"><i class="bi bi-cash-stack fs-2 text-muted"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Angsuran Lunas</div>
                            <div class="h5 mb-0 fw-bold text-dark"><?= number_format($stat_lunas) ?> Transaksi</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-check-circle-fill fs-2 text-muted"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Belum Bayar</div>
                            <div class="h5 mb-0 fw-bold text-dark"><?= number_format($stat_belum_bayar) ?> Transaksi</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-hourglass-split fs-2 text-muted"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 border-start border-danger border-4 h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">Telat Bayar</div>
                            <div class="h5 mb-0 fw-bold text-dark"><?= number_format($stat_terlambat) ?> Transaksi</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-exclamation-triangle-fill fs-2 text-muted"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php if ($role == 'admin'): ?>
    <!-- FILTER CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row gx-2 gy-2 align-items-center">
                <div class="col-sm-2">
                    <label class="form-label text-xs fw-bold mb-1">Dari Tanggal</label>
                    <input type="date" class="form-control" name="tgl_awal" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-sm-2">
                    <label class="form-label text-xs fw-bold mb-1">Sampai Tanggal</label>
                    <input type="date" class="form-control" name="tgl_akhir" value="<?= $tgl_akhir ?>">
                </div>

                <div class="col-sm-2">
                    <label class="form-label text-xs fw-bold mb-1">Anggota</label>
                    <select class="form-select" name="id_anggota">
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
                <div class="col-sm-2">
                    <label class="form-label text-xs fw-bold mb-1">Jenis Pinjaman</label>
                    <select class="form-select" name="id_jenis_pinjaman">
                        <option value="">Semua Jenis</option>
                        <?php
                        $q_jenis = mysqli_query($koneksi, "SELECT * FROM jenis_pinjaman ORDER BY nama_jenis ASC");
                        while($j = mysqli_fetch_assoc($q_jenis)){
                            $selected = ($filter_jenis == $j['id']) ? 'selected' : '';
                            echo "<option value='{$j['id']}' {$selected}>{$j['nama_jenis']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-sm-2">
                    <label class="form-label text-xs fw-bold mb-1">Status</label>
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        <option value="belum_bayar" <?= $filter_status == 'belum_bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                        <option value="terlambat" <?= $filter_status == 'terlambat' ? 'selected' : '' ?>>Terlambat</option>
                        <option value="lunas" <?= $filter_status == 'lunas' ? 'selected' : '' ?>>Lunas</option>
                    </select>
                </div>
                <div class="col-sm-2 d-flex align-items-end mt-4">
                    <button type="submit" class="btn btn-primary w-100 me-1"><i class="bi bi-funnel-fill"></i> Filter</button>
                    <a href="laporan_angsuran.php" class="btn btn-secondary w-100"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- HEADER DATA ANGSURAN -->
    <?php if($tgl_awal != '' && $tgl_akhir != ''): ?>
        <h5 class="mb-3 text-secondary border-bottom pb-2">
            Data Angsuran (<?= date('d M Y', strtotime($tgl_awal)) ?> - <?= date('d M Y', strtotime($tgl_akhir)) ?>)
        </h5>
    <?php else: ?>
        <h5 class="mb-3 text-secondary border-bottom pb-2">Data Keseluruhan Angsuran</h5>
    <?php endif; ?>

    <!-- DATA TABLE PER KELOMPOK -->
    <?php if (count($data_tabel) > 0): ?>
        <?php foreach ($data_tabel as $id_pinjaman => $group): ?>
            <div class="card shadow-sm mb-4 border-top border-success border-3">
                <div class="card-header bg-white">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <span class="text-muted text-xs d-block">Kode Pinjaman</span>
                            <span class="fw-bold"><?= htmlspecialchars($group['kode_pinjaman']) ?></span>
                        </div>
                        <div class="col-md-3">
                            <span class="text-muted text-xs d-block">Anggota</span>
                            <span class="fw-bold"><?= htmlspecialchars($group['kode_anggota'] ?? '-') ?> - <?= htmlspecialchars($group['nama_anggota'] ?? '-') ?></span>
                        </div>
                        <div class="col-md-3">
                            <span class="text-muted text-xs d-block">Jenis Pinjaman</span>
                            <span class="fw-bold"><?= htmlspecialchars($group['nama_jenis']) ?></span>
                        </div>
                        <div class="col-md-3 text-end">
                            <span class="text-muted text-xs d-block">Total Tagihan</span>
                            <span class="fw-bold text-primary fs-5">Rp <?= number_format($group['total_angsuran_pinjaman'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped  table-hover m-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Angsuran Ke</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Pokok</th>
                                    <th>Bunga</th>
                                    <th>Denda</th>
                                    <th>Total Tagihan</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Status</th>
                                    <th>Keterlambatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($group['angsuran'] as $angs): 
                                    $badge = 'text-bg-secondary';
                                    if ($angs['status_bayar'] == 'lunas') $badge = 'text-bg-success';
                                    elseif ($angs['status_bayar'] == 'belum_bayar') $badge = 'text-bg-warning';
                                    elseif ($angs['status_bayar'] == 'terlambat') $badge = 'text-bg-danger';

                                    $keterlambatan = '-';
                                    if ($angs['status_bayar'] == 'terlambat') {
                                        $keterlambatan = $angs['hari_telat'] . ' Hari';
                                    } elseif ($angs['status_bayar'] == 'lunas' && $angs['hari_telat'] > 0) {
                                        $keterlambatan = $angs['hari_telat'] . ' Hari'; // Histori telat
                                    }
                                ?>
                                <tr>
                                    <td class="text-center fw-bold"><?= $angs['angsuran_ke'] ?></td>
                                    <td><?= date('d-m-Y', strtotime($angs['jatuh_tempo'])) ?></td>
                                    <td>Rp <?= number_format($angs['pokok'], 0, ',', '.') ?></td>
                                    <td>Rp <?= number_format($angs['bunga'], 0, ',', '.') ?></td>
                                    <td class="<?= $angs['calc_denda'] > 0 ? 'text-danger fw-bold' : '' ?>">Rp <?= number_format($angs['calc_denda'], 0, ',', '.') ?></td>
                                    <td class="fw-bold">Rp <?= number_format($angs['calc_total'], 0, ',', '.') ?></td>
                                    <td><?= $angs['tanggal_bayar'] ? date('d-m-Y', strtotime($angs['tanggal_bayar'])) : '-' ?></td>
                                    <td><span class="badge <?= $badge ?>"><?= str_replace('_', ' ', strtoupper($angs['status_bayar'])) ?></span></td>
                                    <td>
                                        <?php if($keterlambatan != '-'): ?>
                                            <span class="text-danger fw-bold"><?= $keterlambatan ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if ($role == 'admin'): ?>
        <div class="alert alert-info border-0 shadow-sm mt-4 mb-0 text-center">
            <h5 class="mb-1 text-muted">Total Keseluruhan Nilai Angsuran (Sesuai Filter)</h5>
            <h3 class="fw-bold mb-0 text-primary">Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></h3>
        </div>
                <?php endif; ?>


    <?php else: ?>
        <div class="alert alert-warning text-center shadow-sm">
            <i class="bi bi-info-circle me-2"></i> Belum ada data angsuran yang sesuai dengan filter.
        </div>
    <?php endif; ?>

</div>

<?php include '../../includes/footer.php'; ?>
