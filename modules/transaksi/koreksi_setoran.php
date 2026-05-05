<?php
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

// ambil data + join
$data = mysqli_query($koneksi, "
    SELECT s.*, a.nama, j.nama_jenis 
    FROM simpanan s
    JOIN anggota a ON s.id_anggota = a.id_anggota
    JOIN jenis_simpanan j ON s.id_jenis_simpanan = j.id
    ORDER BY s.id DESC
");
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

<h4 class="mb-3">Data Simpanan Anggota</h4>

<a href="tambah.php" class="btn btn-primary btn-sm mb-3">+ Tambah</a>

<div class="table-responsive">
<table class="table table-bordered table-striped table-sm">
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

    <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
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
            <a href="edit_transaksi.php?id=<?= $row['id'] ?>" 
               class="btn btn-warning btn-sm aksi-btn" title="Edit">✏️</a>

            <a href="hapus_transaksi.php?id=<?= $row['id'] ?>" 
               class="btn btn-danger btn-sm aksi-btn"
               onclick="return confirm('Hapus data?')" 
               title="Hapus">🗑️</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<?php include '../../includes/footer.php'; ?>