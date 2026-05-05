<?php
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

$data = mysqli_query($koneksi, "SELECT * FROM petugas_koperasi");
?>

<h4 class="mb-3">Data Petugas</h4>

<?php if ($role == 'admin'): ?>
    <a href="tambah_petugas.php" class="btn btn-primary mb-3">+ Tambah Petugas</a>
<?php endif; ?>

<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Tempat/Tanggal Lahir</th>
         <th>J.K</th>
        <th>No HP</th>
        <th>Status</th>
        <th>Keterangan</th>
        
        <?php if ($role == 'admin'): ?>
            <th>Aksi</th>
        <?php endif; ?>
    </tr>

    <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
    <tr>
        <td><?= $row['id_petugas'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['alamat'] ?></td>
        <td><?= $row['tmp_lhr'] ?>, <?= $row['tgl_lhr'] ?></td>
        <td><?= $row['j_kel'] ?></td>
        <td><?= $row['no_tlp'] ?></td>
        <td><?= $row['status'] ?></td>
        <td><?= $row['ket'] ?></td>

        <?php if ($role == 'admin'): ?>
        <td class="text-center">
            <a href="edit_petugas.php?id=<?= $row['id_petugas'] ?>" 
               class="bi bi-pencil-square btn btn-warning btn-sm" title="Edit">
            </a>
            <a href="hapus_petugas.php?id=<?= $row['id_petugas'] ?>" 
               class="bi bi-trash btn btn-danger btn-sm"
               onclick="return confirm('Hapus data?')" title="Hapus">
            </a>
        </td>
        <?php endif; ?>

    </tr>
    <?php endwhile; ?>
</table>

<?php include '../../includes/footer.php'; ?>