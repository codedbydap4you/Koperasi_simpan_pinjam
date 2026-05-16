<?php
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

// ambil id
$id = $_GET['id'];

// ambil data transaksi
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT * FROM simpanan WHERE id='$id'
"));

// ambil data dropdown
$anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
$jenis   = mysqli_query($koneksi, "SELECT * FROM jenis_simpanan WHERE status='aktif'");

// update
if(isset($_POST['update'])){
    $anggota_id_int = intval(preg_replace('/[^0-9]/', '', $_POST['id_anggota']));
    mysqli_query($koneksi, "UPDATE simpanan SET
        anggota_id='$anggota_id_int',
        id_jenis_simpanan='$_POST[id_jenis]',
        jumlah='$_POST[jumlah]',
        keterangan='$_POST[keterangan]'
        WHERE id='$id'
    ");

    echo "<script>alert('Data berhasil diupdate');location='koreksi_setoran.php';</script>";
}
?>

<h4 class="mb-3">Edit Transaksi Simpanan</h4>

<form method="post">

    <!-- Kode -->
    <div class="mb-3">
        <label>Kode Transaksi</label>
        <input type="text" class="form-control form-control-sm" value="<?= $data['kode_transaksi'] ?>" readonly>
    </div>

    <div class="row">

        <!-- KIRI -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Anggota</label>
                <select name="id_anggota" class="form-control form-control-sm" required>
                    <?php while($a = mysqli_fetch_assoc($anggota)): ?>
                        <option value="<?= $a['id_anggota'] ?>" 
                            <?= $a['id_anggota'] == 'A' . str_pad($data['anggota_id'], 3, '0', STR_PAD_LEFT) ? 'selected' : '' ?>>
                            <?= $a['nama'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-2">
                <label>Jenis Simpanan</label>
                <select name="id_jenis" class="form-control form-control-sm" required>
                    <?php while($j = mysqli_fetch_assoc($jenis)): ?>
                        <option value="<?= $j['id'] ?>" 
                            <?= $j['id']==$data['id_jenis_simpanan']?'selected':'' ?>>
                            <?= $j['nama_jenis'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

        </div>

        <!-- KANAN -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Jumlah</label>
                <input type="number" name="jumlah" 
                       value="<?= $data['jumlah'] ?>" 
                       class="form-control form-control-sm" required>
            </div>

            <div class="mb-2">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control form-control-sm"><?= $data['keterangan'] ?></textarea>
            </div>

            <!-- tipe hanya info -->
            <div class="mb-2">
                <label>Tipe</label>
                <input type="text" class="form-control form-control-sm" 
                       value="<?= strtoupper($data['tipe']) ?>" readonly>
            </div>

        </div>

    </div>

    <br>

    <button type="submit" name="update" class="btn btn-primary btn-sm">
        UPDATE
    </button>

    <a href="koreksi_setoran.php" class="btn btn-secondary btn-sm">Kembali</a>

</form>

<?php include '../../includes/footer.php'; ?>