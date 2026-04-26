<?php
include '../../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id'"));

if (isset($_POST['update'])) {

    mysqli_query($koneksi, "UPDATE anggota SET
        nama='$_POST[nama]',
        alamat='$_POST[alamat]',
        tmp_lhr='$_POST[tmp_lhr]',
        tgl_lhr='$_POST[tgl_lhr]',
        j_kel='$_POST[j_kel]',
        no_tlp='$_POST[no_tlp]',
        status='$_POST[status]',
        ket='$_POST[ket]'
        WHERE id_anggota='$id'
    ");

    header("Location: tampil_anggota.php");
}
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<h4>Edit Anggota</h4>

<form method="POST">
    <input type="text" class="form-control mb-2" value="<?= $data['id_anggota'] ?>" readonly>
    <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control mb-2" placeholder="nama">
    <input type="text" name="alamat" value="<?= $data['alamat'] ?>" class="form-control mb-2" placeholder="alamat">
    <input type="text" name="tmp_lhr" value="<?= $data['tmp_lhr'] ?>" class="form-control mb-2" placeholder="tempat lahir">
    <input type="date" name="tgl_lhr" value="<?= $data['tgl_lhr'] ?>" class="form-control mb-2" placeholder="tanggal lahir">

    <select name="j_kel" class="form-control mb-2">
        <option value="L" <?= $data['j_kel']=='L'?'selected':'' ?>>Laki-laki</option>
        <option value="P" <?= $data['j_kel']=='P'?'selected':'' ?>>Perempuan</option>
    </select>

    <input type="text" name="no_tlp" value="<?= $data['no_tlp'] ?>" class="form-control mb-2" placeholder="no hp">

    <select name="status" class="form-control mb-2">
        <option value="aktif" <?= $data['status']=='aktif'?'selected':'' ?>>Aktif</option>
        <option value="nonaktif" <?= $data['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
    </select>

    <textarea name="ket" class="form-control mb-2" placeholder="keterangan"><?= $data['ket'] ?></textarea>

    <button class="btn btn-warning" name="update">Update</button>
</form>

<?php include '../../includes/footer.php'; ?>