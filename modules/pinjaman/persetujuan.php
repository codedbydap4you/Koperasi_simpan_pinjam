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
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="container-fluid">
    <h4 class="mb-4">Data Pinjaman Disetujui</h4>

        <!-- Search Input -->
                <input type="text" id="searchInput" class="form-control mb-3 w-25" placeholder="Cari data...">

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover text-sm" id="tabelpinjaman_disetujui">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Pinjaman</th>
                            <th>Anggota</th>
                            <th>Jenis Pinjaman</th>
                            <th>Nominal</th>
                            <th>Bunga</th>
                            <th>Tenor</th>
                            <th>Diajukan Oleh</th>
                            <th>ACC Oleh</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil seluruh pengajuan pinjaman yang SUDAH diproses
                        $q_persetujuan = mysqli_query($koneksi, "
                            SELECT p.*, a.nama as nama_anggota, jp.nama_jenis, pt.nama as nama_petugas
                            FROM pinjaman p 
                            LEFT JOIN anggota a ON a.id_anggota = CONCAT('A', LPAD(p.id_anggota, 3, '0'))
                            LEFT JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id 
                            LEFT JOIN petugas_koperasi pt ON pt.id_petugas = CONCAT('P', LPAD(p.id_petugas, 3, '0'))
                            WHERE p.status IN ('disetujui')
                            ORDER BY p.id DESC
                        ");
                        
                        while($row = mysqli_fetch_assoc($q_persetujuan)):
                            $status_badge = 'text-bg-secondary';
                            $status_text = ucfirst($row['status'] ?? 'Unknown');
                            if ($row['status'] == 'disetujui' || $row['status'] == 'dicairkan') {
                                $status_badge = 'text-bg-success';
                                $status_text = ucfirst($row['status']);
                            } elseif ($row['status'] == 'ditolak') {
                                $status_badge = 'text-bg-danger';
                                $status_text = 'Ditolak';
                            }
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
                            <td><?= htmlspecialchars($row['nama_petugas'] ? $row['nama_petugas'] : 'ID '.$row['id_petugas']) ?></td>
                            <td><?= htmlspecialchars($row['acc_oleh'] ? 'Admin '.$row['acc_oleh'] : '-') ?></td>
                            <td><span class="badge <?= $status_badge ?>"><?= $status_text ?></span></td>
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
    let rows = document.querySelectorAll("#tabelpinjaman_disetujui tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});

</script>

<?php include '../../includes/footer.php'; ?>
