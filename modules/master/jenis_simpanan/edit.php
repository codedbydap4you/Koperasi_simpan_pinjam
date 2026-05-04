<?php
include '../../../config/koneksi.php';
include '../../../includes/header.php';
include '../../../includes/sidebar.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM jenis_simpanan WHERE id='$id'"));

if(isset($_POST['update'])){
    mysqli_query($koneksi, "UPDATE jenis_simpanan SET
        kode='$_POST[kode]',
        nama_jenis='$_POST[nama]',
        deskripsi='$_POST[deskripsi]',
        minimum='$_POST[minimum]',
        maksimum='$_POST[maksimum]',
        bagi_hasil='$_POST[bagi_hasil]',
        status='$_POST[status]'
        WHERE id='$id'
    ");

    echo "<script>location='index.php'</script>";
}
?>

<h4 class="mb-3">Edit Jenis Simpanan</h4>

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
                <label>Minimum</label>
                <input type="number" name="minimum" value="<?= $data['minimum'] ?>" class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Bagi Hasil (%)</label>
                <input type="number" step="0.01" name="bagi_hasil" value="<?= $data['bagi_hasil'] ?>" class="form-control form-control-sm">
            </div>

        </div>

        <!-- Kanan -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Maksimum</label>
                <input type="number" name="maksimum" value="<?= $data['maksimum'] ?>" class="form-control form-control-sm">
            </div>

            <div class="mb-2">
                <label>Status</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="aktif" <?= $data['status']=='aktif'?'selected':'' ?>>Aktif</option>
                    <option value="nonaktif" <?= $data['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
                </select>
            </div>

            <div class="mb-2">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control form-control-sm"><?= $data['deskripsi'] ?></textarea>
            </div>

        </div>

    </div>

    <br>

    <button type="submit" name="update" class="btn btn-primary btn-sm">Update</button>
    <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>

</form>

<?php include '../../../includes/footer.php'; ?>