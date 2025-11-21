<?php
    $mahasiswa = [
        ["Ghoits", "089822345656", "Teknik PPLG", "GhoitsBro@gmail.com"],
        ["Galih Wibowo", "089825567566", "Teknik Perikanan", "Wibowo@gmail.com"],
        ["Cleo Ambarawa", "089823445646", "Teknik Prologi", "Amarawa@gmail.com"],
    
    ];

?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body>

<h1>Daftar Mahasiswa</h1>

<?php foreach( $mahasiswa as $mhs ) : ?>
<ul>
    <li>Nama : <?= $mhs[0]; ?></li>
    <li>NRP : <?= $mhs[1]; ?></li>
    <li>Jurusan : <?= $mhs[2]; ?></li>
    <li>Email : <?= $mhs[3]; ?></li>
</ul>
<?php endforeach; ?>    


</body>
</html>