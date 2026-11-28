<?php
declare(strict_types=1);

$errors = [
    'required'  => 'Semua data harus diisi.',
    'length'    => 'Ada data yang melebihi panjang maksimum.',
    'date'      => 'Tanggal tidak valid. Pilih tanggal yang benar.',
    'duplicate' => 'Nomor seri tersebut sudah terdaftar. Gunakan nomor seri lain.',
    'database'  => 'Data gagal disimpan. Periksa nama tabel dan kolom database.',
];
$errorKey = (string)($_GET['error'] ?? '');
$errorMessage = $errors[$errorKey] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Kendaraan Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="nav2">
        <a href="VehicleAsset.php">Kembali ke Vehicle Asset</a>
        <a href="Index.php">Home</a>
    </nav>

    <header class="headerForm">
        <h1 class="headingForm">Formulir Daftar Kendaraan Baru</h1>
    </header>

    <main class="form">
        <?php if ($errorMessage !== ''): ?>
            <p class="message error" role="alert"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="proses-insert.php" method="POST">
            <div class="labelForm">
                <label for="nomorSeri">Nomor Seri:</label>
                <input type="text" id="nomorSeri" name="nomorSeri" maxlength="50" required>
            </div>

            <div class="labelForm">
                <label for="jenisKendaraan">Jenis Kendaraan:</label>
                <input type="text" id="jenisKendaraan" name="jenisKendaraan" maxlength="100" required>
            </div>

            <div class="labelForm">
                <label for="kondisi">Kondisi:</label>
                <input type="text" id="kondisi" name="kondisi" maxlength="50" required>
            </div>

            <div class="labelForm">
                <label for="tanggalPerawatan">Tanggal Akhir Perawatan:</label>
                <input type="date" id="tanggalPerawatan" name="tanggalPerawatan" required>
            </div>

            <button class="buttonSubmit" type="submit">Kirim</button>
        </form>
    </main>
</body>
</html>
