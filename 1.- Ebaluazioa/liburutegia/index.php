<?php
session_start();
require_once 'functions/functions.php';

$errorea = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_SESSION['erabiltzailea'])) {
    $erabiltzailea = $_POST['erabiltzailea'] ?? '';
    $pasahitza = $_POST['pasahitza'] ?? '';

    if ($erabiltzailea !== '' && $pasahitza !== '') {
        $db = libraryDatabase();
        $kontua = authenticateLibraryUser($db, $erabiltzailea, $pasahitza);
        if ($kontua !== null) {
            session_regenerate_id(true);
            $_SESSION['erabiltzailea'] = $kontua;
        } else {
            $errorea = 'Erabiltzailea edo pasahitza ez dira zuzenak.';
        }
    } 
}

include 'includes/header.php';

if (isset($_SESSION['erabiltzailea'])) { ?>
    <main class="main">
        <h2>Ongi Etorri Liburutegira</h2>
        <p>Aukera ezazu egin nahi duzuna:</p>
        <nav class="welcome-actions" aria-label="Liburutegiko aukerak">
            <a class="botonH" href="liburuberriasortu.php">Liburu berria sortu</a>
            <a class="botonH" href="liburukontsulta.php">Liburuen kontsulta</a>
            <a class="botonH" href="bilatzailea.php">Bilatzailea</a>
        </nav>
        <section class="info" aria-labelledby="system-info-title">
            <h3 id="system-info-title">Sistema informazioa</h3>
            <p>Sistema honek liburuak kudeatzeko aukera ematen du:</p>
            <ul>
                <li>Liburu berriak gehitu</li>
                <li>Dauden liburuak kontsultatu</li>
                <li>Liburu datuak aldatu</li>
                <li>Liburuak ezabatu</li>
                <li>Bilaketa aurreratua egin</li>
            </ul>
        </section>
    </main>
<?php } else { ?>
    <main class="login-main">
        <div class="hasieraL">
            <h2>LOGEATU</h2>
            <?php if ($errorea !== '') { ?>
                <p class="login-error"><?= liburutegiaEscape($errorea) ?></p>
            <?php } ?>
            <section class="liburuak">
                <form action="index.php" method="post">
                    <label for="erabiltzailea">Erabiltzailea:</label>
                    <br>
                    <input type="text" name="erabiltzailea" id="erabiltzailea" required>
                    <br>
                    <br>

                    <label for="pasahitza">Pasahitza:</label>
                    <br>
                    <input type="password" name="pasahitza" id="pasahitza" required>
                    <br>
                    <br>

                    <input type="submit" value="Login">
                </form>
            </section>
        </div>
    </main>
<?php } include 'includes/footer.php';?>
