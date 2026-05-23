<?php
/**
 * Script untuk membersihkan data orphaned (tidak memiliki referensi ke anggota)
 * Jalankan script ini untuk menghapus data yang tidak lagi memiliki referensi anggota
 */

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

include 'config/koneksi.php';

// Hanya admin yang bisa menjalankan
if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Hanya Admin yang bisa mengakses halaman ini!'); window.location='index.php';</script>";
    exit;
}

$hasil_cleanup = [];

if (isset($_POST['cleanup_data'])) {
    try {
        mysqli_begin_transaction($koneksi);

        // 1. Hapus denda_pembayaran yang referencnya ke angsuran yg tidak ada
        $q1 = "DELETE FROM denda_pembayaran 
                WHERE id_angsuran NOT IN (SELECT id_angsuran FROM angsuran)";
        $r1 = mysqli_query($koneksi, $q1);
        $hasil_cleanup['denda_pembayaran'] = mysqli_affected_rows($koneksi);

        // 2. Hapus angsuran yg referencnya ke pinjaman dengan anggota tidak ada
        $q2 = "DELETE FROM angsuran 
                WHERE id_pinjaman IN (
                    SELECT id FROM pinjaman 
                    WHERE CAST(SUBSTRING(id_anggota, 2) AS UNSIGNED) NOT IN (SELECT CAST(SUBSTRING(id_anggota, 2) AS UNSIGNED) FROM anggota) 
                        OR id_anggota IS NULL
                )";
        $r2 = mysqli_query($koneksi, $q2);
        $hasil_cleanup['angsuran'] = mysqli_affected_rows($koneksi);

        // 3. Hapus pelunasan yg referencnya ke pinjaman dengan anggota tidak ada
        $q3 = "DELETE FROM pelunasan 
                WHERE id_pinjaman IN (
                    SELECT id FROM pinjaman 
                    WHERE CAST(SUBSTRING(id_anggota, 2) AS UNSIGNED) NOT IN (SELECT CAST(SUBSTRING(id_anggota, 2) AS UNSIGNED) FROM anggota) 
                        OR id_anggota IS NULL
                )";
        $r3 = mysqli_query($koneksi, $q3);
        $hasil_cleanup['pelunasan'] = mysqli_affected_rows($koneksi);

        // 4. Hapus pinjaman dengan anggota tidak ada
        $q4 = "DELETE FROM pinjaman 
                WHERE id_anggota NOT IN (SELECT id_anggota FROM anggota) 
                    OR id_anggota IS NULL";
        $r4 = mysqli_query($koneksi, $q4);
        $hasil_cleanup['pinjaman'] = mysqli_affected_rows($koneksi);

        // 5. Hapus simpanan dengan anggota tidak ada
        $q5 = "DELETE FROM simpanan 
                WHERE anggota_id NOT IN (SELECT id_anggota FROM anggota) 
                    OR anggota_id IS NULL";
        $r5 = mysqli_query($koneksi, $q5);
        $hasil_cleanup['simpanan'] = mysqli_affected_rows($koneksi);

        // 6. Hapus users dengan role 'anggota' yang tidak ada di tabel anggota
        $q6 = "DELETE FROM users 
                WHERE role = 'anggota' 
                    AND id_anggota NOT IN (SELECT id_anggota FROM anggota)";
        $r6 = mysqli_query($koneksi, $q6);
        $hasil_cleanup['users_anggota'] = mysqli_affected_rows($koneksi);

        // Commit jika semua berhasil
        if ($r1 && $r2 && $r3 && $r4 && $r5 && $r6) {
            mysqli_commit($koneksi);
            $_SESSION['cleanup_success'] = true;
            $_SESSION['cleanup_results'] = $hasil_cleanup;
        } else {
            throw new Exception("Terjadi error saat cleanup data!");
        }

    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $_SESSION['cleanup_error'] = $e->getMessage();
    }

    header("Location: cleanup_orphaned_data.php");
    exit;
}

include 'includes/header.php';
include 'includes/sidebar.php';

// Hitung data orphaned
$orphaned_pinjaman = mysqli_num_rows(mysqli_query($koneksi, 
    "SELECT id FROM pinjaman WHERE CAST(SUBSTRING(id_anggota, 2) AS UNSIGNED) NOT IN (SELECT CAST(SUBSTRING(id_anggota, 2) AS UNSIGNED) FROM anggota) OR id_anggota IS NULL"
));

$orphaned_angsuran = mysqli_num_rows(mysqli_query($koneksi, 
    "SELECT id_angsuran FROM angsuran WHERE id_pinjaman IN (SELECT id FROM pinjaman WHERE id_anggota NOT IN (SELECT id_anggota FROM anggota) OR id_anggota IS NULL)"
));

$orphaned_simpanan = mysqli_num_rows(mysqli_query($koneksi, 
    "SELECT id FROM simpanan WHERE anggota_id NOT IN (SELECT CAST(SUBSTRING(id_anggota, 2) AS UNSIGNED) FROM anggota) OR anggota_id IS NULL"
));

$orphaned_denda = mysqli_num_rows(mysqli_query($koneksi, 
    "SELECT id_denda FROM denda_pembayaran WHERE id_angsuran NOT IN (SELECT id_angsuran FROM angsuran)"
));

$orphaned_pelunasan = mysqli_num_rows(mysqli_query($koneksi, 
    "SELECT id_pelunasan FROM pelunasan WHERE id_pinjaman IN (SELECT id FROM pinjaman WHERE id_anggota NOT IN (SELECT id_anggota FROM anggota) OR id_anggota IS NULL)"
));

$orphaned_users = mysqli_num_rows(mysqli_query($koneksi, 
    "SELECT id_user FROM users WHERE role = 'anggota' AND id_anggota NOT IN (SELECT id_anggota FROM anggota)"
));

$total_orphaned = $orphaned_pinjaman + $orphaned_angsuran + $orphaned_simpanan + $orphaned_denda + $orphaned_pelunasan + $orphaned_users;
?>

<div class="container-fluid">
    <div class="row mt-4">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h5 class="m-0"><i class="bi bi-exclamation-triangle"></i> Pembersih Data Orphaned</h5>
                </div>
                <div class="card-body">
                    
                    <?php if (isset($_SESSION['cleanup_success']) && $_SESSION['cleanup_success']): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <h5><i class="bi bi-check-circle"></i> Cleanup Berhasil!</h5>
                        <hr>
                        <ul>
                            <?php foreach ($_SESSION['cleanup_results'] as $tabel => $jumlah): ?>
                            <li><strong><?= ucfirst(str_replace('_', ' ', $tabel)) ?>:</strong> <?= $jumlah ?> record dihapus</li>
                            <?php endforeach; ?>
                        </ul>
                        <hr>
                        <strong>Total record yang dihapus: <?= array_sum($_SESSION['cleanup_results']) ?></strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['cleanup_success']); unset($_SESSION['cleanup_results']); ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['cleanup_error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h5><i class="bi bi-exclamation-circle"></i> Error!</h5>
                        <p><?= $_SESSION['cleanup_error'] ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['cleanup_error']); ?>
                    <?php endif; ?>

                    <h6>Data Orphaned yang ditemukan:</h6>
                    <div class="table-responsive mt-3">
                        <table class="table table-sm">
                            <tr class="<?= $orphaned_pinjaman > 0 ? 'table-warning' : '' ?>">
                                <td><strong>Tabel PINJAMAN:</strong></td>
                                <td><strong><?= $orphaned_pinjaman ?></strong> record (tanpa anggota referensi)</td>
                            </tr>
                            <tr class="<?= $orphaned_angsuran > 0 ? 'table-warning' : '' ?>">
                                <td><strong>Tabel ANGSURAN:</strong></td>
                                <td><strong><?= $orphaned_angsuran ?></strong> record (dari pinjaman orphaned)</td>
                            </tr>
                            <tr class="<?= $orphaned_simpanan > 0 ? 'table-warning' : '' ?>">
                                <td><strong>Tabel SIMPANAN:</strong></td>
                                <td><strong><?= $orphaned_simpanan ?></strong> record (tanpa anggota referensi)</td>
                            </tr>
                            <tr class="<?= $orphaned_denda > 0 ? 'table-warning' : '' ?>">
                                <td><strong>Tabel DENDA_PEMBAYARAN:</strong></td>
                                <td><strong><?= $orphaned_denda ?></strong> record (dari angsuran orphaned)</td>
                            </tr>
                            <tr class="<?= $orphaned_pelunasan > 0 ? 'table-warning' : '' ?>">
                                <td><strong>Tabel PELUNASAN:</strong></td>
                                <td><strong><?= $orphaned_pelunasan ?></strong> record (dari pinjaman orphaned)</td>
                            </tr>
                            <tr class="<?= $orphaned_users > 0 ? 'table-warning' : '' ?>">
                                <td><strong>Tabel USERS:</strong></td>
                                <td><strong><?= $orphaned_users ?></strong> record (akun anggota tanpa referensi)</td>
                            </tr>
                            <tr class="table-info">
                                <td><strong>TOTAL:</strong></td>
                                <td><strong><?= $total_orphaned ?></strong> record siap dihapus</td>
                            </tr>
                        </table>
                    </div>

                    <?php if ($total_orphaned > 0): ?>
                    <div class="alert alert-warning mt-3">
                        <p><i class="bi bi-info-circle"></i> <strong>Perhatian!</strong> Anda memiliki <strong><?= $total_orphaned ?></strong> record data yang tidak memiliki referensi anggota.</p>
                        <p>Klik tombol di bawah untuk menghapus semua data orphaned ini secara permanen dari database.</p>
                    </div>

                    <form method="post" onsubmit="return confirm('⚠️ Anda yakin ingin menghapus semua data orphaned ini?\n\nData yang dihapus TIDAK bisa dikembalikan!\n\nTotal: <?= $total_orphaned ?> record')">
                        <button type="submit" name="cleanup_data" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Hapus Semua Data Orphaned (<?= $total_orphaned ?> record)
                        </button>
                        <a href="modules/admin/dashboard.php" class="btn btn-secondary">Batal</a>
                    </form>
                    <?php else: ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i> Tidak ada data orphaned yang ditemukan. Database Anda bersih!
                    </div>
                    <a href="modules/admin/dashboard.php" class="btn btn-primary">Kembali ke Dashboard</a>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Info Cascade Delete -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h6 class="m-0"><i class="bi bi-info-circle"></i> Informasi Cascade Delete</h6>
                </div>
                <div class="card-body">
                    <p>Script ini akan menghapus data dalam urutan yang tepat sesuai dengan foreign key relationships:</p>
                    <ol>
                        <li>Hapus <strong>DENDA_PEMBAYARAN</strong> (child dari ANGSURAN)</li>
                        <li>Hapus <strong>ANGSURAN</strong> (child dari PINJAMAN)</li>
                        <li>Hapus <strong>PELUNASAN</strong> (child dari PINJAMAN)</li>
                        <li>Hapus <strong>PINJAMAN</strong> (child dari ANGGOTA)</li>
                        <li>Hapus <strong>SIMPANAN</strong> (child dari ANGGOTA)</li>
                        <li>Hapus <strong>USERS</strong> (akun anggota yang tidak ada)</li>
                    </ol>
                    <p><small class="text-muted">Dengan urutan ini, tidak akan ada constraint violation.</small></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
