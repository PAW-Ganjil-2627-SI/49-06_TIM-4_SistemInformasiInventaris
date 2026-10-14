<?php

include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM vehicle_asset WHERE id = '$id'");

// Cek apakah berhasil dan arahkan kembali ke halaman utama
if ($query) {
    header("Location: index.php?pesan=sukses");
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>