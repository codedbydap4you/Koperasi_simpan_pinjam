<?php
session_start();
// Cek login dan role
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

// Boleh diakses admin atau petugas
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas') {
    echo "Akses Ditolak!";
    exit;
}

include '../../config/koneksi.php';

// Proses simpan pengajuan
if (isset($_POST['simpan'])) {
    $kode_pinjaman = $_POST['kode_pinjaman'];
    $id_anggota = $_POST['id_anggota']; // ini akan berupa angka (1, 2, dst)
    $id_jenis_pinjaman = $_POST['id_jenis_pinjaman'];
    $jumlah = $_POST['nominal'];
    $tenor = $_POST['tenor'];
    $keterangan = isset($_POST['keterangan']) ? mysqli_real_escape_string($koneksi, $_POST['keterangan']) : '';

    $tgl_pengajuan = date('Y-m-d');
    
    // Mengambil id_petugas dari tabel users (misal P002)
    $id_usr = $_SESSION['id_user'] ?? '';
    $q_usr_ptg = mysqli_query($koneksi, "SELECT id_petugas FROM users WHERE id_user='$id_usr'");
    $d_usr_ptg = mysqli_fetch_assoc($q_usr_ptg);
    $id_petugas = $d_usr_ptg['id_petugas'] ?? '';

    // Ambil bunga dan limit dari jenis pinjaman
    $q_jenis = mysqli_query($koneksi, "SELECT bunga, max_pinjaman, tenor_max FROM jenis_pinjaman WHERE id='$id_jenis_pinjaman'");
    $d_jenis = mysqli_fetch_assoc($q_jenis);
    $bunga = $d_jenis['bunga'];
    $max_pinjaman = $d_jenis['max_pinjaman'];
    $tenor_max = $d_jenis['tenor_max'];

    // Validasi input
    if ($jumlah <= 0 || $tenor <= 0) {
        $error = "Gagal: Nominal dan tenor harus lebih dari 0.";
    } elseif ($jumlah > $max_pinjaman) {
        $error = "Gagal: Nominal pinjaman melebihi batas maksimal (Rp " . number_format($max_pinjaman, 0, ',', '.') . ") untuk jenis ini.";
    } elseif ($tenor > $tenor_max) {
        $error = "Gagal: Tenor melebihi batas maksimal (" . $tenor_max . " bulan) untuk jenis ini.";
    } else {
        $status = 'menunggu'; // Sesuai enum di DB ('menunggu' = diajukan)

        $query = "INSERT INTO pinjaman (kode_pinjaman, id_anggota, id_jenis_pinjaman, id_petugas, jumlah, tenor, bunga, tanggal_pengajuan, status, keterangan) 
                  VALUES ('$kode_pinjaman', '$id_anggota', '$id_jenis_pinjaman', '$id_petugas', '$jumlah', '$tenor', '$bunga', '$tgl_pengajuan', '$status', '$keterangan')";
                  
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Berhasil mengajukan pinjaman!'); window.location='pengajuan.php';</script>";
            exit;
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    }
}

// Generate Kode Pinjaman Otomatis (Format: PJM-YYYYMMDD-XXXX)
$tgl_sekarang = date('Ymd');
$q_kode = mysqli_query($koneksi, "SELECT MAX(RIGHT(kode_pinjaman, 4)) as kode_max FROM pinjaman WHERE kode_pinjaman LIKE 'PJM-$tgl_sekarang-%'");
$data_kode = mysqli_fetch_assoc($q_kode);
$kode_urut = (int) $data_kode['kode_max'];
$kode_urut++;
$kode_otomatis = "PJM-" . $tgl_sekarang . "-" . sprintf("%04s", $kode_urut);

// Ambil Nama Petugas
$nama_petugas_pengaju = $_SESSION['username'] ?? 'Sistem';
if (isset($_SESSION['id_user'])) {
    $id_usr = $_SESSION['id_user'];
    $q_ptg = mysqli_query($koneksi, "SELECT p.nama FROM users u JOIN petugas_koperasi p ON u.id_petugas = p.id_petugas WHERE u.id_user='$id_usr'");
    if ($q_ptg && mysqli_num_rows($q_ptg) > 0) {
        $d_ptg = mysqli_fetch_assoc($q_ptg);
        $nama_petugas_pengaju = $d_ptg['nama'];
    }
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>
<style>
       .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
    }
</style>

<div class="container-fluid">
    <h4 class="mb-4">Pengajuan Pinjaman</h4>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="POST">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Pinjaman</label>
                        <input type="text" name="kode_pinjaman" class="form-control" value="<?= $kode_otomatis ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Pengajuan</label>
                        <input type="text" class="form-control" value="<?= date('d-m-Y') ?>" readonly>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Anggota</label>
                        <select name="id_anggota" class="form-select" required>
                            <option value="">-- Pilih Anggota --</option>
                            <?php 
                            $q_anggota = mysqli_query($koneksi, "SELECT * FROM anggota WHERE status='aktif'");
                            while($a = mysqli_fetch_assoc($q_anggota)){
                                echo "<option value='{$a['id_anggota']}'>{$a['id_anggota']} - {$a['nama']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis Pinjaman</label>
                        <select name="id_jenis_pinjaman" id="id_jenis_pinjaman" class="form-select" required>
                            <option value="">-- Pilih Jenis Pinjaman --</option>
                            <?php 
                            $q_jp = mysqli_query($koneksi, "SELECT * FROM jenis_pinjaman WHERE status='aktif'");
                            while($jp = mysqli_fetch_assoc($q_jp)){
                                echo "<option value='{$jp['id']}' data-max-pinjaman='{$jp['max_pinjaman']}' data-max-tenor='{$jp['tenor_max']}'>{$jp['nama_jenis']} (Max: Rp ".number_format($jp['max_pinjaman'],0,',','.').", Tenor: {$jp['tenor_max']}bln)</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nominal Pinjaman</label>
                        <input type="number" name="nominal" id="input_nominal" class="form-control" required min="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tenor (Bulan)</label>
                        <input type="number" name="tenor" id="input_tenor" class="form-control" required min="1">
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Petugas Pengaju</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($nama_petugas_pengaju) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="1" placeholder="Opsional..."></textarea>
                    </div>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">Simpan Pengajuan</button>
            </form>
        </div>
    </div>

    <h5 class="mb-3">Riwayat Pengajuan</h5>
            <div class="table-responsive">
                <!-- Search Input -->
                <input type="text" id="searchInput" class="form-control mb-3 w-25" placeholder="Cari data...">
                
                <table class="table table-sm table-bordered table-striped text-sm" id="tabelPengajuan">
                    <thead>
                        <tr>
                            <th>Kode Pinjaman</th>
                            <th>Anggota</th>
                            <th>Jenis Pinjaman</th>
                            <th>Nominal</th>
                            <th>Tenor</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Alasan Penolakan</th>
                            <th>Tgl Pengajuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Menampilkan data dengan Join
                        $q_riwayat = mysqli_query($koneksi, "
                            SELECT p.*, a.nama as nama_anggota, jp.nama_jenis 
                            FROM pinjaman p 
                            LEFT JOIN anggota a ON a.id_anggota = p.id_anggota
                            LEFT JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id 
                            WHERE p.status IN ('menunggu', 'disetujui', 'ditolak')
                            ORDER BY p.id DESC
                        ");
                        
                        while($row = mysqli_fetch_assoc($q_riwayat)):
                            $status_badge = 'text-bg-warning';
                            $status_text = 'Diajukan';
                            
                            if ($row['status'] == 'disetujui' || $row['status'] == 'dicairkan') {
                                $status_badge = 'text-bg-success';
                                $status_text = ucfirst($row['status']);
                            } elseif ($row['status'] == 'ditolak') {
                                $status_badge = 'text-bg-danger';
                                $status_text = 'Ditolak';
                            }
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['kode_pinjaman']) ?></td>
                            <td><?= htmlspecialchars($row['nama_anggota'] ? $row['nama_anggota'] : 'Anggota '.$row['id_anggota']) ?></td>
                            <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                            <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($row['tenor']) ?> Bulan</td>
                            <td>
                                <?php if(!empty($row['keterangan'])): ?>
                                    <small><?= htmlspecialchars($row['keterangan']) ?></small>
                                <?php else: ?>
                                    <span class="text-muted"><small>-</small></span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge <?= $status_badge ?>"><?= $status_text ?></span></td>
                            <td>
                                <?php if($row['status'] == 'ditolak' && !empty($row['alasan_penolakan'])): ?>
                                    <span class="text-danger"><small><?= htmlspecialchars($row['alasan_penolakan']) ?></small></span>
                                <?php elseif($row['status'] == 'ditolak'): ?>
                                    <span class="text-muted"><small>-</small></span>
                                <?php else: ?>
                                    <span class="text-muted"><small>-</small></span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_pengajuan'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
</div>

<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tabelPengajuan tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});

document.getElementById('id_jenis_pinjaman').addEventListener('change', function() {
    let selectedOption = this.options[this.selectedIndex];
    let nominalInput = document.getElementById('input_nominal');
    let tenorInput = document.getElementById('input_tenor');
    
    if(selectedOption.value) {
        let maxPinjaman = selectedOption.getAttribute('data-max-pinjaman');
        let maxTenor = selectedOption.getAttribute('data-max-tenor');
        
        nominalInput.max = maxPinjaman;
        tenorInput.max = maxTenor;
        
        let formattedMax = new Intl.NumberFormat('id-ID').format(maxPinjaman);
        nominalInput.placeholder = "Maksimal: Rp " + formattedMax;
        tenorInput.placeholder = "Maksimal: " + maxTenor + " Bulan";
    } else {
        nominalInput.removeAttribute('max');
        tenorInput.removeAttribute('max');
        nominalInput.placeholder = "";
        tenorInput.placeholder = "";
    }
});
</script>

<?php include '../../includes/footer.php'; ?>
