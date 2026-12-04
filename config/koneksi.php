<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "db_wisata";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

// Fungsi mengamankan output HTML
function e($data) {
    return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
}

// Token keamanan CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function cek_csrf() {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Permintaan tidak valid!");
    }
}

// Fungsi cek login
function cek_login() {
    if (!isset($_SESSION['login'])) {
        header("Location: login.php");
        exit;
    }
}

// Fungsi notifikasi
function set_pesan($pesan, $jenis = "success") {
    $_SESSION['pesan'] = $pesan;
    $_SESSION['jenis_pesan'] = $jenis;
}

function kembali($halaman = "index.php") {
    header("Location: " . $halaman);
    exit;
}
?>