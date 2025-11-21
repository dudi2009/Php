<?php
if (isset($_POST["submit"])) {
    if ($_POST["Username"] == "orang" && $_POST ["Password"] == "5132"){   
   header("Location:vidioke9post01.php");
   exit;
}
else {
    $eror=true;
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Document</title>
<style>
    .Kesalahan{
        color: red;
    }
</style>
</head>
<body>
   
    <h1>Login Username & Password</h1>
  
    <?php if (isset ($eror)) : ?>
    <p class="Kesalahan">USERNAME / PASSWOED SALAH</p>
    <?php endif; ?>
    <ul>
        <form action="" method="post">
        <li>
            <table for="Username" >Usernanme</table>
            <input type="text" name="Username" id="Username">
        </li>
        <li>
            <table for="Password" >Password</table>
            <input type="Password" name="Password" id="Password">
        </li>
        <li>
          <button type="submit" name="submit">Login</button>
        </li>
        </form>

    </ul>
</body>
</html>