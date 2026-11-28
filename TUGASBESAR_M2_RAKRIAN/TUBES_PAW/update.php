<?php

include("koneksi.php");

if (isset($_POST['update'])) {
    $nomorSeri     = $_POST['nomorSeri'];
    $jenisKendaraan   = $_POST['jenisKendaraan'];
    $kondisi = $_POST['kondisi'];
    $tanggalAkhirPerawatan = $_POST['tanggalAkhirPerawatan'];

    // update data
    $update = mysqli_query($koneksi, "UPDATE user SET Nomor_Seri='$nomorSeri', Jenis_Kendaraan='$jenisKendaraan', 
                            Kondisi='$kondisi', Tanggal_Akhir_Perawatan='tanggalAkhirPerawatan' WHERE Nomor_Seri='$nomorSeri'");

    if ($update) {
        header("Location: index.php?pesan=berhasil");
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}
?>