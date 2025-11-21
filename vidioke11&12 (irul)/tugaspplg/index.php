<?php

$conn = mysqli_connect("localhost", "root", "", "phpdasar");

$result = mysqli_query($conn, "SELECT * FROM mahasiswa");

//$mhs = mysqli_fetch_row($result);
//var_dump($mhs[1]);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <a href="tambah.php">tambah data mahasiswa</a> 
    <br><br>
     
    <table border="1" cellpadding="10" cellpacing="0">

    <tr>
        <th>no.</th>
        <th>Aksi</th>
        <th>gambar</th>
        <th>nrp</th>
        <th>nama</th>
        <th>email</th>
        <th>jurusa</th>
    </tr>
   <?php $i = 1;?>  
<?php while($row = mysqli_fetch_assoc($result) ) : ?>


    <tr>
        <td><?= $row["id"];?></td>
        <td>
            <a href="">ubah</a>
            <a href="hapus.php?id=<?= $row["id"]; ?>" onclick="return confirm('yakin');">hapus</a>

        </td>
        <td><img src="img/<?= $row["gambar"];?>" width="50" ></td>
        <td><?= $row["nrp"];?></td>
        <td><?= $row["nama"];?> </td>
        <td><?= $row["email"];?></td>
        <td> <?= $row["jurusan"];?></td>

    </tr>
    <?php endwhile; ?>
    </table>
</body>
</html>