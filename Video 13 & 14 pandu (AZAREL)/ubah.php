<?php
require 'functions.php';

// ambil data di URL
$id = $_GET["id"];

// query data mahasiswa berdasarkan id
$mhs = query("SELECT * FROM mahasiswa WHERE id = $id")[0];


// cek apakah tombol submit sudah ditekan atau belum
if (isset ($_POST["submit"]) ) {
// ambil data dari tiap elemen dalam form
   

    

    // cek apakah data berhasil di tambahkan atau tidak
    if (ubah($_POST) > 0 ) {
        echo "
        <script> 
            alert('data berhasil diubah!');
            document.location.href = 'indeks.php';
        </script>";
    } else {
        echo "
        <script> 
            alert('data gagal diubah!');
            document.location.href = 'indeks.php';
        </script>";
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Mahasiswa</title>
</head>
<body>
    <h1>Ubah Data Mahasiswa</h1>

    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $mhs["id"];?>">
    <ul>
        <li>
            <label for="nrp">NRP :</label>
            <input type="text" name="nrp" id="nrp"
            required value="<?= $mhs["nrp"]; ?>">
        </li>
        <li>
             <label for="nrp">Nama :</label>
            <input type="text" name="nama" id="nama"
            required value="<?= $mhs["nama"]; ?>">
        </li>
        <li>
            <label for="nrp">Email :</label>
            <input type="text" name="email" id="email" required value="<?= $mhs["email"]; ?>">
        </li>
        <li>
            <label for="nrp">Jurusan :</label>
            <input type="text" name="jurusan" id="jurusan" required value="<?= $mhs["jurusan"]; ?>">
        </li>
        <li>
        <label for="nrp">Gambar :</label>
        <input type="text" name="gambar" id="gambar"required value="<?= $mhs["gambar"]; ?>">
        </li>
        <li>
            <button type="submit" name="submit">Ubah Data!</button>
        </li>
    </ul>


    </form>


</body>
</html>