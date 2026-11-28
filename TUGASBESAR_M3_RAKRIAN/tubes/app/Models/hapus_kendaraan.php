<?php
declare(strict_types=1);
require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: VehicleAsset.php');
    exit;
}

$nomorSeri = trim((string)($_POST['nomorSeri'] ?? ''));
if ($nomorSeri === '') {
    header('Location: VehicleAsset.php');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM vehicle_asset WHERE Nomor_Seri = :nomorSeri');
    $stmt->execute([':nomorSeri' => $nomorSeri]);
    header('Location: VehicleAsset.php?status=deleted');
    exit;
} catch (PDOException $e) {
    error_log('Vehicle delete failed: ' . $e->getMessage());
    header('Location: VehicleAsset.php?status=error');
    exit;
}