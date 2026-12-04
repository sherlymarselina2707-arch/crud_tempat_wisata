<?php
include 'config/koneksi.php';
cek_login();

// Mengambil ID dari URL (?id=...)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    set_pesan("ID wisata tidak valid!", "danger");
    kembali("index.php");
}

$sql = "SELECT * FROM tempat_wisata WHERE id_wisata = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    set_pesan("Data tempat wisata tidak ditemukan!", "danger");
    kembali("index.php");
}

$nama_wisata = $data['nama_wisata'];
$lokasi = $data['lokasi'];
$foto_lama = $data['foto'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    cek_csrf();

    $nama_wisata = trim($_POST['nama_wisata'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $foto_baru = $foto_lama;

    if ($nama_wisata == '' || $lokasi == '') {
        $error = "Nama tempat wisata dan lokasi wajib diisi!";
    } else {
        // Upload foto baru jika dipilih
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
            $nama_file = $_FILES['foto']['name'];
            $ukuran_file = $_FILES['foto']['size'];
            $tmp_file = $_FILES['foto']['tmp_name'];
            $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

            if (!in_array($ekstensi, $ekstensi_valid)) {
                $error = "Format foto harus JPG, JPEG, PNG, atau WEBP!";
            } elseif ($ukuran_file > 2097152) {
                $error = "Ukuran foto maksimal 2MB!";
            } else {
                // Membuat nama file unik khusus untuk 1 wisata ini
                $foto_baru = 'wisata_' . $id . '_' . uniqid() . '.' . $ekstensi;
                move_uploaded_file($tmp_file, 'assets/img/' . $foto_baru);

                // Hapus foto lama jika bukan default.jpg
                if ($foto_lama != 'default.jpg' && file_exists('assets/img/' . $foto_lama)) {
                    unlink('assets/img/' . $foto_lama);
                }
            }
        }

        if ($error == '') {
            $sql = "UPDATE tempat_wisata SET nama_wisata = ?, lokasi = ?, foto = ? WHERE id_wisata = ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sssi", $nama_wisata, $lokasi, $foto_baru, $id);

            if (mysqli_stmt_execute($stmt)) {
                set_pesan("Data tempat wisata berhasil diperbarui!");
                mysqli_stmt_close($stmt);
                kembali("index.php");
            } else {
                $error = "Gagal memperbarui data.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Tempat Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=3">
    <style>
        .img-preview {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-warning">
                    <h4 class="mb-0">Edit Data Tempat Wisata</h4>
                </div>
                <div class="card-body">
                    <?php if ($error != '') { ?>
                        <div class="alert alert-danger"><?php echo e($error); ?></div>
                    <?php } ?>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                        <div class="mb-3">
                            <label class="form-label">ID Wisata</label>
                            <input type="text" class="form-control bg-light" value="<?php echo e($id); ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Tempat Wisata</label>
                            <input type="text" name="nama_wisata" class="form-control" value="<?php echo e($nama_wisata); ?>" maxlength="100" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" value="<?php echo e($lokasi); ?>" maxlength="150" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-block">Foto Tempat Wisata Saat Ini</label>
                            <img src="assets/img/<?php echo e($foto_lama); ?>" alt="Foto Lama" class="img-preview mb-2">
                            <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            <small class="text-muted">Pilih foto baru untuk mengganti foto wisata ini (Maks 2MB).</small>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">Update Data</button>
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>