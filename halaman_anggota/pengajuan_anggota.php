<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'anggota') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

// Ambil id_anggota
$id_user = $_SESSION['id_user'] ?? '';
$qUser = mysqli_query($koneksi, "SELECT id_anggota FROM users WHERE id_user = '$id_user'");
$rUser = mysqli_fetch_assoc($qUser);
$id_ref = $_SESSION['id_ref'] ?? $rUser['id_anggota'] ?? null;

if (!$id_ref) {
    die("Data anggota tidak ditemukan.");
}

$id_anggota_int = intval(preg_replace('/[^0-9]/', '', (string)$id_ref));

// Ambil data anggota untuk ditampilkan namanya
$qAnggota = mysqli_query($koneksi, "SELECT nama FROM anggota WHERE id_anggota = '$id_ref'");
$dAnggota = mysqli_fetch_assoc($qAnggota);
$nama_anggota = $dAnggota['nama'] ?? 'Anggota';

$pesan = '';
$pesan_jenis = '';

// Proses Submit
if (isset($_POST['ajukan'])) {
    $kode_pinjaman = $_POST['kode_pinjaman'];
    $id_jenis_pinjaman = $_POST['id_jenis_pinjaman'];
    $nominal = $_POST['nominal'];
    $tenor = $_POST['tenor'];
    $keterangan = $_POST['keterangan'];
    
    // Validasi basic
    if (empty($nominal) || empty($tenor) || empty($id_jenis_pinjaman)) {
        $pesan = "Semua field bertanda * wajib diisi!";
        $pesan_jenis = "danger";
    } else {
        // Ambil info jenis pinjaman (bunga, max_pinjaman, tenor_max)
        $qJenis = mysqli_query($koneksi, "SELECT bunga, max_pinjaman, tenor_max FROM jenis_pinjaman WHERE id = '$id_jenis_pinjaman'");
        if ($dJenis = mysqli_fetch_assoc($qJenis)) {
            $bunga = $dJenis['bunga'];
            
            if ($nominal > $dJenis['max_pinjaman']) {
                $pesan = "Nominal melebihi batas maksimal (Rp " . number_format($dJenis['max_pinjaman'], 0, ',', '.') . ")";
                $pesan_jenis = "danger";
            } elseif ($tenor > $dJenis['tenor_max']) {
                $pesan = "Tenor melebihi batas maksimal (" . $dJenis['tenor_max'] . " bulan)";
                $pesan_jenis = "danger";
            } else {
                $tgl_pengajuan = date('Y-m-d');
                $status = 'diajukan';
                $diajukan_oleh = 'anggota sendiri';
                
                // Simpan ke database menggunakan prepared statement
                $stmt = mysqli_prepare($koneksi, "INSERT INTO pinjaman (kode_pinjaman, id_anggota, id_jenis_pinjaman, jumlah, tenor, bunga, tanggal_pengajuan, status, diajukan_oleh) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssisidsss", $kode_pinjaman, $id_ref, $id_jenis_pinjaman, $nominal, $tenor, $bunga, $tgl_pengajuan, $status, $diajukan_oleh);
                
                if (mysqli_stmt_execute($stmt)) {
                    $pesan = "Pengajuan pinjaman berhasil dikirim dan menunggu persetujuan.";
                    $pesan_jenis = "success";
                } else {
                    $pesan = "Terjadi kesalahan: " . mysqli_error($koneksi);
                    $pesan_jenis = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            $pesan = "Jenis pinjaman tidak valid.";
            $pesan_jenis = "danger";
        }
    }
}

// Generate Kode Pinjaman Otomatis (Format: PJM-YYYYMMDD-XXXX)
$tgl_sekarang = date('Ymd');
$q_kode = mysqli_query($koneksi, "SELECT MAX(RIGHT(kode_pinjaman, 4)) as kode_max FROM pinjaman WHERE kode_pinjaman LIKE 'PJM-$tgl_sekarang-%'");
$data_kode = mysqli_fetch_assoc($q_kode);
$kode_urut = (int) ($data_kode['kode_max'] ?? 0);
$kode_urut++;
$kode_otomatis = "PJM-" . $tgl_sekarang . "-" . sprintf("%04s", $kode_urut);

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .rounded-4 { border-radius: 1rem !important; }
    .card-shadow { box-shadow: 0 .5rem 1rem rgba(0,0,0,.05)!important; }
</style>

<div class="container-fluid py-4">
    
    <div class="d-flex align-items-center mb-4">
        <a href="pinjaman_saya.php" class="btn btn-outline-secondary rounded-circle me-3" style="width: 40px; height: 40px; padding: 7px 0;"><i class="fa-solid fa-arrow-left"></i></a>
        <h3 class="fw-bold text-dark mb-0">Ajukan Pinjaman</h3>
    </div>

    <?php if ($pesan): ?>
    <div class="alert alert-<?= $pesan_jenis ?> alert-dismissible fade show rounded-4" role="alert">
        <i class="fa-solid <?= $pesan_jenis == 'success' ? 'fa-check-circle' : 'fa-triangle-exclamation' ?> me-2"></i>
        <?= $pesan ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 card-shadow rounded-4">
                <div class="card-body p-4">
                    <form action="" method="POST">
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Kode Pinjaman</label>
                                <input type="text" name="kode_pinjaman" class="form-control bg-light" value="<?= htmlspecialchars($kode_otomatis) ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Tanggal Pengajuan</label>
                                <input type="text" class="form-control bg-light" value="<?= date('d-m-Y') ?>" readonly>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Nama Anggota</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($id_ref . ' - ' . $nama_anggota) ?>" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Jenis Pinjaman <span class="text-danger">*</span></label>
                            <select name="id_jenis_pinjaman" id="id_jenis_pinjaman" class="form-select form-select-lg fs-6" required>
                                <option value="">-- Pilih Jenis Pinjaman --</option>
                                <?php 
                                $qJenisList = mysqli_query($koneksi, "SELECT * FROM jenis_pinjaman WHERE status = 'aktif'");
                                while($jp = mysqli_fetch_assoc($qJenisList)){
                                    echo "<option value='{$jp['id']}' data-max-pinjaman='{$jp['max_pinjaman']}' data-max-tenor='{$jp['tenor_max']}'>{$jp['nama_jenis']} (Max: Rp ".number_format($jp['max_pinjaman'],0,',','.').", Tenor: {$jp['tenor_max']} bln)</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Nominal Pinjaman <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">Rp</span>
                                    <input type="number" name="nominal" id="input_nominal" class="form-control border-start-0 ps-0" required min="1" placeholder="0">
                                </div>
                                <div class="form-text mt-2" id="info_nominal"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary">Tenor <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="tenor" id="input_tenor" class="form-control border-end-0" required min="1" placeholder="0">
                                    <span class="input-group-text bg-light border-start-0">Bulan</span>
                                </div>
                                <div class="form-text mt-2" id="info_tenor"></div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="form-label fw-bold text-secondary">Keterangan / Keperluan</label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Tuliskan tujuan penggunaan pinjaman secara singkat..."></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="ajukan" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                                <i class="fa-solid fa-paper-plane me-2"></i> Ajukan Pinjaman
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card border-0 card-shadow rounded-4 bg-primary text-white">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-info me-2"></i> Informasi Penting</h5>
                    <p class="small mb-4 opacity-75">Harap perhatikan beberapa hal berikut sebelum mengajukan pinjaman:</p>
                    
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fa-solid fa-check-circle mt-1 me-3 text-warning"></i>
                            <div>Pengajuan akan diproses pada jam kerja oleh petugas koperasi.</div>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fa-solid fa-check-circle mt-1 me-3 text-warning"></i>
                            <div>Nominal pencairan dapat disesuaikan oleh pihak koperasi berdasarkan analisis kemampuan bayar.</div>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fa-solid fa-check-circle mt-1 me-3 text-warning"></i>
                            <div>Pastikan Anda tidak memiliki tunggakan pinjaman sebelumnya agar pengajuan mudah disetujui.</div>
                        </li>
                        <li class="d-flex align-items-start">
                            <i class="fa-solid fa-check-circle mt-1 me-3 text-warning"></i>
                            <div>Status pengajuan dapat Anda pantau melalui halaman "Pinjaman Saya".</div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('id_jenis_pinjaman').addEventListener('change', function() {
    let selectedOption = this.options[this.selectedIndex];
    let nominalInput = document.getElementById('input_nominal');
    let tenorInput = document.getElementById('input_tenor');
    let infoNominal = document.getElementById('info_nominal');
    let infoTenor = document.getElementById('info_tenor');
    
    if(selectedOption.value) {
        let maxPinjaman = selectedOption.getAttribute('data-max-pinjaman');
        let maxTenor = selectedOption.getAttribute('data-max-tenor');
        
        nominalInput.max = maxPinjaman;
        tenorInput.max = maxTenor;
        
        let formattedMax = new Intl.NumberFormat('id-ID').format(maxPinjaman);
        infoNominal.innerHTML = "<span class='text-muted small'><i class='fa-solid fa-circle-info me-1'></i>Maksimal: Rp " + formattedMax + "</span>";
        infoTenor.innerHTML = "<span class='text-muted small'><i class='fa-solid fa-circle-info me-1'></i>Maksimal: " + maxTenor + " Bulan</span>";
    } else {
        nominalInput.removeAttribute('max');
        tenorInput.removeAttribute('max');
        infoNominal.innerHTML = "";
        infoTenor.innerHTML = "";
    }
});
</script>

<?php include '../includes/footer.php'; ?>
