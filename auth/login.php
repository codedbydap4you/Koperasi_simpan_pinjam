<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $plain_password = $_POST['password'];
    $md5_password = md5($plain_password);

    // ambil dari tabel user
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $data  = mysqli_fetch_assoc($query);

    if ($data) {

        // Cek password (support bcrypt, MD5, plain text)
        if (password_verify($plain_password, $data['password']) || $md5_password === $data['password'] || $plain_password === $data['password']) {

            $_SESSION['login'] = true;
            $_SESSION['role'] = $data['role'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['id_user'] = $data['id_user'];

            // redirect sesuai role
            if ($data['role'] == 'admin') {
                header("Location: ../index.php");
            } elseif ($data['role'] == 'petugas') {
                header("Location: ../index.php");
            } elseif ($data['role'] == 'anggota') {
                header("Location: ../halaman_anggota/dashboard.php");
            }

            exit;

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Koperasi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center" style="height:100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card shadow">
                <div class="card-body">

                    <h4 class="text-center mb-4">Login Koperasi</h4>

                    <!-- ERROR -->
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <!-- FORM -->
                    <form method="POST">

                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" name="login" class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                </div>
            </div>

            <p class="text-center mt-3 text-muted small">
                Sistem Koperasi Simpan Pinjam
            </p>

        </div>
    </div>
</div>

</body>
</html>