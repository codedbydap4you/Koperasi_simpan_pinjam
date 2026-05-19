<?php
include '../../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM petugas_koperasi WHERE id_petugas='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data petugas tidak ditemukan.");
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-gray-800"><i class="fa fa-address-card me-2"></i> Detail Petugas</h4>
        <a href="tampil_petugas.php" class="btn btn-secondary shadow-sm"><i class="fa fa-arrow-left me-1"></i> Kembali</a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Pribadi Petugas</h6>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted small fw-bold mb-1">ID Petugas</label>
                    <p class="fs-6 fw-semibold text-dark"><?= htmlspecialchars($data['id_petugas']) ?></p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small fw-bold mb-1">Nama Lengkap</label>
                    <p class="fs-6 fw-semibold text-dark"><?= htmlspecialchars($data['nama']) ?></p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted small fw-bold mb-1">Tempat, Tanggal Lahir</label>
                    <p class="fs-6 fw-semibold text-dark">
                        <?= htmlspecialchars($data['tmp_lhr']) ?>, 
                        <?= date('d M Y', strtotime($data['tgl_lhr'])) ?>
                    </p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small fw-bold mb-1">Jenis Kelamin</label>
                    <p class="fs-6 fw-semibold text-dark"><?= ($data['j_kel'] == 'L') ? 'Laki-laki' : 'Perempuan' ?></p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted small fw-bold mb-1">No HP / Telepon</label>
                    <p class="fs-6 fw-semibold text-dark"><?= htmlspecialchars($data['no_tlp']) ?></p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small fw-bold mb-1">Status</label>
                    <p class="fs-6 fw-semibold text-dark">
                        <?php if ($data['status'] == 'Aktif'): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Tidak Aktif</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <div class="mb-3">
                <label class="text-muted small fw-bold mb-1">Alamat</label>
                <p class="fs-6 fw-semibold text-dark"><?= nl2br(htmlspecialchars($data['alamat'])) ?></p>
            </div>
            
            <div class="mb-4">
                <label class="text-muted small fw-bold mb-1">Keterangan</label>
                <p class="fs-6 fw-semibold text-dark"><?= nl2br(htmlspecialchars($data['ket'] ?? '-')) ?></p>
            </div>

            <hr>

            <h6 class="font-weight-bold text-secondary mb-3"><i class="fa fa-id-badge me-2"></i> Dokumen KTP</h6>
            
            <div class="row">
                <div class="col-md-12 text-center">
                    <?php if (!empty($data['foto_ktp']) && file_exists("../../uploads/" . $data['foto_ktp'])): ?>
                        <img src="../../uploads/<?= $data['foto_ktp'] ?>" alt="Foto KTP Petugas" class="img-fluid rounded shadow-sm" style="max-height: 300px; object-fit: contain; border: 1px solid #dee2e6;">
                    <?php else: ?>
                        <div class="p-5 bg-light rounded text-muted">
                            <i class="fa fa-image fa-3x mb-3 text-secondary" style="opacity: 0.5;"></i>
                            <p class="mb-0">Foto KTP belum diunggah</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
