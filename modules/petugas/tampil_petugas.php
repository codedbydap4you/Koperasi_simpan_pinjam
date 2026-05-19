<?php
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

$data = mysqli_query($koneksi, "SELECT * FROM petugas_koperasi");
?>

<style>
       .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
    }
</style>

<h4 class="mb-3">Data Petugas</h4>

<div class="d-flex justify-content-between align-items-center mb-3">
    <?php if ($role == 'admin'): ?>
        <a href="tambah_petugas.php" class="btn btn-primary">+ Tambah Petugas</a>
    <?php else: ?>
        <div></div>
    <?php endif; ?>

    <!-- Search Input -->
    <input type="text" id="searchInput" class="form-control w-25" placeholder="Cari data...">
</div>

<table class="table table-sm table-bordered table-striped" id="tabelPetugas">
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
        
        <?php if ($role == 'admin'): ?>
            <th>Aksi</th>
        <?php endif; ?>
    </tr>
    </thead>
    <tbody>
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
            <a href="detail_petugas.php?id=<?= $row['id_petugas'] ?>" 
               class="btn btn-info btn-sm" title="Detail">
                <i class="bi bi-eye text-white"></i>
            </a>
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
    </tbody>
</table>

<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tabelPetugas tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

<?php include '../../includes/footer.php'; ?>