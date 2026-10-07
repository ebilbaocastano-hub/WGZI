<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liburutegia</title>
        <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php if (isset($_SESSION['erabiltzailea'])) { ?>

<header>
        <div class="goiburua">
            <h1>LIBURUTEGIA</h1>
            <nav>
                <a href="hasiera.php">Hasiera</a>
                <a href="new.php">Liburu Berria</a>
                <a href="liburukontsulta.php">Liburuaren Kontsulta</a>
                <a href="bilatu.php">Bilatzailea</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>
<?php }else{?>
<header>
        <div class="goiburua">
            <h1>LIBURUTEGIA</h1>
            <nav>

            </nav>
        </div>
    </header>
<?php }?>