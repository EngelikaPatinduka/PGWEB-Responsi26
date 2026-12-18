<?php
require_once 'config/koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM destinasi_wisata ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Data Wisata - SUMBA TIMUR EXPLORA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="index.php">
            <i class="bi bi-compass me-1"></i> SUMBA TIMUR EXPLORA
        </a>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="map.php">Peta Interaktif</a></li>
                <li class="nav-item"><a class="nav-link active" href="data.php">Tabel Data</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Data Destinasi Wisata Sumba Timur</h3>
        <a href="proses/input.php" class="btn btn-success">+ Tambah Data</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table id="tabelWisata" class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Wisata</th>
                        <th>Kategori</th>
                        <th>Kecamatan</th>
                        <th>Harga Tiket</th>
                        <th>Koordinat (Lat, Lon)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama_wisata']); ?></td>
                        <td><?= htmlspecialchars($row['kategori']); ?></td>
                        <td>Kec. <?= htmlspecialchars($row['kecamatan']); ?></td>
                        <td><?= $row['harga_tiket'] > 0 ? 'Rp ' . number_format($row['harga_tiket'], 0, ',', '.') : 'Gratis'; ?></td>
                        <td><?= $row['latitude']; ?>, <?= $row['longitude']; ?></td>
                        <td>
                            <a href="proses/edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="proses/delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#tabelWisata').DataTable();
    });
</script>
</body>
</html>