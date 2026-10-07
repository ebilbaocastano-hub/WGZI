<?php
session_start();
require_once 'funtzioak/funtzioak.php';

$errorea = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_SESSION['erabiltzailea'])) {
    $erabiltzailea = $_POST['erabiltzailea'] ?? '';
    $pasahitza = $_POST['pasahitza'] ?? '';

    if ($erabiltzailea !== '' && $pasahitza !== '') {
        $db = connectDB('db_liburutegia');
        $kontsulta = $db->prepare(
            'SELECT erabiltzaile_izena FROM erabiltzaileak WHERE erabiltzaile_izena = :erabiltzailea AND pasahitza = :pasahitza'
        );
        $kontsulta->execute([
            'erabiltzailea' => $erabiltzailea,
            'pasahitza' => $pasahitza,
        ]);

        $kontua = $kontsulta->fetch();
        if ($kontua) {
            session_regenerate_id(true);
            $_SESSION['erabiltzailea'] = $kontua['erabiltzaile_izena'];
        } else {
            $errorea = 'Erabiltzailea edo pasahitza ez dira zuzenak.';
        }
    } 
}

include 'edukiera/header.php';

if (isset($_SESSION['erabiltzailea'])) { ?>
    <main class="main">
        <h2>Ongi Etorri Liburutegira</h2>
        <p>Aukera ezazu egin nahi duzuna:</p>
        <nav class="welcome-actions" aria-label="Liburutegiko aukerak">
            <a class="botonH" href="new.php">Liburu berria sortu</a>
            <a class="botonH" href="liburukontsulta.php">Liburuen kontsulta</a>
            <a class="botonH" href="bilatu.php">Bilatzailea</a>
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
                <p class="login-error"><?= htmlspecialchars($errorea, ENT_QUOTES, 'UTF-8') ?></p>
            <?php } ?>
            <section class="liburuak">
                <form action="hasiera.php" method="post">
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
<?php } include 'edukiera/footer.php';?>
