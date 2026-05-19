<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'anggota') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

$id_user = $_SESSION['id_user'] ?? '';
$qUser = mysqli_query($koneksi, "SELECT id_anggota, password FROM users WHERE id_user = '$id_user'");
$rUser = mysqli_fetch_assoc($qUser);
$id_anggota = $_SESSION['id_ref'] ?? $rUser['id_anggota'] ?? null;

if (!$id_anggota) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Data anggota tidak ditemukan pada user ini.</div></div>");
}

// Fetch member data
$qAnggota = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id_anggota'");
$data = mysqli_fetch_assoc($qAnggota);

// Handle form submission
$message = '';
$msgType = '';

if (isset($_POST['simpan_profil'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $j_kel = mysqli_real_escape_string($koneksi, $_POST['j_kel']);
    $no_tlp = mysqli_real_escape_string($koneksi, $_POST['no_tlp']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pekerjaan = mysqli_real_escape_string($koneksi, $_POST['pekerjaan']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $target_dir = "../uploads/";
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
        alamat='$alamat'
        $foto_profil_sql
        $foto_ktp_sql
        WHERE id_anggota='$id_anggota'
    ";

    if (mysqli_query($koneksi, $qUpdate)) {
        $message = "Profil Anda berhasil diperbarui!";
        $msgType = "success";
        $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id_anggota'"));
    } else {
        $message = "Gagal memperbarui profil!";
        $msgType = "danger";
    }
}

if (isset($_POST['ubah_password'])) {
    $pw_lama = $_POST['pw_lama'];
    $pw_baru = $_POST['pw_baru'];
    $konfirmasi = $_POST['konfirmasi_pw'];

    $db_password = $rUser['password'];
    $md5_lama = md5($pw_lama);

    if (password_verify($pw_lama, $db_password) || $md5_lama === $db_password || $pw_lama === $db_password) {
        if ($pw_baru === $konfirmasi) {
            $hashed_baru = password_hash($pw_baru, PASSWORD_DEFAULT);
            mysqli_query($koneksi, "UPDATE users SET password='$hashed_baru' WHERE id_user='$id_user'");
            $message = "Password berhasil diubah!";
            $msgType = "success";
            $rUser['password'] = $hashed_baru;
        } else {
            $message = "Konfirmasi password tidak cocok dengan password baru!";
            $msgType = "danger";
        }
    } else {
        $message = "Password lama yang Anda masukkan salah!";
        $msgType = "danger";
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-gray-800"><i class="fa fa-user-circle me-2"></i> Profil Saya</h4>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-<?= $msgType ?> alert-dismissible fade show shadow-sm" role="alert">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- FORM PROFIL (KIRI) -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card shadow-sm h-100 border-0 rounded-4">
                <div class="card-header bg-white py-3 border-bottom-0 pt-4 px-4">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fa fa-id-card me-2"></i> Informasi Pribadi & Pengaturan</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label text-muted small fw-bold">ID Anggota</label>
                                <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($data['id_anggota']) ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">NIK</label>
                                <input type="text" name="nik" class="form-control" value="<?= htmlspecialchars($data['nik'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama'] ?? '') ?>" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label text-muted small fw-bold">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($data['tempat_lahir'] ?? $data['tmp_lhr'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($data['tanggal_lahir'] ?? $data['tgl_lhr'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label text-muted small fw-bold">Jenis Kelamin</label>
                                <select name="j_kel" class="form-control" required>
                                    <option value="L" <?= ($data['j_kel'] == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="P" <?= ($data['j_kel'] == 'P') ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control" value="<?= htmlspecialchars($data['pekerjaan'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label text-muted small fw-bold">No. HP / Telepon</label>
                                <input type="text" name="no_tlp" class="form-control" value="<?= htmlspecialchars($data['no_tlp'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($data['alamat'] ?? '') ?></textarea>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="font-weight-bold text-secondary mb-3"><i class="fa fa-image me-2"></i> Pengaturan Foto <?= empty($data['foto']) || empty($data['foto_ktp']) ? '<span class="text-danger">*</span>' : '' ?></h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-4 text-center">
                                <label class="form-label text-muted small fw-bold d-block text-start">Ubah Foto Profil <?= empty($data['foto']) ? '<span class="text-danger">*</span>' : '' ?></label>
                                <div class="mb-3">
                                    <?php 
                                        $foto_src = !empty($data['foto']) ? '../uploads/' . htmlspecialchars($data['foto']) : 'https://via.placeholder.com/150?text=No+Profile';
                                    ?>
                                    <img src="<?= $foto_src ?>" id="previewFoto" alt="Preview Foto Profil" class="img-thumbnail rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                                </div>
                                <input type="file" name="foto" id="inputFoto" class="form-control form-control-sm" accept="image/*" <?= empty($data['foto']) ? 'required' : '' ?> onchange="previewImage(this, 'previewFoto')">
                                <small class="text-muted d-block text-start mt-1"><?= empty($data['foto']) ? 'Wajib mengunggah foto profil' : 'Biarkan kosong jika tidak mengubah foto' ?></small>
                            </div>
                            
                            <div class="col-md-6 mb-4 text-center">
                                <label class="form-label text-muted small fw-bold d-block text-start">Ubah Foto KTP <?= empty($data['foto_ktp']) ? '<span class="text-danger">*</span>' : '' ?></label>
                                <div class="mb-3">
                                    <?php 
                                        $ktp_src = !empty($data['foto_ktp']) ? '../uploads/' . htmlspecialchars($data['foto_ktp']) : 'https://via.placeholder.com/300x200?text=No+KTP';
                                    ?>
                                    <img src="<?= $ktp_src ?>" id="previewKtp" alt="Preview Foto KTP" class="img-thumbnail rounded shadow-sm" style="width: 100%; max-width: 250px; height: 120px; object-fit: cover;">
                                </div>
                                <input type="file" name="foto_ktp" id="inputKtp" class="form-control form-control-sm" accept="image/*" <?= empty($data['foto_ktp']) ? 'required' : '' ?> onchange="previewImage(this, 'previewKtp')">
                                <small class="text-muted d-block text-start mt-1"><?= empty($data['foto_ktp']) ? 'Wajib mengunggah foto KTP' : 'Biarkan kosong jika tidak mengubah KTP' ?></small>
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" name="simpan_profil" class="btn btn-primary px-4 py-2 shadow-sm rounded-pill">
                                <i class="fa fa-save me-1"></i> Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- FORM PASSWORD (KANAN) -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 border-bottom-0 pt-4 px-4">
                    <h6 class="m-0 font-weight-bold text-danger"><i class="fa fa-lock me-2"></i> Ubah Password</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <p class="text-muted small mb-4">Ganti password secara berkala untuk menjaga keamanan akun Anda.</p>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Password Lama</label>
                            <input type="password" name="pw_lama" class="form-control" required placeholder="Masukkan password lama">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Password Baru</label>
                            <input type="password" name="pw_baru" class="form-control" required placeholder="Masukkan password baru">
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Konfirmasi Password Baru</label>
                            <input type="password" name="konfirmasi_pw" class="form-control" required placeholder="Ketik ulang password baru">
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" name="ubah_password" class="btn btn-danger py-2 shadow-sm rounded-pill">
                                <i class="fa fa-key me-1"></i> Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input, previewElementId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewElementId).src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php include '../includes/footer.php'; ?>
