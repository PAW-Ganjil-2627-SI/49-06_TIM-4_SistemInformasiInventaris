<?php
$conn = mysqli_connect("localhost", "root", "", "db_gudang");

if (isset($_POST["simpan"])) {
    $kode = $_POST["kode_rak"];
    $zona = $_POST["zona"];
    $status = $_POST["status"];

    $stmt = mysqli_prepare($conn, "INSERT INTO rak (kode_rak, zona, status) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $kode, $zona, $status);
    mysqli_stmt_execute($stmt);

    header("Location: gudang.php");
    exit;
}

$hasil = mysqli_query($conn, "SELECT * FROM rak");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Gudang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Data Gudang</h1>
    <p>Radithya Awalsyah P - 102022500181</p>
</header>

<nav>
    <a href="index.php">Dashboard</a>
    <a href="gudang.php">Data Gudang</a>
</nav>

<main>
    <h2>Informasi Gudang</h2>

    <p><b>Nama Gudang:</b> Gudang Utama</p>
    <p><b>Lokasi:</b> Bandung</p>
    <p><b>Status:</b> Aktif</p>

    <h2>Zonasi Gudang</h2>

    <p><b>Zona A:</b> Barang Masuk</p>
    <p><b>Zona B:</b> Penyimpanan</p>
    <p><b>Zona C:</b> Barang Keluar</p>

    <h2>Tambah Data Rak</h2>

    <form method="post">
        <p>Kode Rak: <input type="text" name="kode_rak" required></p>
        <p>Zona:
            <select name="zona">
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
            </select>
        </p>
        <p>Status:
            <select name="status">
                <option value="Tersedia">Tersedia</option>
                <option value="Terisi">Terisi</option>
            </select>
        </p>
        <button type="submit" name="simpan">Simpan</button>
    </form>

    <h2>Data Rak</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Kode Rak</th>
            <th>Zona</th>
            <th>Status</th>
        </tr>
        <?php $no = 1; ?>
        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row["kode_rak"]; ?></td>
            <td><?php echo $row["zona"]; ?></td>
            <td><?php echo $row["status"]; ?></td>
        </tr>
        <?php } ?>
    </table>
</main>

</body>
</html>