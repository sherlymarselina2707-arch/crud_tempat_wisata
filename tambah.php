<?php
include 'config/koneksi.php';
cek_login();

$nama_wisata = '';
$lokasi = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    cek_csrf();

    $nama_wisata = trim($_POST['nama_wisata'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $foto_nama = 'default.jpg';

    if ($nama_wisata == '' || $lokasi == '') {
        $error = "Nama tempat wisata dan lokasi wajib diisi!";
    } else {
        // Proses Upload Foto jika ada file yang dipilih
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];
            $nama_file = $_FILES['foto']['name'];
            $ukuran_file = $_FILES['foto']['size'];
            $tmp_file = $_FILES['foto']['tmp_name'];
            $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

            if (!in_array($ekstensi, $ekstensi_valid)) {
                $error = "Format foto harus JPG, JPEG, PNG, atau WEBP!";
            } elseif ($ukuran_file > 2097152) { // Maksimal 2MB
                $error = "Ukuran foto maksimal 2MB!";
            } else {
                $foto_nama = uniqid('wisata_') . '.' . $ekstensi;
                move_uploaded_file($tmp_file, 'assets/img/' . $foto_nama);
            }
        }

        if ($error == '') {
            $sql = "INSERT INTO tempat_wisata (nama_wisata, lokasi, foto) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $nama_wisata, $lokasi, $foto_nama);

            if (mysqli_stmt_execute($stmt)) {
                set_pesan("Data tempat wisata berhasil ditambahkan!");
                kembali("index.php");
            } else {
                $error = "Gagal menyimpan data.";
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
    <title>Tambah Tempat Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Tambah Tempat Wisata</h4>
                </div>
                <div class="card-body">
                    <?php if ($error != '') { ?>
                        <div class="alert alert-danger"><?php echo e($error); ?></div>
                    <?php } ?>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                        <div class="mb-3">
                            <label class="form-label">Nama Tempat Wisata</label>
                            <input type="text" name="nama_wisata" class="form-control" value="<?php echo e($nama_wisata); ?>" maxlength="100" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" value="<?php echo e($lokasi); ?>" maxlength="150" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto Tempat Wisata (Opsional, Maks 2MB)</label>
                            <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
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