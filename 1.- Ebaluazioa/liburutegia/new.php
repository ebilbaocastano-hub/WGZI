<?php 
session_start();

if (!isset($_SESSION['erabiltzailea'])) {
    header('Location: hasiera.php');
    exit;
}

require_once 'funtzioak/funtzioak.php';

$errorea = '';
$mezua = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $izenburua = $_POST['izenburua'] ?? '';
    $autorea = $_POST['autorea'] ?? '';
    $eskuragarri = $_POST['eskuragarri'] ?? '';

    if ($izenburua === '' || $autorea === '' || !in_array($eskuragarri, ['true', 'false'], true)) {
        $errorea = 'Bete eremu guztiak behar bezala.';
    } else {
        try {
            $db = connectDB('db_liburutegia');
            $kontsulta = $db->prepare(
                'INSERT INTO liburuak (titulua, autorea, eskuragarri) VALUES (:izenburua, :autorea, :eskuragarri)'
            );
            $kontsulta->execute([
                'izenburua' => $izenburua,
                'autorea' => $autorea,
                'eskuragarri' => $eskuragarri === 'true' ? 1 : 0,
            ]);
            $mezua = 'Liburua ondo gorde da.';
        } catch (PDOException $e) {
            $errorea = 'Ezin izan da liburua gorde. Saiatu berriro.';
        }
    }
}

include 'edukiera/header.php'; ?>
  <main class="login-main">
        <div class="hasieraL">
            <h2>LIBURU BERRIA SORTU </h2>
            <?php if ($mezua !== '') { ?>
                <p class="login-success"><?= $mezua ?></p>
            <?php } ?>
            <?php if ($errorea !== '') { ?>
                <p class="login-error"><?= $errorea ?></p>
            <?php } ?>
            <section class="liburuak">
                <form action="new.php" method="post">
                    <label for="izenburua">Izenburua (4-50 Karaktere)</label>
                    <br>
                    <input type="text" name="izenburua" id="izenburua" minlength="4" maxlength="50" required>
                    <br>
                    <br>
                    <label for="autorea">Autorea:</label>
                    <br>
                    <input type="text" name="autorea" id="autorea" required>
                    <br>
                    <br>

                    <label for="eskuragarri">Eskuragarri dago?</label>
                    <br>
                    <div class="opciones">
                        <label><input type="radio" name="eskuragarri" value="true" required> Bai</label>
                        <label><input type="radio" name="eskuragarri" value="false"> Ez</label>
                    </div>

                    <br>
                    <br>

                    <div class="form-actions">
                        <input type="submit" value="Gorde">
                        <a class="form-back" href="hasiera.php">Itzuli</a>
                    </div>
                </form>
            </section>
        </div>
    </main>
<?php include 'edukiera/footer.php';?>
