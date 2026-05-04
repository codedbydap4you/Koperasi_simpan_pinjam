<?php
include '../../../config/koneksi.php';
include '../../../includes/header.php';
include '../../../includes/sidebar.php';

if(isset($_POST['simpan'])){
    mysqli_query($koneksi, "INSERT INTO jenis_simpanan 
    (kode, nama_jenis, deskripsi, minimum, maksimum, bagi_hasil, status)
    VALUES (
        '$_POST[kode]',
        '$_POST[nama]',
        '$_POST[deskripsi]',
        '$_POST[minimum]',
        '$_POST[maksimum]',
        '$_POST[bagi_hasil]',
        '$_POST[status]'
    )");

    echo "<script>location='index.php'</script>";
}
?>

<h4 class="mb-3">Tambah Jenis Simpanan</h4>

<form method="post">

    <div class="row">
        
        <!-- Kiri -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Kode</label>
                <input type="text" name="kode" class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Minimum</label>
                <input type="number" name="minimum" class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Bagi Hasil (%)</label>
                <input type="number" step="0.01" name="bagi_hasil" class="form-control form-control-sm">
            </div>

        </div>

        <!-- Kanan -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Maksimum</label>
                <input type="number" name="maksimum" class="form-control form-control-sm">
            </div>

            <div class="mb-2">
                <label>Status</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

            <div class="mb-2">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control form-control-sm"></textarea>
            </div>

        </div>

    </div>

    <br>

    <button type="submit" name="simpan" class="btn btn-primary btn-sm">Simpan</button>
    <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>

</form>

<?php include '../../../includes/footer.php'; ?>