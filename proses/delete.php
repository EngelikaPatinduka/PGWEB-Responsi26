<?php
require_once '../config/koneksi.php';
$id = (int)$_GET['id'];

if (mysqli_query($conn, "DELETE FROM destinasi_wisata WHERE id = $id")) {
    header("Location: ../data.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>