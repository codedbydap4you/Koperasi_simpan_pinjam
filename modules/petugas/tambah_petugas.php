<?php
include '../../config/koneksi.php';

// AUTO ID — ambil angka terbesar dari id_petugas format P001, P002, dst
$query  = mysqli_query($koneksi, "SELECT MAX(CAST(RIGHT(id_petugas, LENGTH(id_petugas)-1) AS UNSIGNED)) as urutan FROM petugas_koperasi");
$data   = mysqli_fetch_assoc($query);

$urutan = ($data['urutan'] !== null) ? (int)$data['urutan'] + 1 : 1;

$id = "P" . str_pad($urutan, 3, "0", STR_PAD_LEFT);

if (isset($_POST['simpan'])) {

   mysqli_query($koneksi, "INSERT INTO petugas_koperasi 
        (id_petugas, nama, alamat, no_tlp, tmp_lhr, tgl_lhr, j_kel, status, ket)
        VALUES (
            '$id',
            '$_POST[nama]',
            '$_POST[alamat]',
            '$_POST[no_tlp]',
            '$_POST[tmp_lhr]',
            '$_POST[tgl_lhr]',
            '$_POST[j_kel]',
            '$_POST[status]',
            '$_POST[ket]'
        )");

    header("Location: tampil_petugas.php");
}
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<h4>Tambah Petugas</h4>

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
        <option value="Aktif">Aktif</option>
        <option value="Tidak Aktif">Tidak Aktif</option>
    </select>

    <textarea name="ket" class="form-control mb-2" placeholder="Keterangan"></textarea>

    <button class="btn btn-success" name="simpan">Simpan</button>
</form>

<?php include '../../includes/footer.php'; ?>