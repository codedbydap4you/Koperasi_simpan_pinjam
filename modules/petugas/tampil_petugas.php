<?php
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

$data = mysqli_query($koneksi, "SELECT * FROM petugas_koperasi");
?>

<h4 class="mb-3">Data Petugas</h4>

<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Petugas</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>No</th>
        <th>ID</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>

    <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['id_petugas'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['alamat'] ?></td>
        <td><?= $row['no_tlp'] ?></td>
        <td><?= $row['ket'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id_petugas'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $row['id_petugas'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Hapus data?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../../includes/footer.php'; ?>