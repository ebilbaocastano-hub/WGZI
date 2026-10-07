<?php if (isset($_SESSION['erabiltzailea'])) { ?>

<header>
        <div class="goiburua">
            <img src="img/logo.png" alt="Tx_Series logoa">

            <nav>
                <a href="Hasiera.php">Hasiera</a>
                <a href="Serieagehitu.php">Seriea gehitu</a>
                <a href="Bilatu.php">Bilatu</a>
                <a href="Estadistikak.php">Estatistikak</a>
                <a href="Logout.php">Logout</a>
            </nav>
        </div>
    </header>
<?php }else{?>
<header>
        <div class="goiburua">
            <img src="img/logo.png" alt="Tx_Series logoa">

            <nav>
                <a href="Hasiera.php">Hasiera</a>
                <a href="Login.php">Login</a>
            </nav>
        </div>
    </header>
<?php }?>