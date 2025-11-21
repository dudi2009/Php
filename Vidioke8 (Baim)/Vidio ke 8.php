<!DOCTYPE html>
<html lang="en">
<head>
    <title>game</title>
    <style>
             body{
            margin-left: 200px;
            margin-right: 200px;
       
            background-size: cover; /* Memastikan gambar memenuhi seluruh layar */
            background-position: center; /* Menyelaraskan gambar ke tengah */
            background-repeat: no-repeat; /* Mencegah pengulangan gambar */
            background-attachment: fixed;
        }

        </style>
    <?php
    $game = [
        [
        "Gambar" => "gambar01.jpeg",
        "Nama" => "Elden Ring",
        "Perusahaan" => "Formsofware.inc & Bandainamco",
        "Genre" =>  "Action role-playing game, Adventure game, Fighting game, Platform game",
        "Device" => "PlayStation 5, PlayStation 4, Xbox Series X and Series S, Xbox One, Microsoft Windows",
        "Award" => "The Game Award for Game of the Year ·" 
    ],

        [
        "Gambar" => "gambar02.jpeg",
         "Nama" =>"Sekiro",
          "Perusahaan" =>"Formsofware.inc",
         "Genre" =>"Action-adventure game, Action role-playing game",
         "Device" => "PlayStation 4, Xbox One, Microsoft Windows, Google Stadia",
         "Award" => "The Game Award for Game of the Year, The Game Award for Best Action/Adventure"],


        
         [
            "Gambar" => "download.jpeg",
             "Nama" =>"Dark souls",
              "Perusahaan" =>" FromSoftware Inc., BANDAI NAMCO Entertainment, Japan Studio, Bluepoint Games, Virtuos, QLOC",
             "Genre" =>" Action role-playing game",
             "Device" => " PlayStation 4, Microsoft Windows, Xbox One",
             "Award" => " Satellite Award for Outstanding Platform Action/Adventure Game"],
    ];
    ?>
</head>
<body>
    <h1>Game Of The Year (GOTY)</h1>
  <?php foreach ($game as $gim) : ?>
    <ul>
        <li> <img src="img/<?= $gim["Gambar"] ?>" alt="gambar"></li>
        <li> <b>Nama :</b> <?= $gim ["Nama"]; ?></li>
        <li><b>Company:</b> <?= $gim ["Perusahaan"]; ?></li>
        <li><b>Genre:</b> <?=  $gim ["Genre"]; ?></li>
        <li><b>Platform:</b> <?=  $gim ["Device"]; ?></li>
        <li><b>Award/Nomination:</b> <?=  $gim ["Award"]; ?></li>
    </ul>
    <?php endforeach ;?>
    
</body>
</html>