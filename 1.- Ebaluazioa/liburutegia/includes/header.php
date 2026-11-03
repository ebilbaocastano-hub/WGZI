<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liburutegia</title>
        <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php 
session_start();
if (isset($_SESSION['erabiltzailea'])) { 
?>

<header>
        <div class="goiburua">
            <h1>LIBURUTEGIA</h1>
            <nav>
                <a href="index.php">Hasiera</a>
                <a href="liburuberriasortu.php">Liburu Berria</a>
                <a href="liburukontsulta.php">Liburuaren Kontsulta</a>
                <a href="bilatzailea.php">Bilatzailea</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>
<?php }else{?>
<header>
        <div class="goiburua">
            <h1>LIBURUTEGIA</h1>
            <nav>
                <a href="index.php">Hasiera</a>
                <a href="liburuberriasortu.php">Liburu Berria</a>
                <a href="liburukontsulta.php">Liburuaren Kontsulta</a>
                <a href="bilatzailea.php">Bilatzailea</a>
            </nav>
        </div>
    </header>
<?php }?>