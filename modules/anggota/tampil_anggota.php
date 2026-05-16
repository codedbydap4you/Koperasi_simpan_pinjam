<?php
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

$data = mysqli_query($koneksi, "SELECT * FROM anggota");
?>

<h4 class="mb-3">Data Anggota</h4>

<?php if ($role == 'admin'): ?>
<a href="tambah_anggota.php" class="btn btn-primary mb-3">+ Tambah Anggota</a>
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
        <th>Aksi</th>
    </tr>

    <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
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
</table>

<?php include '../../includes/footer.php'; ?>