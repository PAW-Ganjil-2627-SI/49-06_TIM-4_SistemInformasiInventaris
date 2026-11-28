<?php
declare(strict_types=1);

require_once __DIR__ . '/koneksi.php';

try {
    $stmt = $pdo->query(
        'SELECT Nomor_Seri, Jenis_Kendaraan, Kondisi, Tanggal_Akhir_Perawatan
         FROM vehicle_asset
         ORDER BY Nomor_Seri ASC'
    );
    $kendaraan = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Vehicle list query failed: ' . $e->getMessage());
    http_response_code(500);
    $kendaraan = [];
    $loadError = 'Data kendaraan tidak dapat dimuat. Pastikan tabel vehicle_asset tersedia dan kolomnya sesuai.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Asset - Inventaris Gudang XYZ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="nav2">
        <a href="Index.php">Home</a>
        <a href="VehicleAsset.php" aria-current="page">Vehicle Asset</a>
    </nav>

    <header class="header2">
        <h1>Vehicle Asset</h1>
    </header>

    <div class="image2">
        <img src="warehouse.jpg" alt="Rak gudang">
    </div>

    <main class="section2">
        <p>Daftar kendaraan yang terdaftar di dalam Gudang XYZ.</p>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
            <p class="message success" role="status">Data kendaraan berhasil ditambahkan.</p>
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
            <p class="message success" role="status">Data kendaraan berhasil diperbarui.</p>
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
            <p class="message success" role="status">Data kendaraan berhasil dihapus.</p>
        <?php endif; ?>

        <?php if (isset($loadError)): ?>
            <p class="message error" role="alert"><?= htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8') ?></p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="tabelKendaraan">
                    <thead>
                        <tr>
                            <th>Nomor Seri</th>
                            <th>Jenis Kendaraan</th>
                            <th>Kondisi</th>
                            <th>Tanggal Akhir Perawatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($kendaraan): ?>
                        <?php foreach ($kendaraan as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$row['Nomor_Seri'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$row['Jenis_Kendaraan'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$row['Kondisi'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$row['Tanggal_Akhir_Perawatan'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a class="button-link small" href="edit-kendaraan.php?nomorSeri=<?= rawurlencode((string)$row['Nomor_Seri']) ?>">Edit</a>
                                        <form action="hapus-kendaraan.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?');">
                                            <input type="hidden" name="nomorSeri" value="<?= htmlspecialchars((string)$row['Nomor_Seri'], ENT_QUOTES, 'UTF-8') ?>">
                                            <button class="button-danger small" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5">Belum ada data kendaraan di database.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="actions">
            <a class="button-link" href="formulir_daftar_kendaraan.php">Tambah Kendaraan</a>
            <a class="button-link secondary" href="tampilkanHasilForm.php">Lihat Data Kendaraan</a>
        </div>
    </main>

    <footer class="footer2">
        <p>Temukan kantor kami di lokasi berikut</p>
        <img src="mapKantor.png" alt="Peta lokasi kantor">
        <ul>
            <li>Rakrian Mahesa Arby</li>
            <li>102022530024</li>
            <li>SI-49-06</li>
        </ul>
    </footer>
</body>
</html>