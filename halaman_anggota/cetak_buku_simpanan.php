<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'anggota') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

// Ambil id_anggota format string & integer
$id_user = $_SESSION['id_user'] ?? '';
$qUser = mysqli_query($koneksi, "SELECT id_anggota FROM users WHERE id_user = '$id_user'");
$rUser = mysqli_fetch_assoc($qUser);
$id_ref = $_SESSION['id_ref'] ?? $rUser['id_anggota'] ?? null;
if (!$id_ref) {
    die("Data anggota tidak ditemukan.");
}
$id_anggota_int = intval(preg_replace('/[^0-9]/', '', (string)$id_ref));

// Ambil data anggota
$qAnggota = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = '$id_ref'");
$anggota = mysqli_fetch_assoc($qAnggota);

// Fungsi Format Tanggal Indo
function formatTanggalIndo($tanggal) {
    if (empty($tanggal)) return '-';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $split = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

// Ambil semua transaksi secara ASCENDING untuk menghitung running balance
$qRiwayatAsc = mysqli_query($koneksi, "
    SELECT s.*, js.nama_jenis
    FROM simpanan s
    JOIN jenis_simpanan js ON s.id_jenis_simpanan = js.id
    WHERE s.anggota_id = '$id_anggota_int'
    ORDER BY s.tanggal ASC, s.id ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Buku Simpanan - <?= htmlspecialchars($anggota['nama'] ?? '') ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif; 
            color: #000; 
            background: #fff; 
        }
        .buku-header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 3px double #000; 
            padding-bottom: 10px; 
        }
        .buku-title { 
            font-size: 24px; 
            font-weight: bold; 
            text-transform: uppercase; 
            margin-bottom: 5px; 
        }
        .info-table th { 
            width: 150px; 
            text-align: left; 
            padding: 3px 0;
        }
        .table-cetak th, .table-cetak td { 
            border: 1px solid #000; 
            padding: 5px 10px; 
        }
        .table-cetak th { 
            text-align: center; 
            background-color: #f0f0f0 !important; 
        }
        
        /* Print Configuration */
        @media print {
            body { 
                margin: 0; 
                padding: 15px; 
            }
            .no-print { display: none !important; }
            .table-cetak th { 
                background-color: #f0f0f0 !important; 
                -webkit-print-color-adjust: exact; 
                print-color-adjust: exact; 
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="container-fluid mt-3">
    
    <!-- Tombol Aksi (Tidak diprint) -->
    <div class="no-print mb-4 text-center">
        <button onclick="window.print()" class="btn btn-primary shadow-sm me-2">
            <i class="fa fa-print me-1"></i> Cetak Sekarang
        </button>
        <button onclick="window.close()" class="btn btn-secondary shadow-sm">
            <i class="fa fa-times me-1"></i> Tutup
        </button>
    </div>

    <!-- Header Cetak -->
    <div class="buku-header">
        <!-- Opsional: Jika ada logo, masukkan di sini -->
        <div class="buku-title">KOPERASI MU</div>
        <div>Buku Simpanan Anggota</div>
    </div>

    <!-- Info Anggota -->
    <table class="info-table mb-4">
        <tr>
            <th>Kode Anggota</th>
            <td>: <span class="fw-bold"><?= htmlspecialchars($id_ref) ?></span></td>
        </tr>
        <tr>
            <th>Nama Anggota</th>
            <td>: <span style="text-transform: uppercase; font-weight: bold;"><?= htmlspecialchars($anggota['nama'] ?? '') ?></span></td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>: <?= htmlspecialchars($anggota['alamat'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Tanggal Cetak</th>
            <td>: <?= formatTanggalIndo(date('Y-m-d')) ?></td>
        </tr>
    </table>

    <!-- Tabel Transaksi -->
    <table class="table table-cetak table-sm w-100">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode TRX</th>
                <th>Jenis Simpanan</th>
                <th>Setoran (Db)</th>
                <th>Penarikan (Kr)</th>
                <th>Saldo</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $running_balance = 0;
            
            if(mysqli_num_rows($qRiwayatAsc) > 0) {
                while($trx = mysqli_fetch_assoc($qRiwayatAsc)) {
                    $setoran = ($trx['tipe'] == 'setoran') ? $trx['jumlah'] : 0;
                    $penarikan = ($trx['tipe'] == 'penarikan') ? $trx['jumlah'] : 0;
                    
                    if($trx['tipe'] == 'setoran') {
                        $running_balance += $trx['jumlah'];
                    } else {
                        $running_balance -= $trx['jumlah'];
                    }
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center"><?= date('d/m/Y', strtotime($trx['tanggal'])) ?></td>
                        <td class="text-center"><?= htmlspecialchars($trx['kode_transaksi']) ?></td>
                        <td><?= htmlspecialchars($trx['nama_jenis']) ?></td>
                        <td class="text-end"><?= $setoran > 0 ? number_format($setoran, 0, ',', '.') : '-' ?></td>
                        <td class="text-end"><?= $penarikan > 0 ? number_format($penarikan, 0, ',', '.') : '-' ?></td>
                        <td class="text-end fw-bold"><?= number_format($running_balance, 0, ',', '.') ?></td>
                        <td class="text-center text-muted">System</td> <!-- Data petugas (bila ada) bisa diambil jika direlasikan -->
                    </tr>
                    <?php
                }
            } else {
                echo '<tr><td colspan="8" class="text-center fw-bold py-4">Belum ada transaksi simpanan</td></tr>';
            }
            ?>
        </tbody>
        
        <?php if(mysqli_num_rows($qRiwayatAsc) > 0): ?>
        <!-- Saldo Akhir -->
        <tfoot>
            <tr>
                <th colspan="6" class="text-end fw-bold">SALDO AKHIR KESELURUHAN :</th>
                <th class="text-end" style="font-size: 1.1em;"><?= number_format($running_balance, 0, ',', '.') ?></th>
                <th class="text-center text-muted">-</th>
            </tr>
        </tfoot>
        <?php endif; ?>
        
    </table>

</div>

</body>
</html>
