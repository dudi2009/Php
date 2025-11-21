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
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Get</title>
</head>
<body>
    <h1>Daftar GOTY</h1>
    <?php foreach ($game as $gim) : ?>
        <ul>
            <li>
                <a href="vidioke9part2.php?
                Gambar=<?=$gim["Gambar"]; ?>&
                Nama=<?=$gim["Nama"];?>&
                Perusahaan=<?=$gim["Perusahaan"]; ?>&
                Genre=<?=$gim["Genre"] ;?>&
                Device=<?=$gim["Device"] ;?>&
                Award=<?=$gim["Award"]; ?>&">
                
                <?= $gim["Nama"]; ?> </a>
            </li>
        </ul>
    <?php endforeach ; ?>
    
</body>
</html>