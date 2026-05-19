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
    } elseif ($aksi == 'tolak') {
        $query = "UPDATE pinjaman SET status='ditolak', acc_oleh='$id_admin', tanggal_acc='$tgl_acc' WHERE kode_pinjaman='$kode'";
        mysqli_query($koneksi, $query);
        echo "<script>alert('Pinjaman ditolak!'); window.location='persetujuan_pengajuan_adm.php';</script>";
        exit;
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

      <!-- Search Input -->
                <input type="text" id="searchInput" class="form-control mb-3 w-25" placeholder="Cari data...">
    

    <div class="card shadow-sm">
        <div class="card-body">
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
                        ");
                        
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
                            <td><span class="badge text-bg-warning">Diajukan</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="?aksi=setuju&kode=<?= $row['kode_pinjaman'] ?>" class="bi bi-check2-square text-white btn btn-sm btn-success" onclick="return confirm('Apakah Anda yakin ingin menyetujui pinjaman ini?')"></a>
                                    <a href="?aksi=tolak&kode=<?= $row['kode_pinjaman'] ?>" class="bi bi-x-square text-white btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menolak pinjaman ini?')"></a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>  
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
</script>

<?php include '../../includes/footer.php'; ?>
