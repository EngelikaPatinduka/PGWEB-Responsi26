<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_wisata']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kecamatan = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $tiket     = (int)$_POST['harga_tiket'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $lat       = (float)$_POST['latitude'];
    $lon       = (float)$_POST['longitude'];
    $gambar    = !empty($_POST['gambar']) ? mysqli_real_escape_string($conn, $_POST['gambar']) : 'default.jpg';

    $sql = "INSERT INTO destinasi_wisata (nama_wisata, kategori, kecamatan, harga_tiket, deskripsi, latitude, longitude, gambar)
            VALUES ('$nama', '$kategori', '$kecamatan', $tiket, '$deskripsi', $lat, $lon, '$gambar')";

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
    <title>Tambah Data Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container" style="max-width: 650px;">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white fw-bold">Tambah Destinasi Wisata Sumba Timur</div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Wisata</label>
                    <input type="text" name="nama_wisata" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Pantai">Pantai</option>
                            <option value="Savana/Bukit">Savana/Bukit</option>
                            <option value="Air Terjun">Air Terjun</option>
                            <option value="Budaya">Budaya</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" placeholder="contoh: Pandawai, Kambera" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="latitude" class="form-control" placeholder="-9.6311" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="longitude" class="form-control" placeholder="120.1456" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga Tiket (Rp)</label>
                    <input type="number" name="harga_tiket" class="form-control" value="0">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama File Gambar (di folder assets/img/)</label>
                    <input type="text" name="gambar" class="form-control" placeholder="contoh: warinding.jpg">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="../data.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>