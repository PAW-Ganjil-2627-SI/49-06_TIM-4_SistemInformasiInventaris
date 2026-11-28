<?php
declare(strict_types=1);
require_once __DIR__ . '/koneksi.php';

$nomorSeri = trim((string)($_GET['nomorSeri'] ?? ''));
if ($nomorSeri === '') {
    header('Location: VehicleAsset.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT Nomor_Seri, Jenis_Kendaraan, Kondisi, Tanggal_Akhir_Perawatan
     FROM vehicle_asset WHERE Nomor_Seri = :nomorSeri'
);
$stmt->execute([':nomorSeri' => $nomorSeri]);
$kendaraan = $stmt->fetch();

if (!$kendaraan) {
    header('Location: VehicleAsset.php?status=notfound');
    exit;
}

$errors = [
    'required' => 'Semua data harus diisi.',
    'length' => 'Ada data yang melebihi panjang maksimum.',
    'date' => 'Tanggal tidak valid.',
    'duplicate' => 'Nomor seri sudah digunakan oleh kendaraan lain.',
    'database' => 'Data gagal diperbarui. Silakan periksa database.',
];
$errorMessage = $errors[(string)($_GET['error'] ?? '')] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kendaraan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="nav2">
        <a href="VehicleAsset.php">Kembali ke Vehicle Asset</a>
        <a href="Index.php">Home</a>
    </nav>
    <header class="headerForm">
        <h1 class="headingForm">Edit Data Kendaraan</h1>
    </header>
    <main class="form">
        <?php if ($errorMessage !== ''): ?>
            <p class="message error" role="alert"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form action="update-kendaraan.php" method="POST">
            <input type="hidden" name="nomorSeriAsli" value="<?= htmlspecialchars((string)$kendaraan['Nomor_Seri'], ENT_QUOTES, 'UTF-8') ?>">
            <div class="labelForm">
                <label for="nomorSeri">Nomor Seri:</label>
                <input type="text" id="nomorSeri" name="nomorSeri" maxlength="50" required value="<?= htmlspecialchars((string)$kendaraan['Nomor_Seri'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="labelForm">
                <label for="jenisKendaraan">Jenis Kendaraan:</label>
                <input type="text" id="jenisKendaraan" name="jenisKendaraan" maxlength="100" required value="<?= htmlspecialchars((string)$kendaraan['Jenis_Kendaraan'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="labelForm">
                <label for="kondisi">Kondisi:</label>
                <input type="text" id="kondisi" name="kondisi" maxlength="50" required value="<?= htmlspecialchars((string)$kendaraan['Kondisi'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="labelForm">
                <label for="tanggalPerawatan">Tanggal Akhir Perawatan:</label>
                <input type="date" id="tanggalPerawatan" name="tanggalPerawatan" required value="<?= htmlspecialchars((string)$kendaraan['Tanggal_Akhir_Perawatan'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button type="submit">Simpan Perubahan</button>
            <a class="button-link secondary" href="VehicleAsset.php">Batal</a>
        </form>
    </main>
</body>
</html>