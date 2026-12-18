<?php
require_once '../config/koneksi.php';
$id = (int)$_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM destinasi_wisata WHERE id = $id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_wisata']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kecamatan = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $tiket     = (int)$_POST['harga_tiket'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $lat       = (float)$_POST['latitude'];
    $lon       = (float)$_POST['longitude'];
    $gambar    = mysqli_real_escape_string($conn, $_POST['gambar']);

    $sql = "UPDATE destinasi_wisata SET
            nama_wisata='$nama', kategori='$kategori', kecamatan='$kecamatan',
            harga_tiket=$tiket, deskripsi='$deskripsi', latitude=$lat, longitude=$lon, gambar='$gambar'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../data.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container" style="max-width: 650px;">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white fw-bold">Edit Destinasi Wisata Sumba Timur</div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Wisata</label>
                    <input type="text" name="nama_wisata" class="form-control" value="<?= htmlspecialchars($row['nama_wisata']); ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <?php foreach (['Pantai', 'Savana/Bukit', 'Air Terjun', 'Budaya'] as $k): ?>
                                <option value="<?= $k; ?>" <?= $row['kategori'] == $k ? 'selected' : ''; ?>><?= $k; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" value="<?= htmlspecialchars($row['kecamatan']); ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="latitude" class="form-control" value="<?= $row['latitude']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="longitude" class="form-control" value="<?= $row['longitude']; ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga Tiket (Rp)</label>
                    <input type="number" name="harga_tiket" class="form-control" value="<?= $row['harga_tiket']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama File Gambar</label>
                    <input type="text" name="gambar" class="form-control" value="<?= htmlspecialchars($row['gambar']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($row['deskripsi']); ?></textarea>
                </div>
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="../data.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>