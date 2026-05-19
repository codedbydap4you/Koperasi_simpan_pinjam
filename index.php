<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

if ($_SESSION['role'] == 'admin') {
    header("Location: modules/admin/dashboard.php");
    exit;
} else if ($_SESSION['role'] == 'petugas') {
    header("Location: modules/petugas/dashboard.php");
    exit;
} else if ($_SESSION['role'] == 'anggota') {
    header("Location: halaman_anggota/simpanan_saya.php");
    exit;
}
?>