<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

// Fungsi untuk validasi pembayaran angsuran urut
function validateAngsuranUrut($koneksi, $id_angsuran, $id_pinjaman) {
    // Ambil data angsuran yang akan dibayar
    $qAngsSekarang = mysqli_query($koneksi, "SELECT angsuran_ke FROM angsuran WHERE id_angsuran = '$id_angsuran'");
    $dataAngsSekarang = mysqli_fetch_assoc($qAngsSekarang);
    $angsuran_ke_sekarang = $dataAngsSekarang['angsuran_ke'];
    
    // Cek apakah ada angsuran sebelumnya yang belum lunas
    $qCekSebelumnya = mysqli_query($koneksi, "
        SELECT COUNT(*) as total_belum_lunas 
        FROM angsuran 
        WHERE id_pinjaman = '$id_pinjaman' 
        AND angsuran_ke < '$angsuran_ke_sekarang' 
        AND status_bayar != 'lunas'
    ");
    $dataCekSebelumnya = mysqli_fetch_assoc($qCekSebelumnya);
    
    if($dataCekSebelumnya['total_belum_lunas'] > 0) {
        return false; // Ada angsuran sebelumnya yang belum lunas
    }
    
    return true; // Boleh membayar
}

// Proses Pembayaran
if(isset($_POST['bayar_angsuran'])){
    $id_angsuran = intval($_POST['id_angsuran']);
    $id_pinjaman = intval($_POST['id_pinjaman']);
    $denda = floatval($_POST['denda']);
    $total_angsuran = floatval($_POST['total_angsuran']);
    
    // Validasi pembayaran urut
    if(!validateAngsuranUrut($koneksi, $id_angsuran, $id_pinjaman)) {
        $page_pjm = isset($_POST['page_pjm']) ? intval($_POST['page_pjm']) : 1;
        $page_angs = isset($_POST['page_angs']) ? intval($_POST['page_angs']) : 1;
        echo "<script>alert('Pembayaran WAJIB dilakukan secara urut! Silakan lunasi angsuran sebelumnya terlebih dahulu.'); window.location='angsuran.php?id_pinjaman=$id_pinjaman&page_pjm=$page_pjm&page_angs=$page_angs';</script>";
        exit;
    }
    
    $tgl_bayar = date('Y-m-d H:i:s');
    
    $nominal_dibayar = $total_angsuran + $denda;
    
    // Update angsuran
    $qUpdate = "UPDATE angsuran SET 
                status_bayar = 'lunas', 
                tanggal_bayar = '$tgl_bayar', 
                denda = '$denda',
                nominal_dibayar = '$nominal_dibayar'
                WHERE id_angsuran = '$id_angsuran'";
    mysqli_query($koneksi, $qUpdate);

    // Jika ada denda, insert ke riwayat denda
    if($denda > 0){
        $id_petugas = isset($_SESSION['username']) ? $_SESSION['username'] : 'Sistem';
        mysqli_query($koneksi, "INSERT INTO denda_pembayaran (id_angsuran, tanggal_bayar, total_denda, dibayar_oleh) 
            VALUES ('$id_angsuran', '$tgl_bayar', '$denda', '$id_petugas')");
    }
    
    // Kurangi sisa pinjaman berdasarkan nilai cicilan
    mysqli_query($koneksi, "UPDATE pinjaman SET sisa_pinjaman = sisa_pinjaman - $total_angsuran WHERE id = '$id_pinjaman'");
    
    // Cek apakah lunas semua
    $cekLunas = mysqli_query($koneksi, "SELECT sisa_pinjaman FROM pinjaman WHERE id = '$id_pinjaman'");
    $dLunas = mysqli_fetch_assoc($cekLunas);
    if($dLunas['sisa_pinjaman'] <= 0){
        mysqli_query($koneksi, "UPDATE pinjaman SET status = 'lunas' WHERE id = '$id_pinjaman'");
    }
    
    $page_pjm = isset($_POST['page_pjm']) ? intval($_POST['page_pjm']) : 1;
    $page_angs = isset($_POST['page_angs']) ? intval($_POST['page_angs']) : 1;
    
    echo "<script>alert('Pembayaran berhasil dicatat!'); window.location='angsuran.php?id_pinjaman=$id_pinjaman&page_pjm=$page_pjm&page_angs=$page_angs';</script>";
    exit;
}

// Cek denda harian saat page dimuat (Otomatis mengubah status yang terlewat jatuh tempo menjadi 'terlambat')
$hari_ini = date('Y-m-d');
mysqli_query($koneksi, "UPDATE angsuran SET 
    status_bayar = 'terlambat',
    hari_telat = DATEDIFF('$hari_ini', jatuh_tempo)
    WHERE jatuh_tempo < '$hari_ini' AND status_bayar != 'lunas'
");

include '../../includes/header.php';
include '../../includes/sidebar.php';

$id_pinjaman_aktif = isset($_GET['id_pinjaman']) ? intval($_GET['id_pinjaman']) : 0;

// Pagination variables for Pinjaman (Daftar Pinjaman Berjalan)
$limit_pjm = 10;
$page_pjm = isset($_GET['page_pjm']) ? (int)$_GET['page_pjm'] : 1;
if ($page_pjm < 1) $page_pjm = 1;

// Count total records for Pinjaman
$result_count_pjm = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM pinjaman p 
    WHERE p.status = 'dicairkan'
");
$row_count_pjm = mysqli_fetch_assoc($result_count_pjm);
$total_records_pjm = $row_count_pjm['total'];
$total_pages_pjm = ceil($total_records_pjm / $limit_pjm);

if ($page_pjm > $total_pages_pjm && $total_pages_pjm > 0) {
    $page_pjm = $total_pages_pjm;
}
$offset_pjm = ($page_pjm - 1) * $limit_pjm;

// Pagination variables for Angsuran (Detail Angsuran)
$limit_angs = 10;
$page_angs = isset($_GET['page_angs']) ? (int)$_GET['page_angs'] : 1;
if ($page_angs < 1) $page_angs = 1;

if ($id_pinjaman_aktif > 0) {
    // Count total records for Angsuran
    $result_count_angs = mysqli_query($koneksi, "
        SELECT COUNT(*) AS total 
        FROM angsuran 
        WHERE id_pinjaman = '$id_pinjaman_aktif'
    ");
    $row_count_angs = mysqli_fetch_assoc($result_count_angs);
    $total_records_angs = $row_count_angs['total'];
    $total_pages_angs = ceil($total_records_angs / $limit_angs);
    
    if ($page_angs > $total_pages_angs && $total_pages_angs > 0) {
        $page_angs = $total_pages_angs;
    }
    $offset_angs = ($page_angs - 1) * $limit_angs;
} else {
    $total_pages_angs = 0;
    $offset_angs = 0;
}
?>

<div class="container-fluid">
    <h4 class="mb-4">Pembayaran Angsuran Pinjaman</h4>

      <!-- Search Input -->
                <input type="text" id="searchInput" class="form-control mb-3 w-25" placeholder="Cari data...">

    <style>
       .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
    }
</style>

    <div class="row">
        <!-- BAGIAN KIRI: DAFTAR PINJAMAN AKTIF -->
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h6 class="m-0 font-weight-bold">Daftar Pinjaman Berjalan</h6>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-striped text-sm m-0" id="tabelAngsuran">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode / Anggota</th>
                                    <th>Sisa / Total</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $qList = mysqli_query($koneksi, "
                                    SELECT p.*, a.nama as nama_anggota 
                                    FROM pinjaman p 
                                    LEFT JOIN anggota a ON a.id_anggota = p.id_anggota
                                    WHERE p.status = 'dicairkan'
                                    ORDER BY p.status ASC, p.id DESC
                                    LIMIT $limit_pjm OFFSET $offset_pjm
                                ");
                                while($row = mysqli_fetch_assoc($qList)):
                                    $is_active = ($id_pinjaman_aktif == $row['id']) ? 'table-primary' : '';
                                ?>
                                <tr class="<?= $is_active ?>">
                                    <td>
                                        <strong><?= htmlspecialchars($row['kode_pinjaman'] ?? '') ?></strong><br>
                                        <small><?= htmlspecialchars(($row['nama_anggota'] ?? 'ID ' . ($row['id_anggota'] ?? ''))) ?></small><br>
                                        <?php if($row['status'] == 'lunas'): ?>
                                            <span class="badge text-bg-success">Lunas</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-info">Berjalan (<?= $row['tenor'] ?> Bln)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="text-muted">Total: Rp <?= number_format($row['total_pinjaman'],0,',','.') ?></small><br>
                                        <strong>Sisa: Rp <?= number_format($row['sisa_pinjaman'],0,',','.') ?></strong>
                                    </td>
                                    <td class="align-middle">
                                        <a href="?id_pinjaman=<?= $row['id'] ?>&page_pjm=<?= $page_pjm ?>" class="btn btn-sm btn-warning bi bi-pencil-square text-black"></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        
                        <?php if ($total_pages_pjm > 1): ?>
                        <nav aria-label="Page navigation example" class="mt-3 px-3">
                          <ul class="pagination pagination-sm justify-content-end">
                            <!-- Previous Link -->
                            <li class="page-item <?= ($page_pjm <= 1) ? 'disabled' : '' ?>">
                              <a class="page-link" href="<?= ($page_pjm <= 1) ? '#' : '?' . ($id_pinjaman_aktif > 0 ? 'id_pinjaman=' . $id_pinjaman_aktif . '&' : '') . 'page_pjm=' . ($page_pjm - 1) ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                              </a>
                            </li>
                            
                            <!-- Page Numbers -->
                            <?php for($i = 1; $i <= $total_pages_pjm; $i++): ?>
                            <li class="page-item <?= ($page_pjm == $i) ? 'active' : '' ?>">
                                <a class="page-link" href="?<?= ($id_pinjaman_aktif > 0 ? 'id_pinjaman=' . $id_pinjaman_aktif . '&' : '') ?>page_pjm=<?= $i ?>"><?= $i ?></a>
                            </li>
                            <?php endfor; ?>
                            
                            <!-- Next Link -->
                            <li class="page-item <?= ($page_pjm >= $total_pages_pjm) ? 'disabled' : '' ?>">
                              <a class="page-link" href="<?= ($page_pjm >= $total_pages_pjm) ? '#' : '?' . ($id_pinjaman_aktif > 0 ? 'id_pinjaman=' . $id_pinjaman_aktif . '&' : '') . 'page_pjm=' . ($page_pjm + 1) ?>" aria-label="Next">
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

        <!-- BAGIAN KANAN: DETAIL ANGSURAN -->
        <div class="col-md-7">
            <?php if($id_pinjaman_aktif > 0): 
                $qDetail = mysqli_query($koneksi, "SELECT p.*, a.nama as nama_anggota FROM pinjaman p LEFT JOIN anggota a ON a.id_anggota = p.id_anggota WHERE p.id = '$id_pinjaman_aktif'");
                $dPinjam = mysqli_fetch_assoc($qDetail);
            ?>
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Detail Angsuran: <?= htmlspecialchars($dPinjam['kode_pinjaman'] ?? '') ?> (<?= htmlspecialchars($dPinjam['nama_anggota'] ?? '') ?>)</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered text-sm m-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Ke-</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Angsuran</th>
                                    <th>Denda</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $qAngs = mysqli_query($koneksi, "SELECT * FROM angsuran WHERE id_pinjaman = '$id_pinjaman_aktif' ORDER BY angsuran_ke ASC LIMIT $limit_angs OFFSET $offset_angs");
                                while($angs = mysqli_fetch_assoc($qAngs)):
                                    // Hitung denda otomatis 1% per hari jika terlambat
                                    $denda_hitung = 0;
                                    if($angs['status_bayar'] == 'terlambat') {
                                        $denda_hitung = $angs['total_angsuran'] * 0.01 * $angs['hari_telat'];
                                    } elseif ($angs['status_bayar'] == 'lunas') {
                                        $denda_hitung = $angs['denda']; // ambil dari history DB
                                    }
                                ?>
                                <tr>
                                    <td><?= $angs['angsuran_ke'] ?></td>
                                    <td><?= date('d M Y', strtotime($angs['jatuh_tempo'])) ?></td>
                                    <td>
                                        <small class="text-muted">P: Rp<?= number_format($angs['pokok'],0,',','.') ?>, B: Rp<?= number_format($angs['bunga'],0,',','.') ?></small><br>
                                        <strong>Rp <?= number_format($angs['total_angsuran'], 0, ',', '.') ?></strong>
                                    </td>
                                    <td class="<?= $denda_hitung > 0 ? 'text-danger' : '' ?>">
                                        Rp <?= number_format($denda_hitung, 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        <?php if($angs['status_bayar'] == 'lunas'): ?>
                                            <span class="badge text-bg-success">Lunas</span><br>
                                            <small><?= date('d/m/y', strtotime($angs['tanggal_bayar'])) ?></small>
                                        <?php elseif($angs['status_bayar'] == 'terlambat'): ?>
                                            <span class="badge text-bg-danger">Terlambat</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-warning">Belum Bayar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                            // Cek apakah angsuran sebelumnya sudah lunas
                                            $qCekSebelumnya = mysqli_query($koneksi, "
                                                SELECT COUNT(*) as total_belum_lunas 
                                                FROM angsuran 
                                                WHERE id_pinjaman = '$id_pinjaman_aktif' 
                                                AND angsuran_ke < '{$angs['angsuran_ke']}' 
                                                AND status_bayar != 'lunas'
                                            ");
                                            $dataCekSebelumnya = mysqli_fetch_assoc($qCekSebelumnya);
                                            $boleh_bayar = ($dataCekSebelumnya['total_belum_lunas'] == 0 && $angs['status_bayar'] != 'lunas');
                                        ?>
                                        <?php if($angs['status_bayar'] != 'lunas'): ?>
                                            <?php if($boleh_bayar): ?>
                                            <form method="post" action="">
                                                <input type="hidden" name="id_angsuran" value="<?= $angs['id_angsuran'] ?>">
                                                <input type="hidden" name="id_pinjaman" value="<?= $id_pinjaman_aktif ?>">
                                                <input type="hidden" name="total_angsuran" value="<?= $angs['total_angsuran'] ?>">
                                                <input type="hidden" name="denda" value="<?= $denda_hitung ?>">
                                                <input type="hidden" name="page_pjm" value="<?= $page_pjm ?>">
                                                <input type="hidden" name="page_angs" value="<?= $page_angs ?>">
                                                <button type="submit" name="bayar_angsuran" class="btn btn-sm btn-success bi bi-cash text-white text-nowrap" onclick="return confirm('Proses pembayaran cicilan ke-<?= $angs['angsuran_ke'] ?> senilai Rp <?= number_format($angs['total_angsuran'] + $denda_hitung, 0, ',', '.') ?> ?')">
                                                </button>
                                            </form>
                                            <?php else: ?>
                                            <button class="btn btn-sm btn-secondary bi bi-cash text-white text-nowrap" disabled title="Angsuran sebelumnya belum lunas">
                                                
                                            </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        
                        <?php if ($total_pages_angs > 1): ?>
                        <nav aria-label="Page navigation example" class="mt-3 px-3">
                          <ul class="pagination pagination-sm justify-content-end">
                            <!-- Previous Link -->
                            <li class="page-item <?= ($page_angs <= 1) ? 'disabled' : '' ?>">
                              <a class="page-link" href="<?= ($page_angs <= 1) ? '#' : '?id_pinjaman=' . $id_pinjaman_aktif . '&page_pjm=' . $page_pjm . '&page_angs=' . ($page_angs - 1) ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                              </a>
                            </li>
                            
                            <!-- Page Numbers -->
                            <?php for($i = 1; $i <= $total_pages_angs; $i++): ?>
                            <li class="page-item <?= ($page_angs == $i) ? 'active' : '' ?>">
                                <a class="page-link" href="?id_pinjaman=<?= $id_pinjaman_aktif ?>&page_pjm=<?= $page_pjm ?>&page_angs=<?= $i ?>"><?= $i ?></a>
                            </li>
                            <?php endfor; ?>
                            
                            <!-- Next Link -->
                            <li class="page-item <?= ($page_angs >= $total_pages_angs) ? 'disabled' : '' ?>">
                              <a class="page-link" href="<?= ($page_angs >= $total_pages_angs) ? '#' : '?id_pinjaman=' . $id_pinjaman_aktif . '&page_pjm=' . $page_pjm . '&page_angs=' . ($page_angs + 1) ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                              </a>
                            </li>
                          </ul>
                        </nav>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="alert alert-info border-0 shadow-sm">
                Silakan pilih pinjaman di daftar sebelah kiri untuk melihat detail angsuran.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tabelAngsuran tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

<?php include '../../includes/footer.php'; ?>
