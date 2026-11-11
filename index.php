<?php
$conn = mysqli_connect("localhost", "root", "", "db_gudang");

$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rak"));
$tersedia = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rak WHERE status='Tersedia'"));
$terisi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rak WHERE status='Terisi'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modul Gudang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Modul Gudang</h1>
    <p>Radithya Awalsyah P - 102022500181</p>
</header>

<nav>
    <a href="index.php">Dashboard</a>
    <a href="gudang.php">Data Gudang</a>
</nav>

<main>
    <h2>Dashboard Gudang</h2>

    <div class="box">
        <h3>Jumlah Rak</h3>
        <p><?php echo $total; ?> Rak</p>
    </div>

    <div class="box">
        <h3>Rak Tersedia</h3>
        <p><?php echo $tersedia; ?> Rak</p>
    </div>

    <div class="box">
        <h3>Rak Terisi</h3>
        <p><?php echo $terisi; ?> Rak</p>
    </div>
</main>

</body>
</html>
