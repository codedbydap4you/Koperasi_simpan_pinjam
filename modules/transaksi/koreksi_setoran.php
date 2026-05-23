<?php
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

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
    JOIN jenis_simpanan j ON s.id_jenis_simpanan = j.id
");
$row_count = mysqli_fetch_assoc($result_count);
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $limit);

// ambil data + join dengan limit dan offset
$data = mysqli_query($koneksi, "
    SELECT s.*, a.id_anggota, a.nama, j.nama_jenis 
    FROM simpanan s
    JOIN anggota a ON CAST(SUBSTRING(a.id_anggota, 2) AS UNSIGNED) = s.anggota_id
    JOIN jenis_simpanan j ON s.id_jenis_simpanan = j.id
    ORDER BY s.id DESC
    LIMIT $limit OFFSET $offset
");
?>

<style>
    .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
    }
    .aksi-btn {
        padding: 4px 6px;
        font-size: 12px;
    }
</style>

<h4 class="mb-3">Riwayat Transaksi Anggota</h4>

  <!-- Search Input -->
                <input type="text" id="searchInput" class="form-control mb-3 w-25" placeholder="Cari data...">

<div class="table-responsive">
<table class="table table-bordered table-striped table-sm" id="tabeltransaksi">
    <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Tanggal</th>
        <th>Anggota</th>
        <th>Jenis</th>
        <th>Tipe</th>
        <th>Jumlah</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>

    <?php $no = $offset + 1; while($row = mysqli_fetch_assoc($data)): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['kode_transaksi'] ?></td>
        <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['nama_jenis'] ?></td>
        <td>
        <span class="badge <?= $row['tipe']=='setoran' ? 'bg-success' : 'bg-danger' ?>">
            <?= $row['tipe'] ?>
        </span>
        </td>
        <td>Rp <?= number_format($row['jumlah']) ?></td>
        <td><?= substr($row['keterangan'],0,20) ?>...</td>

        <td class="text-center">

        <a href="../anggota/detail_anggota.php?id=<?= $row['id_anggota'] ?>"  
               class="bi bi-eye-fill btn btn-info btn-sm text-black" title="Detail Anggota">
            </a> <!-- row diambil dari join dengan tabel anggota -->
            <a href="edit_transaksi.php?id=<?= $row['id'] ?>" 
               class="bi bi-pencil-square btn btn-warning btn-sm aksi-btn" title="Edit"></a>

        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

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

<script>
    document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tabeltransaksi tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});

</script>

<?php include '../../includes/footer.php'; ?>