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
$result_count = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota");
$row_count = mysqli_fetch_assoc($result_count);
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $limit);

// Fetch paginated data
$data = mysqli_query($koneksi, "SELECT * FROM anggota LIMIT $limit OFFSET $offset");
?>

<style>
       .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
    }
</style>

<h4 class="mb-3">Data Anggota</h4>

<div class="d-flex justify-content-between align-items-center mb-3">
    <?php if ($role == 'admin'): ?>
    <a href="tambah_anggota.php" class="btn btn-primary">+ Tambah Anggota</a>
    <?php else: ?>
    <div></div>
    <?php endif; ?>

    <!-- Search Input -->
    <input type="text" id="searchInput" class="form-control w-25" placeholder="Cari data...">
</div>

<table class="table table-sm table-bordered table-striped" id="tabelAnggota">
    <thead>
        <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Tempat/Tanggal Lahir</th>
        <th>J.K</th>
        <th>No HP</th>
        <th>Status</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>
    </thead>
    <tbody>
    <?php $no = $offset + 1; while($row = mysqli_fetch_assoc($data)): ?>
    <tr>
        <td><?= $row['id_anggota'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['alamat'] ?></td>
        <td><?= $row['tmp_lhr'] ?>, <?= $row['tgl_lhr'] ?></td>
        <td><?= $row['j_kel'] ?></td>
        <td><?= $row['no_tlp'] ?></td>
        <td><?= $row['status'] ?></td>
        <td><?= $row['ket'] ?></td>

        <td class="text-center">
            <a href="detail_anggota.php?id=<?= $row['id_anggota'] ?>" 
               class="bi bi-eye-fill btn btn-info btn-sm text-black" title="Detail">
            </a>

            <?php if ($role == 'admin'): ?>
            <a href="edit_anggota.php?id=<?= $row['id_anggota'] ?>" 
               class="bi bi-pencil-square btn btn-warning btn-sm" title="Edit">
            </a>
            <a href="hapus_anggota.php?id=<?= $row['id_anggota'] ?>" 
               class="bi bi-trash btn btn-danger btn-sm"
               onclick="return confirm('Hapus data?')" title="Hapus">
            </a>
            <?php endif; ?>
        </td>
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

<script>

document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tabelAnggota tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});


</script>

<?php include '../../includes/footer.php'; ?>