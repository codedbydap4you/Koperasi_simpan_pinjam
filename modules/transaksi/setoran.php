<?php
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

// ambil data
$anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
$jenis   = mysqli_query($koneksi, "SELECT * FROM jenis_simpanan WHERE status='aktif'");

// kode transaksi
$tgl = date('Ymd');
$cek = mysqli_query($koneksi, "SELECT MAX(kode_transaksi) as kode 
FROM simpanan 
WHERE kode_transaksi LIKE 'SET-$tgl%'");

$data_kode = mysqli_fetch_assoc($cek);

$urutan = 1;

if($data_kode['kode']){
    $ambil = substr($data_kode['kode'], -4);
    $urutan = (int)$ambil + 1;
}

$kode_transaksi = "SET-$tgl-" . sprintf("%04d", $urutan);

// simpan
if(isset($_POST['simpan'])){

    $anggota_id = $_POST['anggota_id'];
    $id_jenis   = $_POST['id_jenis'];
    $jumlah     = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];

    // ambil aturan min max dari jenis simpanan
    $qJenis = mysqli_query($koneksi, "SELECT * FROM jenis_simpanan WHERE id='$id_jenis'");
    $dJenis = mysqli_fetch_assoc($qJenis);

    $min_setoran = $dJenis['minimum'];
    $max_setoran = $dJenis['maksimum'];

    // validasi sederhana
    if($anggota_id == "" || $id_jenis == "" || $jumlah == ""){

        echo "<script>alert('Data belum lengkap!');</script>";

    } elseif($jumlah < $min_setoran){

        echo "<script>
            alert('Jumlah setoran minimal Rp " . number_format($min_setoran,0,',','.') . "');
        </script>";

    } elseif($max_setoran > 0 && $jumlah > $max_setoran){

        echo "<script>
            alert('Jumlah setoran maksimal Rp " . number_format($max_setoran,0,',','.') . "');
        </script>";

    } else {

        mysqli_query($koneksi, "INSERT INTO simpanan 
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
            'setoran',
            '$jumlah',
            '$keterangan'
        )");

        echo "<script>
            alert('Setoran berhasil');
            location='koreksi_setoran.php';
        </script>";
    }
}


?>

<h4 class="mb-3">Form Setoran Simpanan</h4>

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
                        class="form-control form-control-sm" 
                        required>

                    <option value="">-- Pilih Anggota --</option>

                    <?php while($d = mysqli_fetch_array($anggota)){ ?>

                        <option value="<?= $d['id'] ?>">
                            <?= $d['id_anggota'] ?> - <?= $d['nama'] ?>
                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="mb-2">
                <label>Jenis Simpanan</label>

                <select name="id_jenis" 
                        id="id_jenis"
                        class="form-control form-control-sm" 
                        required>

                    <option value="">-- Pilih Jenis --</option>

                    <?php while($j = mysqli_fetch_assoc($jenis)){ ?>

                        <option 
                            value="<?= $j['id'] ?>"
                            data-min="<?= $j['minimum'] ?>"
                            data-max="<?= $j['maksimum'] ?>"
                        >
                            <?= $j['nama_jenis'] ?>
                        </option>

                    <?php } ?>

                </select>
            </div>

        </div>

        <!-- KANAN -->
        <div class="col-md-6">

            <div class="mb-2">
                <label>Jumlah Setoran</label>

                <input type="number" 
                       name="jumlah" 
                       id="jumlah"
                       class="form-control form-control-sm" 
                       required>

                <!-- INFO MIN MAX -->
                <small class="text-muted" id="infoSetoran">
                    Pilih jenis simpanan terlebih dahulu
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
            class="btn btn-success btn-sm">
        PROSES SETORAN
    </button>

    <a href="koreksi_setoran.php" 
       class="btn btn-secondary btn-sm">
       Kembali
    </a>

</form>

<script>
document.getElementById('id_jenis').addEventListener('change', function(){

    let selected = this.options[this.selectedIndex];

    let min = selected.getAttribute('data-min');
    let max = selected.getAttribute('data-max');

    let info = document.getElementById('infoSetoran');

    if(min || max){

        let teks = "Minimal Setoran: Rp " + parseInt(min).toLocaleString('id-ID');

        if(max > 0){
            teks += " | Maksimal Setoran: Rp " + parseInt(max).toLocaleString('id-ID');
        } else {
            teks += " | Maksimal: Tidak dibatasi";
        }

        info.innerHTML = teks;
    }
});
</script>

<?php include '../../includes/footer.php'; ?>