<?php
include 'config/koneksi.php';
cek_login();

$pesan = $_SESSION['pesan'] ?? '';
$jenis = $_SESSION['jenis_pesan'] ?? 'success';
unset($_SESSION['pesan'], $_SESSION['jenis_pesan']);

$cari = trim($_GET['cari'] ?? '');
$sql = "SELECT * FROM tempat_wisata";
$param = [];

if ($cari !== '') {
    $sql .= " WHERE nama_wisata LIKE ? OR lokasi LIKE ?";
    $keyword = "%" . $cari . "%";
    $param = [$keyword, $keyword];
}
$sql .= " ORDER BY id_wisata ASC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($param)) {
    mysqli_stmt_bind_param($stmt, "ss", $param[0], $param[1]);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Hitung total tempat wisata untuk Dashboard
$query_jumlah = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tempat_wisata");
$data_jumlah = mysqli_fetch_assoc($query_jumlah);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Manajemen Data Tempat Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=4">
    <style>
        .img-wisata {
            width: 100px !important;
            height: 70px !important;
            object-fit: cover !important;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">WisataJatim Admin</a>
        <div class="d-flex align-items-center gap-3 text-white">
            <span>Halo, <strong><?php echo e($_SESSION['username']); ?></strong></span>
            <a href="logout.php" class="btn btn-light btn-sm text-danger fw-semibold" onclick="return confirm('Yakin ingin logout?')">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold text-primary mb-0">Dashboard Tempat Wisata</h2>
            <p class="text-muted mb-0">Pengelolaan Data Destinasi Wisata</p>
        </div>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Tempat Wisata</a>
    </div>

    <?php if ($pesan != '') { ?>
        <div class="alert alert-<?php echo e($jenis); ?> alert-dismissible fade show">
            <?php echo e($pesan); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <!-- Dashboard Card Ringkasan -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-primary border-4">
                <div class="card-body">
                    <h6 class="text-muted">Total Destinasi Wisata</h6>
                    <h3 class="fw-bold text-primary mb-0"><?php echo $data_jumlah['jumlah']; ?> Lokasi</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pencarian -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-2">
                <div class="col-md-10">
                    <input type="text" name="cari" class="form-control" placeholder="Cari nama wisata atau lokasi..." value="<?php echo e($cari); ?>">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Cari Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data Wisata -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Daftar Tempat Wisata</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th width="60">ID</th>
                            <th width="130">Foto</th>
                            <th>Nama Tempat Wisata</th>
                            <th>Lokasi</th>
                            <th width="150">Harga Tiket</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (mysqli_num_rows($result) > 0) {
                        while ($data = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td class="text-center fw-bold"><?php echo e($data['id_wisata']); ?></td>
                            <td class="text-center">
                                <img src="assets/img/<?php echo e($data['foto']); ?>" alt="Foto Wisata" class="img-wisata">
                            </td>
                            <td class="fw-semibold"><?php echo e($data['nama_wisata']); ?></td>
                            <td><?php echo e($data['lokasi']); ?></td>
                            <td class="text-end fw-semibold text-success">
                                Rp <?php echo number_format((int)$data['harga'], 0, ',', '.'); ?>
                            </td>
                            <td class="text-center">
                                <a href="edit.php?id=<?php echo (int)$data['id_wisata']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <form action="hapus.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data wisata ini?')">
                                    <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                                    <input type="hidden" name="id" value="<?php echo (int)$data['id_wisata']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php } } else { ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Data tempat wisata tidak ditemukan.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>