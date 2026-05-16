<?php
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

// ambil data + join
$data = mysqli_query($koneksi, "
    SELECT s.*, a.nama, j.nama_jenis 
    FROM simpanan s
    JOIN anggota a ON a.id_anggota = CONCAT('A', LPAD(s.anggota_id, 3, '0'))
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
               class="bi bi-pencil-square btn btn-warning btn-sm aksi-btn" title="Edit"></a>

        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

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