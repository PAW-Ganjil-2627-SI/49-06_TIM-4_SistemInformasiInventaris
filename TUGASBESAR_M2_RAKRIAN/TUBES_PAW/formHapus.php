<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Kendaraan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="nav2">
        <a href="VehicleAsset.php">Kembali ke Vehicle Asset</a>
        <a href="Index.php">Home</a>
    </nav>

    <header class="headerForm">
        <h1 class="headingForm">Formulir Hapus Kendaraan</h1>
    </header>

    <main class="form">
        <form action="hapus.php" method="POST">
            <div class="labelForm">
                <label for="nomorSeri">Nomor Seri:</label>
                <input type="text" id="nomorSeri" name="nomorSeri" maxlength="50" required>
            </div>

            <button class="buttonSubmit" type="submit">Hapus</button>
        </form>
    </main>
</body>
</html>