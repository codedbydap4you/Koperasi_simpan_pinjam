<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

$hari_ini = date('Y-m-d');

// 1. UPDATE OTOMATIS: Set angsuran lewat jatuh tempo menjadi 'terlambat' dan hitung hari_telat
mysqli_query($koneksi, "UPDATE angsuran SET 
    status_bayar = 'terlambat',
    hari_telat = DATEDIFF('$hari_ini', jatuh_tempo)
    WHERE jatuh_tempo < '$hari_ini' AND status_bayar != 'lunas'
");

// 2. PROSES PEMBAYARAN DENDA & ANGSURAN
if(isset($_POST['bayar_denda'])){
    $id_angsuran = intval($_POST['id_angsuran']);
    $id_pinjaman = intval($_POST['id_pinjaman']);
    $nominal_pokok_bunga = floatval($_POST['nominal_pokok_bunga']);
    $total_denda = floatval($_POST['total_denda']);
    $total_tagihan = floatval($_POST['total_tagihan']);
    
    $tgl_bayar = date('Y-m-d H:i:s');
    $id_petugas = isset($_SESSION['username']) ? $_SESSION['username'] : 'Sistem';

    // Update Angsuran
    mysqli_query($koneksi, "UPDATE angsuran SET 
        status_bayar = 'lunas',
        tanggal_bayar = '$tgl_bayar',
        denda = '$total_denda',
        nominal_dibayar = '$total_tagihan'
        WHERE id_angsuran = '$id_angsuran'
    ");

    // Insert Riwayat Denda (jika ada denda)
    if($total_denda > 0){
        mysqli_query($koneksi, "INSERT INTO denda_pembayaran (id_angsuran, tanggal_bayar, total_denda, dibayar_oleh) 
            VALUES ('$id_angsuran', '$tgl_bayar', '$total_denda', '$id_petugas')");
    }

    // Kurangi Sisa Pinjaman (Hanya kurangi sejumlah pokok+bunga, denda tidak mengurangi sisa pinjaman)
    mysqli_query($koneksi, "UPDATE pinjaman SET sisa_pinjaman = sisa_pinjaman - $nominal_pokok_bunga WHERE id = '$id_pinjaman'");

    // Cek Pelunasan
    $cekLunas = mysqli_query($koneksi, "SELECT sisa_pinjaman FROM pinjaman WHERE id = '$id_pinjaman'");
    $dLunas = mysqli_fetch_assoc($cekLunas);
    if($dLunas['sisa_pinjaman'] <= 0){
        mysqli_query($koneksi, "UPDATE pinjaman SET status = 'lunas' WHERE id = '$id_pinjaman'");
    }

    echo "<script>alert('Pembayaran Angsuran dan Denda Berhasil!'); window.location='denda.php';</script>";
    exit;
}

// 3. STATISTIK
$qStat = mysqli_query($koneksi, "
    SELECT 
        COUNT(*) as jml_tunggakan,
        SUM(total_angsuran) as total_belum_bayar,
        SUM((total_angsuran * 0.01) * hari_telat) as estimasi_denda
    FROM angsuran 
    WHERE status_bayar = 'terlambat'
");
$stat = mysqli_fetch_assoc($qStat);

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<style>
    .table-sm td, .table-sm th {
        font-size: 13px;
        padding: 6px;
        white-space: nowrap;
    }
</style>

<div class="container-fluid">
    <h4 class="mb-4">Manajemen Denda & Keterlambatan</h4>

    <!-- STATISTIK KARTU -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-left-danger">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Jumlah Tunggakan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($stat['jml_tunggakan'] ?? 0) ?> Transaksi</div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-left-warning">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Estimasi Denda Terkumpul</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($stat['estimasi_denda'] ?? 0, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-coins fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-left-info">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Pokok Tertunggak</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($stat['total_belum_bayar'] ?? 0, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DAFTAR TUNGGAKAN -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Angsuran Terlambat</h6>

             <!-- Search Input -->
                <input type="text" id="searchInput" class="form-control mb-3 w-25" placeholder="Cari data...">
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover text-sm" id="tabelDenda">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Pinjaman</th>
                            <th>Anggota</th>
                            <th>Angsuran Ke</th>
                            <th>Jatuh Tempo</th>
                            <th>Telat (Hari)</th>
                            <th>Pokok + Bunga</th>
                            <th>Denda</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $qTunggakan = mysqli_query($koneksi, "
                            SELECT angs.*, p.kode_pinjaman, a.nama as nama_anggota
                            FROM angsuran angs
                            JOIN pinjaman p ON angs.id_pinjaman = p.id
                            LEFT JOIN anggota a ON a.id_anggota = CONCAT('A', LPAD(p.id_anggota, 3, '0'))
                            WHERE angs.status_bayar = 'terlambat'
                            ORDER BY angs.jatuh_tempo ASC
                        ");

                        if(mysqli_num_rows($qTunggakan) > 0):
                            while($row = mysqli_fetch_assoc($qTunggakan)):
                                $pokok_bunga = $row['total_angsuran'];
                                $hari_telat = $row['hari_telat'];
                                // Rumus denda: total_angsuran * 1% * hari_telat
                                $denda = $pokok_bunga * 0.01 * $hari_telat;
                                $total_tagihan = $pokok_bunga + $denda;
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['kode_pinjaman']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                            <td class="text-center"><?= $row['angsuran_ke'] ?></td>
                            <td><span class="text-danger"><?= date('d M Y', strtotime($row['jatuh_tempo'])) ?></span></td>
                            <td class="text-center"><strong><?= $hari_telat ?></strong> hr</td>
                            <td>Rp <?= number_format($pokok_bunga, 0, ',', '.') ?></td>
                            <td class="text-danger">Rp <?= number_format($denda, 0, ',', '.') ?></td>
                            <td><strong>Rp <?= number_format($total_tagihan, 0, ',', '.') ?></strong></td>
                            <td><span class="badge text-bg-danger">Terlambat</span></td>
                            <td>
                                <form method="post" action="">
                                    <input type="hidden" name="id_angsuran" value="<?= $row['id_angsuran'] ?>">
                                    <input type="hidden" name="id_pinjaman" value="<?= $row['id_pinjaman'] ?>">
                                    <input type="hidden" name="nominal_pokok_bunga" value="<?= $pokok_bunga ?>">
                                    <input type="hidden" name="total_denda" value="<?= $denda ?>">
                                    <input type="hidden" name="total_tagihan" value="<?= $total_tagihan ?>">
                                    <button type="submit" name="bayar_denda" class="btn btn-sm btn-success text-nowrap" onclick="return confirm('Proses pembayaran tagihan senilai Rp <?= number_format($total_tagihan, 0, ',', '.') ?> ?')">
                                        <i class="fa fa-money-check"></i> Bayar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-3">Tidak ada data tunggakan / keterlambatan.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-danger { border-left: .25rem solid #dc3545!important; }
.border-left-warning { border-left: .25rem solid #ffc107!important; }
.border-left-info { border-left: .25rem solid #17a2b8!important; }
.text-gray-300 { color: #dddfeb!important; }
.text-gray-800 { color: #5a5c69!important; }
</style>

<script>
    document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tabelDenda tbody tr");
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

<?php include '../../includes/footer.php'; ?>
