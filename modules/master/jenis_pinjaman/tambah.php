<?php
include '../../../config/koneksi.php';
include '../../../includes/header.php';
include '../../../includes/sidebar.php';

if(isset($_POST['simpan'])){
    mysqli_query($koneksi, "INSERT INTO jenis_pinjaman 
    (kode, nama_jenis, max_pinjaman, tenor_max, bunga, status)
    VALUES (
        '$_POST[kode]',
        '$_POST[nama]',
        '$_POST[max_pinjaman]',
        '$_POST[tenor_max]',
        '$_POST[bunga]',
        '$_POST[status]'
    )");

    echo "<script>location='index.php'</script>";
}
?>

<h4 class="mb-3">Tambah Jenis Pinjaman</h4>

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
                <label>Bunga (%)</label>
                <input type="number" step="0.01" name="bunga" class="form-control form-control-sm" required>
            </div>

        </div>

        <!-- Kanan -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Max Pinjaman</label>
                <input type="number" name="max_pinjaman" class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Tenor Max (Bulan)</label>
                <input type="number" name="tenor_max" class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Status</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

        </div>

    </div>

    <br>

    <button type="submit" name="simpan" class="btn btn-primary btn-sm">Simpan</button>
    <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>

</form>

<?php include '../../../includes/footer.php'; ?>
