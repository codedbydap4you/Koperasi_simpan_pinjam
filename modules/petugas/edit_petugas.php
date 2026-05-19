<?php
include '../../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM petugas_koperasi WHERE id_petugas='$id'"));

$dataUser = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id_petugas='$id'"));

if (isset($_POST['update'])) {

    $foto_ktp_sql = "";
    if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] == 0) {
        $target_dir = "../../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $foto_ktp = time() . '_petugasktp_' . basename($_FILES["foto_ktp"]["name"]);
        move_uploaded_file($_FILES["foto_ktp"]["tmp_name"], $target_dir . $foto_ktp);
        $foto_ktp_sql = ", foto_ktp='$foto_ktp'";
    }

    $updatePetugas = mysqli_query($koneksi, "UPDATE petugas_koperasi SET
        nama='$_POST[nama]',
        alamat='$_POST[alamat]',
        no_tlp='$_POST[no_tlp]',
        tmp_lhr='$_POST[tmp_lhr]',
        tgl_lhr='$_POST[tgl_lhr]',
        j_kel='$_POST[j_kel]',
        status='$_POST[status]',
        ket='$_POST[ket]'
        $foto_ktp_sql
        WHERE id_petugas='$id'
    ");

    $message = "";
    if ($updatePetugas) {
        // Update user account if it exists
        if ($dataUser && isset($_POST['username'])) {
            $username = mysqli_real_escape_string($koneksi, $_POST['username']);
            $pw_lama = $_POST['pw_lama'];
            $pw_baru = $_POST['pw_baru'];
            $konfirmasi_pw = $_POST['konfirmasi_pw'];
            
            $query_update_user = "UPDATE users SET username='$username' WHERE id_petugas='$id'";
            mysqli_query($koneksi, $query_update_user);

            if (!empty($pw_baru)) {
                $db_password = $dataUser['password'];
                $md5_lama = md5($pw_lama);

                if (password_verify($pw_lama, $db_password) || $md5_lama === $db_password || $pw_lama === $db_password) {
                    if ($pw_baru === $konfirmasi_pw) {
                        $hashed_baru = password_hash($pw_baru, PASSWORD_DEFAULT);
                        mysqli_query($koneksi, "UPDATE users SET password='$hashed_baru' WHERE id_petugas='$id'");
                        $message = "Data petugas dan password berhasil diperbarui!";
                    } else {
                        $message = "Data petugas diperbarui, namun konfirmasi password tidak cocok!";
                    }
                } else {
                    $message = "Data petugas diperbarui, namun password lama salah!";
                }
            } else {
                $message = "Data petugas berhasil diperbarui!";
            }
        } else {
            $message = "Data petugas berhasil diperbarui!";
        }
        
        echo "<script>alert('$message'); window.location='tampil_petugas.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data petugas!');</script>";
    }
}
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-gray-800">Edit Petugas</h4>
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
                            <input type="text" name="nama" class="form-control" placeholder="Nama" required value="<?= htmlspecialchars($data['nama']) ?>">
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tmp_lhr" class="form-control" placeholder="Tempat Lahir" value="<?= htmlspecialchars($data['tmp_lhr']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tgl_lhr" class="form-control" value="<?= htmlspecialchars($data['tgl_lhr']) ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Jenis Kelamin</label>
                                <select name="j_kel" class="form-control">
                                    <option value="L" <?= $data['j_kel']=='L'?'selected':'' ?>>Laki-laki</option>
                                    <option value="P" <?= $data['j_kel']=='P'?'selected':'' ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>No HP</label>
                                <input type="text" name="no_tlp" class="form-control" placeholder="No HP" value="<?= htmlspecialchars($data['no_tlp']) ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" placeholder="Alamat"><?= htmlspecialchars($data['alamat']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Aktif" <?= $data['status']=='Aktif'?'selected':'' ?>>Aktif</option>
                                <option value="Tidak Aktif" <?= $data['status']=='Tidak Aktif'?'selected':'' ?>>Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Keterangan</label>
                            <textarea name="ket" class="form-control" placeholder="Keterangan"><?= htmlspecialchars($data['ket']) ?></textarea>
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
                            <label>Foto KTP Baru <?= empty($data['foto_ktp']) ? '<span class="text-danger">*</span>' : '' ?></label>
                            <?php if(!empty($data['foto_ktp'])): ?>
                                <div class="mb-2">
                                    <img src="../../uploads/<?= $data['foto_ktp'] ?>" alt="Foto KTP" class="img-thumbnail" style="max-height: 100px;">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="foto_ktp" class="form-control" accept="image/*" <?= empty($data['foto_ktp']) ? 'required' : '' ?>>
                            <small class="text-muted"><?= empty($data['foto_ktp']) ? 'Wajib mengunggah foto KTP' : 'Biarkan kosong jika tidak ingin mengubah KTP' ?></small>
                        </div>

                        <?php if ($dataUser): ?>
                        <hr>
                        <h6 class="font-weight-bold mb-3">Data Akun Sistem</h6>
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($dataUser['username']) ?>" required>
                        </div>
                        
                        <div class="p-3 bg-light rounded border">
                            <small class="d-block mb-2 font-weight-bold text-danger">Ubah Password (Opsional)</small>
                            <div class="mb-2">
                                <input type="password" name="pw_lama" class="form-control form-control-sm" placeholder="Password Lama">
                            </div>
                            <div class="mb-2">
                                <input type="password" name="pw_baru" class="form-control form-control-sm" placeholder="Password Baru">
                            </div>
                            <div class="mb-2">
                                <input type="password" name="konfirmasi_pw" class="form-control form-control-sm" placeholder="Konfirmasi Password Baru">
                            </div>
                        </div>
                        <?php else: ?>
                            <hr>
                            <div class="alert alert-warning py-2 text-center small">Petugas ini belum memiliki akun sistem.</div>
                        <?php endif; ?>

                        <button class="btn btn-warning btn-block mt-4 w-100" type="submit" name="update">
                            <i class="fa fa-edit"></i> Update Data Petugas
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>