<?php
include '../../config/koneksi.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';

// dropdown
$anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
$jenis   = mysqli_query($koneksi, "SELECT * FROM jenis_pinjaman WHERE status='aktif'");

// auto kode
$q = mysqli_query($koneksi, "SELECT MAX(id) as max FROM pinjaman");
$d = mysqli_fetch_assoc($q);
$no = $d['max'] + 1;
$kode = "PJM-" . date("Ymd") . "-" . str_pad($no, 4, "0", STR_PAD_LEFT);

// simpan
if(isset($_POST['simpan'])){

    // validasi tenor dari DB
    $cek = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT tenor_max FROM jenis_pinjaman WHERE id='$_POST[id_jenis]'
    "));

    if($_POST['tenor'] > $cek['tenor_max']){
        echo "<script>alert('Tenor melebihi batas!');history.back();</script>";
        exit;
    }

    mysqli_query($koneksi, "
    INSERT INTO pinjaman 
    (kode_pinjaman, id_anggota, id_jenis_pinjaman, id_petugas, jumlah, tenor, bunga, tanggal_pengajuan, status)
    VALUES (
        '$kode',
        '$_POST[id_anggota]',
        '$_POST[id_jenis]',
        '1',
        '$_POST[jumlah]',
        '$_POST[tenor]',
        '$_POST[bunga]',
        NOW(),
        'menunggu'
    )
    ");

    echo "<script>alert('Pengajuan berhasil');location='persetujuan_pengajuan_adm.php';</script>";
}
?>

<h4>Pengajuan Pinjaman</h4>

<form method="POST">

<div class="mb-2">
    <label>Kode</label>
    <input type="text" class="form-control" value="<?= $kode ?>" readonly>
</div>

<div class="mb-2">
    <label>Anggota</label>
    <select name="id_anggota" class="form-control" required>
        <option value="">-- pilih anggota --</option>
        <?php while($a = mysqli_fetch_assoc($anggota)): ?>
            <option value="<?= $a['id'] ?>"><?= $a['nama'] ?></option>
        <?php endwhile; ?>
    </select>
</div>

<div class="mb-2">
    <label>Jenis Pinjaman</label>
    <select name="id_jenis" id="jenis" class="form-control" required>
        <option value="">-- pilih jenis --</option>
        <?php while($j = mysqli_fetch_assoc($jenis)): ?>
            <option 
                value="<?= $j['id'] ?>" 
                data-bunga="<?= $j['bunga'] ?>"
                data-tenor="<?= $j['tenor_max'] ?>"
            >
                <?= $j['nama_jenis'] ?> 
                (<?= $j['bunga'] ?>% | Max <?= $j['tenor_max'] ?> bulan)
            </option>
        <?php endwhile; ?>
    </select>
</div>

<div class="mb-2">
    <label>Bunga (%)</label>
    <input type="text" name="bunga" id="bunga" class="form-control" readonly>
</div>

<div class="mb-2">
    <label>Jumlah Pinjaman</label>
    <input type="number" name="jumlah" id="jumlah" class="form-control" required>
</div>

<div class="mb-2">
    <label>Tenor (bulan)</label>
    <input type="number" name="tenor" id="tenor" class="form-control" required>
    <small id="infoTenor" class="text-danger"></small>
</div>


<hr>

<h5>Simulasi Angsuran</h5>

<div class="mb-2">
    <label>Total Bunga</label>
    <input type="text" id="total_bunga" class="form-control" readonly>
</div>

<div class="mb-2">
    <label>Total Pinjaman + Bunga</label>
    <input type="text" id="total_pinjaman" class="form-control" readonly>
</div>

<div class="mb-2">
    <label>Angsuran per Bulan</label>
    <input type="text" id="angsuran" class="form-control" readonly>
</div>

<br>

<button type="submit" name="simpan" class="btn btn-primary">Ajukan</button>

</form>

<script>
let maxTenor = 0;

// ambil bunga & max tenor
document.getElementById('jenis').addEventListener('change', function(){
    let bunga = this.options[this.selectedIndex].getAttribute('data-bunga');
    maxTenor = parseInt(this.options[this.selectedIndex].getAttribute('data-tenor')); // convert ke integer

    document.getElementById('bunga').value = bunga;

    document.getElementById('infoTenor').innerHTML = 
        "Maksimal tenor: " + maxTenor + " bulan";

    document.getElementById('tenor').max = maxTenor;

    hitung();
});

// validasi tenor
document.getElementById('tenor').addEventListener('input', function(){
    let tenorValue = parseInt(this.value) || 0; // convert ke integer
    if(tenorValue > maxTenor && tenorValue !== 0){
        this.value = maxTenor;
    }
    hitung();
});

document.getElementById('jumlah').addEventListener('input', hitung);

// hitung angsuran
function hitung(){
    let jumlah = parseFloat(document.getElementById('jumlah').value) || 0;
    let tenor  = parseFloat(document.getElementById('tenor').value) || 1;
    let bunga  = parseFloat(document.getElementById('bunga').value) || 0;

    let total_bunga = jumlah * (bunga/100) * tenor;
    let total = jumlah + total_bunga;
    let angsuran = total / tenor;

    document.getElementById('total_bunga').value = total_bunga.toFixed(0);
    document.getElementById('total_pinjaman').value = total.toFixed(0);
    document.getElementById('angsuran').value = angsuran.toFixed(0);
}
</script>

<?php include '../../includes/footer.php'; ?>