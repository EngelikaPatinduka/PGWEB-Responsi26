<?php
header('Content-Type: application/json');
require_once '../config/koneksi.php';

$query = "SELECT * FROM destinasi_wisata";
$result = mysqli_query($conn, $query);

$features = [];
while ($row = mysqli_fetch_assoc($result)) {
    $features[] = [
        'type' => 'Feature',
        'properties' => [
            'id' => $row['id'],
            'nama_wisata' => $row['nama_wisata'],
            'kategori' => $row['kategori'],
            'kecamatan' => $row['kecamatan'],
            'harga_tiket' => (int)$row['harga_tiket'],
            'deskripsi' => $row['deskripsi'],
            'gambar' => $row['gambar']
        ],
        'geometry' => [
            'type' => 'Point',
            'coordinates' => [(float)$row['longitude'], (float)$row['latitude']]
        ]
    ];
}

echo json_encode([
    'type' => 'FeatureCollection',
    'features' => $features
]);
?>