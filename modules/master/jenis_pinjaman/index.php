<?php
include '../../../config/koneksi.php';
include '../../../includes/header.php';
include '../../../includes/sidebar.php';

$data = mysqli_query($koneksi, "SELECT * FROM jenis_pinjaman");
?>

<style>
    .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
        white-space: nowrap;
    }
    .aksi-btn {
        padding: 4px 6px;
        font-size: 12px;
    }
</style>

<h4 class="mb-3">Data Jenis Pinjaman</h4>

<a href="tambah.php" class="btn btn-primary btn-sm mb-3">+ Tambah</a>

<div class="table-responsive">
<table class="table table-bordered table-striped table-sm">
    <tr>
        <th>ID</th>
        <th>Kode</th>
        <th>Nama</th>
        <th>Max Pinjaman</th>
        <th>Tenor</th>
        <th>Bunga</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($data)): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td class="fw-bold"><?= $row['kode'] ?></td>
        <td><?= $row['nama_jenis'] ?></td>
        <td><?= number_format($row['max_pinjaman']) ?></td>
        <td><?= $row['tenor_max'] ?> bln</td>
        <td><?= $row['bunga'] ?>%</td>
        <td><?= $row['status'] ?></td>

        <td class="text-center">
            <a href="edit.php?id=<?= $row['id'] ?>" 
               class="bi bi-pencil-square btn btn-warning btn-sm aksi-btn" title="Edit">
            </a>

            <a href="hapus.php?id=<?= $row['id'] ?>" 
               class="bi bi-trash btn btn-danger btn-sm aksi-btn"
               onclick="return confirm('Hapus data?')" 
               title="Hapus">
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<?php include '../../../includes/footer.php'; ?>