<?php
include 'config/koneksi.php';
cek_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kembali();
}

cek_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_pesan("ID wisata tidak valid!", "danger");
    kembali();
}

// Ambil nama foto sebelum data dihapus
$sql = "SELECT foto FROM tempat_wisata WHERE id_wisata = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    set_pesan("Data tempat wisata tidak ditemukan!", "danger");
    kembali();
}

$sql = "DELETE FROM tempat_wisata WHERE id_wisata = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    // Hapus file foto dari folder jika bukan default.jpg
    if ($data['foto'] != 'default.jpg' && file_exists('assets/img/' . $data['foto'])) {
        unlink('assets/img/' . $data['foto']);
    }
    set_pesan("Data tempat wisata berhasil dihapus!");
} else {
    set_pesan("Data gagal dihapus!", "danger");
}
mysqli_stmt_close($stmt);
kembali("index.php");
?>