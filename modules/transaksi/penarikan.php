<?php
include '../../config/koneksi.php';

// ===============================
// AJAX CEK SALDO (harus sebelum include header/sidebar agar response bersih)
// ===============================
if(isset($_GET['cek_saldo'])){

    $anggota_id = $_GET['anggota_id'];
    $id_jenis   = $_GET['id_jenis'];

    $query = mysqli_query($koneksi, "
        SELECT 
            SUM(
                CASE 
                    WHEN tipe='setoran' THEN jumlah
                    WHEN tipe='penarikan' THEN -jumlah
                    ELSE 0
                END
            ) as total_saldo
        FROM simpanan
        WHERE anggota_id='$anggota_id'
        AND id_jenis_simpanan='$id_jenis'
    ");

    $data = mysqli_fetch_assoc($query);

    echo $data['total_saldo'] ?? 0;
    exit;
}

include '../../includes/header.php';
include '../../includes/sidebar.php';

// ambil data
$anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
$jenis   = mysqli_query($koneksi, "SELECT * FROM jenis_simpanan WHERE status='aktif'");

// kode transaksi
$tgl = date('Ymd');

$cek = mysqli_query($koneksi, "
    SELECT MAX(kode_transaksi) as kode 
    FROM simpanan 
    WHERE kode_transaksi LIKE 'TAR-$tgl%'
");

$data_kode = mysqli_fetch_assoc($cek);

$urutan = 1;

if($data_kode['kode']){

    $ambil = substr($data_kode['kode'], -4);
    $urutan = (int)$ambil + 1;
}

$kode_transaksi = "TAR-$tgl-" . sprintf("%04d", $urutan);

// ===============================
// PROSES SIMPAN
// ===============================
if(isset($_POST['simpan'])){

    $anggota_id = $_POST['anggota_id'];
    $id_jenis   = $_POST['id_jenis'];
    $jumlah     = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];

    // cek saldo
    $saldo = mysqli_query($koneksi, "
        SELECT 
            SUM(
                CASE 
                    WHEN tipe='setoran' THEN jumlah
                    WHEN tipe='penarikan' THEN -jumlah
                    ELSE 0
                END
            ) as total_saldo
        FROM simpanan
        WHERE anggota_id='$anggota_id'
        AND id_jenis_simpanan='$id_jenis'
    ");

    $dataSaldo = mysqli_fetch_assoc($saldo);

    $total_saldo = $dataSaldo['total_saldo'] ?? 0;

    if($anggota_id == "" || $id_jenis == "" || $jumlah == ""){

        echo "<script>alert('Data belum lengkap!');</script>";

    } elseif($jumlah > $total_saldo){

        echo "<script>
            alert('Saldo simpanan tidak mencukupi!');
        </script>";

    } else {

        mysqli_query($koneksi, "
            INSERT INTO simpanan
            (
                kode_transaksi,
                tanggal,
                anggota_id,
                id_jenis_simpanan,
                tipe,
                jumlah,
                keterangan
            )
            VALUES
            (
                '$kode_transaksi',
                NOW(),
                '$anggota_id',
                '$id_jenis',
                'penarikan',
                '$jumlah',
                '$keterangan'
            )
        ");

        echo "<script>
            alert('Penarikan berhasil');
            location='koreksi_setoran.php';
        </script>";
    }
}
?>

<h4 class="mb-3">Form Penarikan Simpanan</h4>

<form method="post">

    <!-- KODE -->
    <div class="mb-3">
        <label>Kode Transaksi</label>

        <input type="text"
               class="form-control form-control-sm"
               value="<?= $kode_transaksi ?>"
               readonly>
    </div>

    <div class="row">

        <!-- KIRI -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Anggota</label>

                <select name="anggota_id"
                        id="anggota_id"
                        class="form-control form-control-sm"
                        required>

                    <option value="">-- Pilih Anggota --</option>

                    <?php while($a = mysqli_fetch_assoc($anggota)): ?>

                        <option value="<?= intval(preg_replace('/[^0-9]/', '', $a['id_anggota'])) ?>">
                            <?= $a['id_anggota'] ?> - <?= $a['nama'] ?>
                        </option>

                    <?php endwhile; ?>

                </select>
            </div>

            <div class="mb-2">
                <label>Jenis Simpanan</label>

                <select name="id_jenis"
                        id="id_jenis"
                        class="form-control form-control-sm"
                        required>

                    <option value="">-- Pilih Jenis --</option>

                    <?php while($j = mysqli_fetch_assoc($jenis)): ?>

                        <option value="<?= $j['id'] ?>">
                            <?= $j['nama_jenis'] ?>
                        </option>

                    <?php endwhile; ?>

                </select>
            </div>

        </div>

        <!-- KANAN -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Jumlah Penarikan</label>

                <input type="number"
                       name="jumlah"
                       class="form-control form-control-sm"
                       required>

                <!-- INFO SALDO -->
                <small class="text-muted" id="infoSaldo">
                    Pilih anggota dan jenis simpanan
                </small>
            </div>

            <div class="mb-2">
                <label>Keterangan</label>

                <textarea name="keterangan"
                          class="form-control form-control-sm"></textarea>
            </div>

        </div>

    </div>

    <br>

    <button type="submit"
            name="simpan"
            class="btn btn-danger btn-sm">
        PROSES PENARIKAN
    </button>

    <a href="koreksi_setoran.php"
       class="btn btn-secondary btn-sm">
       Kembali
    </a>

</form>

<script>

function cekSaldo(){

    let elmAnggota = document.getElementById('anggota_id');
    let elmJenis   = document.getElementById('id_jenis');
    let anggota    = elmAnggota.value;
    let jenis      = elmJenis.value;
    let infoEl     = document.getElementById('infoSaldo');

    if(anggota != '' && jenis != ''){

        let txtAnggota = elmAnggota.options[elmAnggota.selectedIndex].text.split('-').pop().trim();
        let txtJenis   = elmJenis.options[elmJenis.selectedIndex].text.trim();

        infoEl.innerHTML = 'Memuat saldo...';

        fetch('penarikan.php?cek_saldo=1&anggota_id=' + anggota + '&id_jenis=' + jenis)
        .then(response => response.text())
        .then(data => {

            let saldo = parseFloat(data) || 0;

            infoEl.innerHTML =
                'Saldo tersedia milik <strong>' + txtAnggota + '</strong> (' + txtJenis + ') : ' +
                '<br><span class="badge text-bg-success mt-1" style="font-size:13px;">Rp ' + saldo.toLocaleString('id-ID') + '</span>';

        });

    } else {
        infoEl.innerHTML = 'Pilih anggota dan jenis simpanan';
    }
}

document.getElementById('anggota_id').addEventListener('change', cekSaldo);
document.getElementById('id_jenis').addEventListener('change', cekSaldo);

</script>

<?php include '../../includes/footer.php'; ?>