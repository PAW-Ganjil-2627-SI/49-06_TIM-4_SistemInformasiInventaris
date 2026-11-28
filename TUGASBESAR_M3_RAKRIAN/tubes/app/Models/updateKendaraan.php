<?php
declare(strict_types=1);
require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: VehicleAsset.php');
    exit;
}

$nomorSeriAsli = trim((string)($_POST['nomorSeriAsli'] ?? ''));
$nomorSeri = trim((string)($_POST['nomorSeri'] ?? ''));
$jenisKendaraan = trim((string)($_POST['jenisKendaraan'] ?? ''));
$kondisi = trim((string)($_POST['kondisi'] ?? ''));
$tanggalPerawatan = trim((string)($_POST['tanggalPerawatan'] ?? ''));

if ($nomorSeriAsli === '' || $nomorSeri === '' || $jenisKendaraan === '' || $kondisi === '' || $tanggalPerawatan === '') {
    header('Location: VehicleAsset.php');
    exit;
}

if (strlen($nomorSeri) > 50 || strlen($jenisKendaraan) > 100 || strlen($kondisi) > 50) {
    header('Location: edit-kendaraan.php?nomorSeri=' . rawurlencode($nomorSeriAsli) . '&error=length');
    exit;
}

$date = DateTime::createFromFormat('!Y-m-d', $tanggalPerawatan);
if (!$date || $date->format('Y-m-d') !== $tanggalPerawatan) {
    header('Location: edit-kendaraan.php?nomorSeri=' . rawurlencode($nomorSeriAsli) . '&error=date');
    exit;
}

try {
    $stmt = $pdo->prepare(
        'UPDATE vehicle_asset
         SET Nomor_Seri = :nomorSeri,
             Jenis_Kendaraan = :jenisKendaraan,
             Kondisi = :kondisi,
             Tanggal_Akhir_Perawatan = :tanggalPerawatan
         WHERE Nomor_Seri = :nomorSeriAsli'
    );
    $stmt->execute([
        ':nomorSeri' => $nomorSeri,
        ':jenisKendaraan' => $jenisKendaraan,
        ':kondisi' => $kondisi,
        ':tanggalPerawatan' => $tanggalPerawatan,
        ':nomorSeriAsli' => $nomorSeriAsli,
    ]);
    header('Location: VehicleAsset.php?status=updated');
    exit;
} catch (PDOException $e) {
    error_log('Vehicle update failed: ' . $e->getMessage());
    if ($e->getCode() === '23000') {
        header('Location: edit-kendaraan.php?nomorSeri=' . rawurlencode($nomorSeriAsli) . '&error=duplicate');
        exit;
    }
    header('Location: edit-kendaraan.php?nomorSeri=' . rawurlencode($nomorSeriAsli) . '&error=database');
    exit;
}
