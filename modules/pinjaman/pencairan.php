<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

// Aksi Pencairan
if (isset($_GET['aksi']) && $_GET['aksi'] == 'cair' && isset($_GET['id'])) {
    $id_pinjaman = intval($_GET['id']);
    $id_user = isset($_SESSION['id_user']) ? preg_replace('/[^0-9]/', '', $_SESSION['id_user']) : 1;
    
    // Ambil data pinjaman
    $qPinjaman = mysqli_query($koneksi, "SELECT * FROM pinjaman WHERE id='$id_pinjaman' AND status='disetujui'");
    if(mysqli_num_rows($qPinjaman) > 0){
        $data = mysqli_fetch_assoc($qPinjaman);
        
        $nominal = floatval($data['jumlah']);
        $bunga_persen = floatval($data['bunga']);
        $tenor = intval($data['tenor']);
        
        // Asumsi Bunga Flat Koperasi
        // Total Bunga = (Nominal * (Bunga/100)) * Tenor
        $bunga_perbulan = ($nominal * ($bunga_persen / 100));
        $total_bunga = $bunga_perbulan * $tenor;
        $total_pinjaman = $nominal + $total_bunga;
        $cicilan_perbulan = $total_pinjaman / $tenor;
        
        $pokok_perbulan = $nominal / $tenor;
        
        $tgl_cair = date('Y-m-d H:i:s');
        
        // Update tabel pinjaman
        mysqli_query($koneksi, "UPDATE pinjaman SET 
            status='dicairkan', 
            tanggal_pencairan='$tgl_cair', 
            dicairkan_oleh='$id_user',
            total_bunga='$total_bunga',
            total_pinjaman='$total_pinjaman',
            cicilan_perbulan='$cicilan_perbulan',
            sisa_pinjaman='$total_pinjaman'
            WHERE id='$id_pinjaman'");
            
        // Generate tabel angsuran
        for($i=1; $i<=$tenor; $i++){
            $jatuh_tempo = date('Y-m-d', strtotime("+$i month", strtotime($tgl_cair)));
            
            // Fix pembulatan / sisa receh (opsional, tapi pakai cicilan_perbulan langsung cukup)
            $angsuran_pokok = $pokok_perbulan;
            $angsuran_bunga = $bunga_perbulan;
            $angsuran_total = $cicilan_perbulan;
            
            mysqli_query($koneksi, "INSERT INTO angsuran (id_pinjaman, angsuran_ke, jatuh_tempo, pokok, bunga, total_angsuran, status_bayar) 
                VALUES ('$id_pinjaman', '$i', '$jatuh_tempo', '$angsuran_pokok', '$angsuran_bunga', '$angsuran_total', 'belum_bayar')");
        }
        
        echo "<script>alert('Pinjaman berhasil dicairkan. Angsuran telah digenerate otomatis!'); window.location='pencairan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Pinjaman tidak valid atau sudah dicairkan!'); window.location='pencairan.php';</script>";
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
    <h4 class="mb-4">Pencairan Dana Pinjaman</h4>

    <!-- Search Input -->
                <input type="text" id="searchInput" class="form-control mb-3 w-25" placeholder="Cari data...">
                

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped table-hover text-sm" id="tabelPencairan">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Pinjaman</th>
                            <th>Anggota</th>
                            <th>Jenis Pinjaman</th>
                            <th>Nominal</th>
                            <th>Tenor</th>
                            <th>Tgl Pengajuan</th>
                            <th>Tgl ACC</th>
                            <th>Status</th>
                            <?php if ($role == 'admin'): ?>
                            <th>Aksi</th>
                            <?php endif; ?>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($koneksi, "
                            SELECT p.*, a.nama as nama_anggota, jp.nama_jenis 
                            FROM pinjaman p 
                            LEFT JOIN anggota a ON a.id_anggota = p.id_anggota
                            LEFT JOIN jenis_pinjaman jp ON p.id_jenis_pinjaman = jp.id 
                            WHERE p.status = 'disetujui'
                            ORDER BY p.id DESC
                        ");
                        
                        while($row = mysqli_fetch_assoc($q)):
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['kode_pinjaman']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_anggota'] ? $row['nama_anggota'] : 'ID '.$row['id_anggota']) ?></td>
                            <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                            <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($row['tenor']) ?> Bln</td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_pengajuan'])) ?></td>
                            <td><?= $row['tanggal_acc'] ? date('d-m-Y', strtotime($row['tanggal_acc'])) : '-' ?></td>
                            <td>
                                <?php if($row['status'] == 'dicairkan'): ?>
                                    <span class="badge text-bg-success">Sudah Dicairkan</span>
                                <?php else: ?>
                                    <span class="badge text-bg-warning">Disetujui</span>
                                <?php endif; ?>
                            </td>
                            <?php if ($role == 'admin'): ?>
                            <td>
                                <?php if($row['status'] == 'disetujui'): ?>
                                    <a href="?aksi=cair&id=<?= $row['id'] ?>" class="btn btn-sm btn-success bi bi-cash text-white text-nowrap" 
                                    onclick="return confirm('Apakah Anda yakin ingin mencairkan dana ini? Hal ini akan memproses pencairan dan otomatis men-generate tabel angsuran.')">
                                    </a>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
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
    let rows = document.querySelectorAll("#tabelPencairan tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

<?php include '../../includes/footer.php'; ?>
