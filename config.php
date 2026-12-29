<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'toko_karsih';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

function check_login() {
    if (!isset($_SESSION['login'])) {
        header("Location: login.php");
        exit;
    }
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>
