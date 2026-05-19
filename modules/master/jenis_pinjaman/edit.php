<?php
include '../../../config/koneksi.php';
include '../../../includes/header.php';
include '../../../includes/sidebar.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM jenis_pinjaman WHERE id='$id'"));

if(isset($_POST['update'])){
    mysqli_query($koneksi, "UPDATE jenis_pinjaman SET
        kode='$_POST[kode]',
        nama_jenis='$_POST[nama]',
        max_pinjaman='$_POST[max_pinjaman]',
        tenor_max='$_POST[tenor_max]',
        bunga='$_POST[bunga]',
        status='$_POST[status]'
        WHERE id='$id'
    ");

    echo "<script>location='index.php'</script>";
}
?>

<h4 class="mb-3">Edit Jenis Pinjaman</h4>

<form method="post">

    <div class="row">
        
        <!-- Kiri -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Kode</label>
                <input type="text" name="kode" value="<?= $data['kode'] ?>" class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Nama</label>
                <input type="text" name="nama" value="<?= $data['nama_jenis'] ?>" class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Bunga (%)</label>
                <input type="number" step="0.01" name="bunga" value="<?= $data['bunga'] ?>" class="form-control form-control-sm" required>
            </div>

        </div>

        <!-- Kanan -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Max Pinjaman</label>
                <input type="number" name="max_pinjaman" value="<?= $data['max_pinjaman'] ?>" class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Tenor Max (Bulan)</label>
                <input type="number" name="tenor_max" value="<?= $data['tenor_max'] ?>" class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Status</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="aktif" <?= $data['status']=='aktif'?'selected':'' ?>>Aktif</option>
                    <option value="nonaktif" <?= $data['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
                </select>
            </div>

        </div>

    </div>

    <br>

    <button type="submit" name="update" class="btn btn-primary btn-sm">Update</button>
    <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>

</form>

<?php include '../../../includes/footer.php'; ?>
