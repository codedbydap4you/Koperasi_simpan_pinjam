<?php
session_start();
// Cek login dan role
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

// Pagination variables
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Count total records
$result_count = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM pinjaman p 
    WHERE p.status IN ('disetujui')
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

<style>
       .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
    }
</style>

<div class="container-fluid">
    <h4 class="mb-4">Data Pinjaman Disetujui</h4>

        <!-- Search Input -->
                <input type="text" id="searchInput" class="form-control mb-3 w-25" placeholder="Cari data...">

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped table-hover text-sm" id="tabelpinjaman_disetujui">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Pinjaman</th>
                            <th>Anggota</th>
                            <th>Jenis Pinjaman</th>
                            <th>Nominal</th>
                            <th>Bunga</th>
                            <th>Tenor</th>
                            <th>Diajukan Oleh</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil seluruh pengajuan pinjaman yang SUDAH diproses
                        $q_persetujuan = mysqli_query($koneksi, "
                            SELECT p.*, a.nama as nama_anggota, jp.nama_jenis, pt.nama as nama_petugas
                            FROM pinjaman p 
                            LEFT JOIN anggota a ON a.id_anggota = p.id_anggota
                            LEFT JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id 
                            LEFT JOIN petugas_koperasi pt ON pt.id_petugas = p.id_petugas
                            WHERE p.status IN ('disetujui')
                            ORDER BY p.id DESC
                            LIMIT $limit OFFSET $offset
                        ");
                        
                        while($row = mysqli_fetch_assoc($q_persetujuan)):
                            $status_badge = 'text-bg-secondary';
                            $status_text = ucfirst($row['status'] ?? 'Unknown');
                            if ($row['status'] == 'disetujui' || $row['status'] == 'dicairkan') {
                                $status_badge = 'text-bg-success';
                                $status_text = ucfirst($row['status']);
                            } elseif ($row['status'] == 'ditolak') {
                                $status_badge = 'text-bg-danger';
                                $status_text = 'Ditolak';
                            }
                        ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($row['kode_pinjaman']) ?></strong><br>
                                <small class="text-muted">Tgl: <?= date('d-m-Y', strtotime($row['tanggal_pengajuan'])) ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['nama_anggota'] ? $row['nama_anggota'] : 'ID '.$row['id_anggota']) ?></td>
                            <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                            <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($row['bunga']) ?> </td>
                            <td><?= htmlspecialchars($row['tenor']) ?> Bln</td>
                            <td><?= htmlspecialchars($row['diajukan_oleh'] ? $row['diajukan_oleh'] : ($row['nama_petugas'] ? $row['nama_petugas'] : ($row['id_petugas'] ? 'ID '.$row['id_petugas'] : '-'))) ?></td>
                            <td><span class="badge <?= $status_badge ?>"><?= $status_text ?></span></td>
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

<script>
    document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tabelpinjaman_disetujui tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});

</script>

<?php include '../../includes/footer.php'; ?>
