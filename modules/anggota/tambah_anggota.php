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
$default_password = "123456";

if (isset($_POST['simpan'])) {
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
    $tanggal_daftar = date('Y-m-d');
    
    // Default ket if not provided
    $ket = isset($_POST['ket']) ? mysqli_real_escape_string($koneksi, $_POST['ket']) : '';
    
    // Upload directories
    $target_dir = "../../uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Handle foto profil upload
    $foto_profil = "";
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto_profil = time() . '_profil_' . basename($_FILES["foto"]["name"]);
        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $foto_profil);
    }

    // Handle foto ktp upload
    $foto_ktp = "";
    if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] == 0) {
        $foto_ktp = time() . '_ktp_' . basename($_FILES["foto_ktp"]["name"]);
        move_uploaded_file($_FILES["foto_ktp"]["tmp_name"], $target_dir . $foto_ktp);
    }

    // Insert into anggota
    $qInsert = "INSERT INTO anggota (
        id_anggota, nama, nik, tempat_lahir, tmp_lhr, tanggal_lahir, tgl_lhr, 
        j_kel, no_tlp, email, pekerjaan, alamat, status, ket, foto, foto_ktp, tanggal_daftar
    ) VALUES (
        '$id', '$nama', '$nik', '$tempat_lahir', '$tempat_lahir', '$tanggal_lahir', '$tanggal_lahir',
        '$j_kel', '$no_tlp', '$email', '$pekerjaan', '$alamat', '$status', '$ket', '$foto_profil', '$foto_ktp', '$tanggal_daftar'
    )";

    if (mysqli_query($koneksi, $qInsert)) {
        // Create user account if requested or default
        if (isset($_POST['buat_akun']) && $_POST['buat_akun'] == '1') {
            $username = mysqli_real_escape_string($koneksi, $_POST['username']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = 'anggota';
            
            // Generate id_user
            $qUser = mysqli_query($koneksi, "SELECT MAX(id_user) as max_id FROM users");
            $dataUser = mysqli_fetch_assoc($qUser);
            $kode_user = $dataUser['max_id'];
            if ($kode_user) {
                $urutan_user = (int) substr($kode_user, 3, 3);
                $urutan_user++;
            } else {
                $urutan_user = 1;
            }
            $id_user = "USR" . str_pad($urutan_user, 3, "0", STR_PAD_LEFT);
            
            mysqli_query($koneksi, "INSERT INTO users (id_user, id_anggota, username, password, role) VALUES ('$id_user', '$id', '$username', '$password', '$role')");
        }
        
        echo "<script>alert('Data anggota berhasil ditambahkan!'); window.location='tampil_anggota.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan anggota!');</script>";
    }
}
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-gray-800">Tambah Anggota Baru</h4>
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
                                <input type="text" class="form-control" value="<?= $id ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label>NIK <span class="text-danger">*</span></label>
                                <input type="text" name="nik" class="form-control" id="nikInput" pattern="\d{16}" inputmode="numeric" placeholder="16 digit angka" maxlength="16" required onchange="validateNIK(this)">
                                <small id="nikError" class="text-danger" style="display:none;">NIK harus tepat 16 digit angka</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="j_kel" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>No. HP / Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="no_tlp" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Keterangan</label>
                                <input type="text" name="ket" class="form-control">
                            </div>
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
                        <div class="mb-3">
                            <label>Foto Profil <span class="text-danger">*</span></label>
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                            <small class="text-muted">Format: JPG, PNG</small>
                        </div>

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
                            <i class="fa fa-save"></i> Simpan Data Anggota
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
    
    document.getElementById('buatAkunCheck').addEventListener('change', function() {
        var akunForm = document.getElementById('akunForm');
        var inputs = akunForm.querySelectorAll('input');
        if(this.checked) {
            akunForm.style.display = 'block';
            inputs.forEach(input => input.setAttribute('required', 'required'));
        } else {
            akunForm.style.display = 'none';
            inputs.forEach(input => input.removeAttribute('required'));
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>