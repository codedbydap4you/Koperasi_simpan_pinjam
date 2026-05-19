<?php
session_start();
if (!isset($_SESSION['login']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

$id_user = $_SESSION['id_user'] ?? '';
$qUser = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_user'");
$rUser = mysqli_fetch_assoc($qUser);

$message = '';
$msgType = '';

// Jika Petugas
if ($_SESSION['role'] == 'petugas') {
    $id_petugas = $rUser['id_petugas'];
    $qPetugas = mysqli_query($koneksi, "SELECT * FROM petugas_koperasi WHERE id_petugas='$id_petugas'");
    $data_petugas = mysqli_fetch_assoc($qPetugas);

// Petugas tidak diizinkan mengubah profil
} else if ($_SESSION['role'] == 'admin') {
    // Admin profile logic (simple)
    if (isset($_POST['simpan_profil_admin'])) {
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        if (mysqli_query($koneksi, "UPDATE users SET username='$username' WHERE id_user='$id_user'")) {
            $message = "Profil admin berhasil diperbarui!";
            $msgType = "success";
            $_SESSION['username'] = $username;
            $rUser['username'] = $username;
        } else {
            $message = "Gagal memperbarui profil admin!";
            $msgType = "danger";
        }
    }
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-gray-800"><i class="fa fa-user-cog me-2"></i> Profil Pengguna</h4>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-<?= $msgType ?> alert-dismissible fade show shadow-sm" role="alert">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <?php if ($_SESSION['role'] == 'petugas'): ?>
        <!-- FORM PROFIL PETUGAS -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card shadow-sm h-100 border-0 rounded-4">
                <div class="card-header bg-white py-3 border-bottom-0 pt-4 px-4">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fa fa-id-card me-2"></i> Informasi Pribadi Petugas</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ID Petugas</label>
                        <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($data_petugas['id_petugas']) ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
                        <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($data_petugas['nama']) ?>" readonly>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label text-muted small fw-bold">Tempat Lahir</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($data_petugas['tmp_lhr']) ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Tanggal Lahir</label>
                            <input type="date" class="form-control bg-light" value="<?= htmlspecialchars($data_petugas['tgl_lhr']) ?>" readonly>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label text-muted small fw-bold">Jenis Kelamin</label>
                            <input type="text" class="form-control bg-light" value="<?= ($data_petugas['j_kel'] == 'L') ? 'Laki-laki' : 'Perempuan' ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">No. HP / Telepon</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($data_petugas['no_tlp']) ?>" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Alamat Lengkap</label>
                        <textarea class="form-control bg-light" rows="3" readonly><?= htmlspecialchars($data_petugas['alamat']) ?></textarea>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h6 class="font-weight-bold text-secondary mb-3"><i class="fa fa-id-badge me-2"></i> Dokumen KTP</h6>
                    
                    <div class="mb-3">
                        <?php if(!empty($data_petugas['foto_ktp']) && file_exists('../../uploads/'.$data_petugas['foto_ktp'])): ?>
                            <div class="mb-2">
                                <img src="../../uploads/<?= $data_petugas['foto_ktp'] ?>" alt="Foto KTP" class="img-thumbnail rounded" style="height: 120px; object-fit: contain;">
                            </div>
                        <?php else: ?>
                            <p class="text-muted small">Belum ada foto KTP yang diunggah.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php elseif ($_SESSION['role'] == 'admin'): ?>
        <!-- FORM PROFIL ADMIN -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow-sm h-100 border-0 rounded-4">
                <div class="card-header bg-white py-3 border-bottom-0 pt-4 px-4">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fa fa-user-shield me-2"></i> Profil Admin</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">ID User</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($rUser['id_user']) ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($rUser['username']) ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Role</label>
                            <input type="text" class="form-control bg-light" value="Administrator" readonly>
                        </div>
                        <div class="mt-4 text-end">
                            <button type="submit" name="simpan_profil_admin" class="btn btn-primary px-4 py-2 shadow-sm rounded-pill">
                                <i class="fa fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Kolom Info Tambahan / Ruang Kosong -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow-sm border-0 rounded-4 bg-light">
                <div class="card-body p-4 text-center">
                    <i class="fa fa-info-circle fa-3x text-secondary mb-3 opacity-50"></i>
                    <h6 class="fw-bold">Informasi Akun</h6>
                    <p class="text-muted small">
                        <?php if ($_SESSION['role'] == 'petugas'): ?>
                            Ini adalah informasi profil Anda yang tercatat di sistem.<br><br><strong>Catatan:</strong> Sebagai petugas, Anda tidak memiliki akses untuk mengubah data profil maupun password akun. Hubungi Administrator jika terdapat data yang perlu diperbarui.
                        <?php else: ?>
                            Pastikan data profil Anda selalu diperbarui.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
