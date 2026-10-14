<?php
declare(strict_types=1);

require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulir_daftar_kendaraan.php');
    exit;
}

$nomorSeri = trim((string)($_POST['nomorSeri'] ?? ''));
$jenisKendaraan = trim((string)($_POST['jenisKendaraan'] ?? ''));
$kondisi = trim((string)($_POST['kondisi'] ?? ''));
$tanggalAkhirPerawatan = trim((string)($_POST['tanggalPerawatan'] ?? ''));

if ($nomorSeri === '' || $jenisKendaraan === '' || $kondisi === '' || $tanggalAkhirPerawatan === '') {
    header('Location: formulir_daftar_kendaraan.php?error=required');
    exit;
}

if (strlen($nomorSeri) > 50 || strlen($jenisKendaraan) > 100 || strlen($kondisi) > 50) {
    header('Location: formulir_daftar_kendaraan.php?error=length');
    exit;
}

$date = DateTime::createFromFormat('!Y-m-d', $tanggalAkhirPerawatan);
if (!$date || $date->format('Y-m-d') !== $tanggalAkhirPerawatan) {
    header('Location: formulir_daftar_kendaraan.php?error=date');
    exit;
}

try {
    $sql = 'INSERT INTO vehicle_asset
            (Nomor_Seri, Jenis_Kendaraan, Kondisi, Tanggal_Akhir_Perawatan)
            VALUES (:nomorSeri, :jenisKendaraan, :kondisi, :tanggalAkhirPerawatan)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nomorSeri' => $nomorSeri,
        ':jenisKendaraan' => $jenisKendaraan,
        ':kondisi' => $kondisi,
        ':tanggalAkhirPerawatan' => $tanggalAkhirPerawatan,
    ]);

    header('Location: VehicleAsset.php?status=success');
    exit;
} catch (PDOException $e) {
    error_log('Vehicle insert failed: ' . $e->getMessage());

    
    if ($e->getCode() === '23000') {
        header('Location: formulir_daftar_kendaraan.php?error=duplicate');
        exit;
    }

    header('Location: formulir_daftar_kendaraan.php?error=database');
    exit;
}
