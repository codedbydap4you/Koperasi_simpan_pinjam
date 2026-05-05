<?php
include '../../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM petugas_koperasi WHERE id_petugas='$id'"));

if (isset($_POST['update'])) {

    mysqli_query($koneksi, "UPDATE petugas_koperasi SET
        nama='$_POST[nama]',
        alamat='$_POST[alamat]',
        no_tlp='$_POST[no_tlp]',
        tmp_lhr='$_POST[tmp_lhr]',
        tgl_lhr='$_POST[tgl_lhr]',
        j_kel='$_POST[j_kel]',
        status='$_POST[status]',
        ket='$_POST[ket]'
        WHERE id_petugas='$id'
    ");

    header("Location: tampil_petugas.php");
}
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<h4>Edit Petugas</h4>

<form method="POST">
    <div class="mb-2">
        <label>ID</label>
        <input type="text" class="form-control" value="<?= $id ?>" readonly>
    </div>

    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required value="<?= $data['nama'] ?>">
    <input type="text" name="alamat" class="form-control mb-2" placeholder="Alamat" value="<?= $data['alamat'] ?>">
    <input type="text" name="tmp_lhr" class="form-control mb-2" placeholder="Tempat Lahir" value="<?= $data['tmp_lhr'] ?>">
    <input type="date" name="tgl_lhr" class="form-control mb-2" placeholder="Tanggal lahir" value="<?= $data['tgl_lhr'] ?>">

    <select name="j_kel" class="form-control mb-2">
        <option value="L" <?= $data['j_kel']=='L'?'selected':'' ?>>Laki-laki</option>
        <option value="P" <?= $data['j_kel']=='P'?'selected':'' ?>>Perempuan</option>
    </select>

    <input type="text" name="no_tlp" value="<?= $data['no_tlp'] ?>" class="form-control mb-2" placeholder="No HP">

    <select name="status" class="form-control mb-2">
        <option value="Aktif" <?= $data['status']=='Aktif'?'selected':'' ?>>Aktif</option>
        <option value="Tidak Aktif" <?= $data['status']=='Tidak Aktif'?'selected':'' ?>>Tidak Aktif</option>
    </select>

    <textarea name="ket" class="form-control mb-2" placeholder="Keterangan"><?= $data['ket'] ?></textarea>

    <button class="btn btn-success" name="update">Update</button>
</form>

<?php include '../../includes/footer.php'; ?>