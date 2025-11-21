<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <?php
    if (  !isset($_GET["Gambar"]) ||
         !isset($_GET["Nama"]) ||
         !isset($_GET["Perusahaan"]) || 
         !isset($_GET["Genre"]) ||
         !isset($_GET["Device"]) ||
         !isset($_GET["Award"])){
        header("Location: vidioke9part1.php");
        exit;
    } ?>
</head>
<body>
    <h1> <?= $_GET["Nama"];?></h1>
    <ul>
        <li class="Foto"><img src="img/<?= $_GET["Gambar"];?>" alt=""></li>
        <li><?= $_GET["Nama"];?></li>
        <li><?= $_GET["Perusahaan"];?></li>
        <li><?= $_GET["Genre"];?></li>
        <li><?= $_GET["Device"];?></li>
        <li><?= $_GET["Award"];?></li>
    </ul>
    <a href="vidioke9part1.php">Kembali Ke Halaman Sebelumnya</a>
</body>
</html>