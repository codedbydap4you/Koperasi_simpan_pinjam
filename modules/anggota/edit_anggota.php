<?php
include '../../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id'"));

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    
    // Validasi NIK: harus 16 digit angka
    if (!preg_match('/^\d{16}$/', $nik)) {
        echo "<script>alert('NIK harus terdiri dari 16 digit angka!'); history.back();</script>";
        exit;
    }
    
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $j_kel = mysqli_real_escape_string($koneksi, $_POST['j_kel']);
    $no_tlp = mysqli_real_escape_string($koneksi, $_POST['no_tlp']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pekerjaan = mysqli_real_escape_string($koneksi, $_POST['pekerjaan']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    
    // Default ket if not provided
    $ket = isset($_POST['ket']) ? mysqli_real_escape_string($koneksi, $_POST['ket']) : '';

    // Upload directories
    $target_dir = "../../uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $foto_profil_sql = "";
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto_profil = time() . '_profil_' . basename($_FILES["foto"]["name"]);
        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $foto_profil);
        $foto_profil_sql = ", foto='$foto_profil'";
    }

    $foto_ktp_sql = "";
    if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] == 0) {
        $foto_ktp = time() . '_ktp_' . basename($_FILES["foto_ktp"]["name"]);
        move_uploaded_file($_FILES["foto_ktp"]["tmp_name"], $target_dir . $foto_ktp);
        $foto_ktp_sql = ", foto_ktp='$foto_ktp'";
    }

    $qUpdate = "UPDATE anggota SET
        nama='$nama',
        nik='$nik',
        tempat_lahir='$tempat_lahir',
        tmp_lhr='$tempat_lahir',
        tanggal_lahir='$tanggal_lahir',
        tgl_lhr='$tanggal_lahir',
        j_kel='$j_kel',
        no_tlp='$no_tlp',
        email='$email',
        pekerjaan='$pekerjaan',
        alamat='$alamat',
        status='$status',
        ket='$ket'
        $foto_profil_sql
        $foto_ktp_sql
        WHERE id_anggota='$id'
    ";

    if (mysqli_query($koneksi, $qUpdate)) {
        echo "<script>alert('Data anggota berhasil diperbarui!'); window.location='tampil_anggota.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui anggota!');</script>";
    }
}
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-gray-800">Edit Data Anggota</h4>
        <a href="tampil_anggota.php" class="btn btn-sm btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Informasi Pribadi</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>ID Anggota</label>
                                <input type="text" class="form-control" value="<?= $data['id_anggota'] ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label>NIK <span class="text-danger">*</span></label>
                                <input type="text" name="nik" class="form-control" id="nikInput" pattern="\d{16}" inputmode="numeric" placeholder="16 digit angka" maxlength="16" value="<?= htmlspecialchars($data['nik'] ?? '') ?>" required onchange="validateNIK(this)">
                                <small id="nikError" class="text-danger" style="display:none;">NIK harus tepat 16 digit angka</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama'] ?? '') ?>" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($data['tempat_lahir'] ?? $data['tmp_lhr'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($data['tanggal_lahir'] ?? $data['tgl_lhr'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="j_kel" class="form-control" required>
                                    <option value="L" <?= ($data['j_kel'] == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="P" <?= ($data['j_kel'] == 'P') ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control" value="<?= htmlspecialchars($data['pekerjaan'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>No. HP / Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="no_tlp" class="form-control" value="<?= htmlspecialchars($data['no_tlp'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($data['alamat'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="aktif" <?= ($data['status'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
                                    <option value="nonaktif" <?= ($data['status'] == 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Keterangan</label>
                                <input type="text" name="ket" class="form-control" value="<?= htmlspecialchars($data['ket'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Dokumen</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Foto Profil Baru <?= empty($data['foto']) ? '<span class="text-danger">*</span>' : '' ?></label>
                            <?php if(!empty($data['foto'])): ?>
                                <div class="mb-2">
                                    <img src="../../uploads/<?= $data['foto'] ?>" alt="Foto Profil" class="img-thumbnail" style="max-height: 100px;">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="foto" class="form-control" accept="image/*" <?= empty($data['foto']) ? 'required' : '' ?>>
                            <small class="text-muted"><?= empty($data['foto']) ? 'Wajib mengunggah foto profil' : 'Biarkan kosong jika tidak ingin mengubah foto' ?></small>
                        </div>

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

                        <button class="btn btn-warning btn-block w-100" type="submit" name="update">
                            <i class="fa fa-edit"></i> Update Data Anggota
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function validateNIK(input) {
        var nik = input.value.trim();
        var nikError = document.getElementById('nikError');
        
        if (nik === '') {
            nikError.style.display = 'none';
            return true;
        }
        
        // Check if it's exactly 16 digits
        if (!nik.match(/^\d{16}$/)) {
            nikError.style.display = 'block';
            input.classList.add('is-invalid');
            return false;
        } else {
            nikError.style.display = 'none';
            input.classList.remove('is-invalid');
            return true;
        }
    }
    
    // Validate on input
    document.getElementById('nikInput').addEventListener('input', function(e) {
        // Allow only numbers
        this.value = this.value.replace(/[^0-9]/g, '');
        
        // Show error if less than 16 digits
        if (this.value.length > 0 && this.value.length < 16) {
            document.getElementById('nikError').textContent = 'NIK harus tepat 16 digit angka (sudah ' + this.value.length + ' digit)';
            document.getElementById('nikError').style.display = 'block';
        } else if (this.value.length === 0) {
            document.getElementById('nikError').style.display = 'none';
        } else {
            document.getElementById('nikError').style.display = 'none';
        }
    });
    
    // Validate form before submit
    document.querySelector('form').addEventListener('submit', function(e) {
        if (!validateNIK(document.getElementById('nikInput'))) {
            e.preventDefault();
            alert('Silakan masukkan NIK yang valid (16 digit angka)');
            return false;
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>