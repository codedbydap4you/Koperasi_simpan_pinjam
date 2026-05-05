<?php
include '../../config/koneksi.php';

// AUTO ID
$query = mysqli_query($koneksi, "SELECT MAX(id_anggota) as kode FROM anggota");
$data  = mysqli_fetch_assoc($query);

$kode = $data['kode'];

if ($kode) {
    $urutan = (int) substr($kode, 1, 3);
    $urutan++;
} else {
    $urutan = 1;
}

$id = "A" . str_pad($urutan, 3, "0", STR_PAD_LEFT);

if (isset($_POST['simpan'])) {

    mysqli_query($koneksi, "INSERT INTO anggota 
    (id_anggota, nama, alamat, tgl_lhr, tmp_lhr, j_kel, status, no_tlp, ket) VALUES (
        '$id',
        '$_POST[nama]',
        '$_POST[alamat]',    /* urutan variabel di samakan dg database */
        '$_POST[tgl_lhr]',
        '$_POST[tmp_lhr]',
        '$_POST[j_kel]',
        '$_POST[status]',
        '$_POST[no_tlp]',
        '$_POST[ket]'
    )");

    header("Location: tampil_anggota.php");
}
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<h4>Tambah Anggota</h4>

<form method="POST">
    <div class="mb-2">
        <label>ID</label>
        <input type="text" class="form-control" value="<?= $id ?>" readonly>
    </div>

    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
    <input type="text" name="alamat" class="form-control mb-2" placeholder="Alamat">
    <input type="text" name="tmp_lhr" class="form-control mb-2" placeholder="Tempat Lahir">
    <input type="date" name="tgl_lhr" class="form-control mb-2"placeholder="Tanggal lahir">

    <select name="j_kel" class="form-control mb-2">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
    </select>

    <input type="text" name="no_tlp" class="form-control mb-2" placeholder="No HP">

    <select name="status" class="form-control mb-2">
        <option value="aktif">Aktif</option>
        <option value="nonaktif">Nonaktif</option>
    </select>

    <textarea name="ket" class="form-control mb-2" placeholder="Keterangan"></textarea>

    <button class="btn btn-success" name="simpan">Simpan</button>
</form>

<?php include '../../includes/footer.php'; ?>