<?php
session_start();
// Cek login dan role
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

// Boleh diakses admin HANYA
if ($_SESSION['role'] != 'admin') {
    echo "Akses Ditolak! Halaman ini hanya untuk Admin.";
    exit;
}

include '../../config/koneksi.php';

// Pagination variables
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Count total records
$result_count = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pinjaman WHERE status IN ('menunggu', 'diajukan')");
$row_count = mysqli_fetch_assoc($result_count);
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $limit);

function page_url($p) {
    $get = $_GET;
    $get['page'] = $p;
    return '?' . http_build_query($get);
}

// Menangani Aksi Persetujuan / Penolakan
if (isset($_GET['aksi']) && isset($_GET['kode'])) {
    $aksi = $_GET['aksi'];
    $kode = $_GET['kode'];
    
    // id_admin yang meng-ACC
    $id_admin = isset($_SESSION['id_user']) ? intval(preg_replace('/[^0-9]/', '', $_SESSION['id_user'])) : 1; 
    $tgl_acc = date('Y-m-d H:i:s');
    
    if ($aksi == 'setuju') {
        $query = "UPDATE pinjaman SET status='disetujui', acc_oleh='$id_admin', tanggal_acc='$tgl_acc' WHERE kode_pinjaman='$kode'";
        mysqli_query($koneksi, $query);
        echo "<script>alert('Pinjaman disetujui!'); window.location='persetujuan_pengajuan_adm.php';</script>";
        exit;
    }
}

// Menangani Aksi Tolak dari Modal
if (isset($_POST['aksi']) && $_POST['aksi'] == 'tolak' && isset($_POST['kode'])) {
    $kode = mysqli_real_escape_string($koneksi, $_POST['kode']);
    $alasan = mysqli_real_escape_string($koneksi, $_POST['alasan_penolakan']);
    
    // id_admin yang meng-ACC
    $id_admin = isset($_SESSION['id_user']) ? intval(preg_replace('/[^0-9]/', '', $_SESSION['id_user'])) : 1; 
    $tgl_acc = date('Y-m-d H:i:s');
    
    // Validasi alasan tidak boleh kosong
    if (empty($alasan)) {
        $error_tolak = "Alasan penolakan harus diisi!";
    } else {
        $query = "UPDATE pinjaman SET status='ditolak', acc_oleh='$id_admin', tanggal_acc='$tgl_acc', alasan_penolakan='$alasan' WHERE kode_pinjaman='$kode'";
        if(mysqli_query($koneksi, $query)) {
            echo "<script>alert('Pinjaman ditolak dengan alasan: " . addslashes($alasan) . "'); window.location='persetujuan_pengajuan_adm.php';</script>";
            exit;
        } else {
            $error_tolak = "Error: " . mysqli_error($koneksi);
        }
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
    <h4 class="mb-4">Persetujuan Pengajuan Pinjaman</h4>

    <?php if(isset($error_tolak)): ?>
        <div class="alert alert-danger"><?= $error_tolak ?></div>
    <?php endif; ?>

      <!-- Search Input -->
                <input type="text" id="searchInput" class="form-control mb-3 w-25" placeholder="Cari data...">
    

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped table-hover text-sm" id="tabelPersetujuanPengajuan">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Pinjaman</th>
                            <th>Anggota</th>
                            <th>Jenis Pinjaman</th>
                            <th>Nominal</th>
                            <th>Bunga</th>
                            <th>Tenor</th>
                            <th>Diajukan Oleh</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil pengajuan pinjaman yang menunggu
                        $q_persetujuan = mysqli_query($koneksi, "
                            SELECT p.*, a.nama as nama_anggota, jp.nama_jenis, pt.nama as nama_petugas
                            FROM pinjaman p 
                            LEFT JOIN anggota a ON a.id_anggota = p.id_anggota
                            LEFT JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id 
                            LEFT JOIN petugas_koperasi pt ON pt.id_petugas = p.id_petugas
                            WHERE p.status IN ('menunggu', 'diajukan')
                            ORDER BY p.id DESC
                            LIMIT $limit OFFSET $offset
                        ");
                        
                        if (mysqli_num_rows($q_persetujuan) > 0):
                            while($row = mysqli_fetch_assoc($q_persetujuan)):
                            ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($row['kode_pinjaman']) ?></strong><br>
                                    <small class="text-muted">Tgl: <?= date('d-m-Y', strtotime($row['tanggal_pengajuan'])) ?></small>
                                </td>
                                <td><?= htmlspecialchars($row['nama_anggota'] ? $row['nama_anggota'] : 'ID '.$row['id_anggota']) ?></td>
                                <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                                <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($row['bunga']) ?> </td>
                                <td><?= htmlspecialchars($row['tenor']) ?> Bln</td>
                                <td><?= htmlspecialchars($row['diajukan_oleh'] ? $row['diajukan_oleh'] : ($row['nama_petugas'] ? $row['nama_petugas'] : ($row['id_petugas'] ? 'ID '.$row['id_petugas'] : '-'))) ?></td>
                                <td>
                                    <?php if(!empty($row['keterangan'])): ?>
                                        <small><?= htmlspecialchars($row['keterangan']) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted"><small>-</small></span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge text-bg-warning">Diajukan</span></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="?aksi=setuju&kode=<?= $row['kode_pinjaman'] ?>" class="bi bi-check2-square text-white btn btn-sm btn-success" onclick="return confirm('Apakah Anda yakin ingin menyetujui pinjaman ini?')"></a>
                                        <button type="button" class="bi bi-x-square text-white btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalPenolakan" data-kode="<?= $row['kode_pinjaman'] ?>" title="Tolak Pinjaman"></button>
                                    </div>
                                </td>
                            </tr>
                            <?php 
                            endwhile;
                        else:
                            ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted">Belum ada pengajuan pinjaman yang menunggu persetujuan</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>  

    </div>
</div>

<!-- Modal Penolakan Pinjaman -->
<div class="modal fade" id="modalPenolakan" tabindex="-1" aria-labelledby="modalPenolakanLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h1 class="modal-title fs-5" id="modalPenolakanLabel">Tolak Pengajuan Pinjaman</h1>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formPenolakan" method="post">
        <input type="hidden" name="aksi" value="tolak">
        <input type="hidden" id="kodePinjamanHidden" name="kode" value="">
        
        <div class="modal-body">
          <label for="alasanPenolakanInput" class="form-label"><strong>Alasan Penolakan:</strong></label>
          <textarea id="alasanPenolakanInput" name="alasan_penolakan" class="form-control" rows="4" placeholder="Masukkan alasan penolakan..." required></textarea>
          <small class="text-muted d-block mt-2">Alasan penolakan akan ditampilkan di riwayat pengajuan pinjaman</small>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger" onclick="konfirmasiPenolakan()">Tolak Pinjaman</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tabelPersetujuanPengajuan tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});

// Modal Penolakan
document.addEventListener('DOMContentLoaded', function() {
    let modalPenolakan = document.getElementById('modalPenolakan');
    if(modalPenolakan) {
        modalPenolakan.addEventListener('show.bs.modal', function(e) {
            let button = e.relatedTarget;
            let kode = button.getAttribute('data-kode');
            document.getElementById('kodePinjamanHidden').value = kode;
            document.getElementById('alasanPenolakanInput').value = '';
            document.getElementById('alasanPenolakanInput').focus();
        });
    }
});

function konfirmasiPenolakan() {
    let alasan = document.getElementById('alasanPenolakanInput').value.trim();
    
    if(alasan === '') {
        alert('Alasan penolakan harus diisi!');
        document.getElementById('alasanPenolakanInput').focus();
        return false;
    }
    
    if(!confirm('Apakah Anda yakin ingin menolak pinjaman ini?\n\nAlasan: ' + alasan)) {
        return false;
    }
    
    document.getElementById('formPenolakan').submit();
    return false;
}
</script>

<?php include '../../includes/footer.php'; ?>
