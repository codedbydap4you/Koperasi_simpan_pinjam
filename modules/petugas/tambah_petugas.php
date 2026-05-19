<?php
include '../../config/koneksi.php';

// AUTO ID — ambil angka terbesar dari id_petugas format P001, P002, dst
$query  = mysqli_query($koneksi, "SELECT MAX(CAST(RIGHT(id_petugas, LENGTH(id_petugas)-1) AS UNSIGNED)) as urutan FROM petugas_koperasi");
$data   = mysqli_fetch_assoc($query);

$urutan = ($data['urutan'] !== null) ? (int)$data['urutan'] + 1 : 1;

$id = "P" . str_pad($urutan, 3, "0", STR_PAD_LEFT);

if (isset($_POST['simpan'])) {
    $target_dir = "../../uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $foto_ktp = "";
    if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] == 0) {
        $foto_ktp = time() . '_petugasktp_' . basename($_FILES["foto_ktp"]["name"]);
        move_uploaded_file($_FILES["foto_ktp"]["tmp_name"], $target_dir . $foto_ktp);
    }

   $insertPetugas = mysqli_query($koneksi, "INSERT INTO petugas_koperasi 
        (id_petugas, nama, alamat, no_tlp, tmp_lhr, tgl_lhr, j_kel, status, ket, foto_ktp)
        VALUES (
            '$id',
            '$_POST[nama]',
            '$_POST[alamat]',
            '$_POST[no_tlp]',
            '$_POST[tmp_lhr]',
            '$_POST[tgl_lhr]',
            '$_POST[j_kel]',
            '$_POST[status]',
            '$_POST[ket]',
            '$foto_ktp'
        )");

    if ($insertPetugas && isset($_POST['buat_akun']) && $_POST['buat_akun'] == '1') {
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = 'petugas';

        // Auto ID User
        $qUser = mysqli_query($koneksi, "SELECT MAX(id_user) AS max_id FROM users WHERE id_user LIKE 'USR%'");
        $dataUser = mysqli_fetch_assoc($qUser);
        $kode_user = $dataUser['max_id'];
        if ($kode_user) {
            $urutan_user = (int) substr($kode_user, 3, 3);
            $urutan_user++;
        } else {
            $urutan_user = 1;
        }
        $id_user = "USR" . str_pad($urutan_user, 3, "0", STR_PAD_LEFT);
        
        mysqli_query($koneksi, "INSERT INTO users (id_user, id_petugas, username, password, role) VALUES ('$id_user', '$id', '$username', '$password', '$role')");
    }

    echo "<script>alert('Data petugas berhasil ditambahkan!'); window.location='tampil_petugas.php';</script>";
}
$default_password = "123456";
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-gray-800">Tambah Petugas</h4>
        <a href="tampil_petugas.php" class="btn btn-sm btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Informasi Petugas</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>ID Petugas</label>
                            <input type="text" class="form-control" value="<?= $id ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tmp_lhr" class="form-control" placeholder="Tempat Lahir">
                            </div>
                            <div class="col-md-6">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tgl_lhr" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Jenis Kelamin</label>
                                <select name="j_kel" class="form-control">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>No HP</label>
                                <input type="text" name="no_tlp" class="form-control" placeholder="No HP">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" placeholder="Alamat"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Keterangan</label>
                            <textarea name="ket" class="form-control" placeholder="Keterangan"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Dokumen & Akun</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label>Foto KTP <span class="text-danger">*</span></label>
                            <input type="file" name="foto_ktp" class="form-control" accept="image/*" required>
                        </div>

                        <hr>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="buat_akun" value="1" id="buatAkunCheck" checked>
                            <label class="form-check-label font-weight-bold" for="buatAkunCheck">
                                Buat Akun Sistem Otomatis
                            </label>
                        </div>

                        <div id="akunForm">
                            <div class="mb-3">
                                <label>Username (Default ID)</label>
                                <input type="text" name="username" class="form-control" value="<?= $id ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Password (Default)</label>
                                <input type="text" name="password" class="form-control" value="<?= $default_password ?>" required>
                            </div>
                        </div>

                        <button class="btn btn-success btn-block mt-4 w-100" type="submit" name="simpan">
                            <i class="fa fa-save"></i> Simpan Data Petugas
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('buatAkunCheck').addEventListener('change', function() {
        var akunForm = document.getElementById('akunForm');
        var inputs = akunForm.querySelectorAll('input');
        if (this.checked) {
            akunForm.style.display = 'block';
            inputs.forEach(input => input.setAttribute('required', 'required'));
        } else {
            akunForm.style.display = 'none';
            inputs.forEach(input => input.removeAttribute('required'));
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>