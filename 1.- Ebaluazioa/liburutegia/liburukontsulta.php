<?php 
session_start();

require_once 'functions/functions.php';
requireAuthenticatedUser();
$csrfToken = getCsrfToken();

$errorea = '';
$mezua = $_SESSION['liburukontsulta_mezua'] ?? '';
unset($_SESSION['liburukontsulta_mezua']);
$editatzekoLiburua = null;
$liburuak = [];

try {
    $db = libraryDatabase();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!isValidCsrfToken($token)) {
            throw new RuntimeException('Eskaera baliogabea. Berritu orria eta saiatu berriro.');
        }

        $ekintza = $_POST['ekintza'] ?? '';
        $kodea = filter_var($_POST['kodea'] ?? null, FILTER_VALIDATE_INT);
        if (!$kodea) {
            throw new RuntimeException('Liburuaren kodea ez da baliozkoa.');
        }

        if ($ekintza === 'ezabatu') {
            deleteLibraryBook($db, $kodea);
            $_SESSION['liburukontsulta_mezua'] = 'Liburua ezabatu da.';
            header('Location: liburukontsulta.php');
            exit;
        }

        if ($ekintza === 'aldatu') {
            $titulua = trim($_POST['titulua'] ?? '');
            $autorea = trim($_POST['autorea'] ?? '');
            $eskuragarri = $_POST['eskuragarri'] ?? '';
            if (strlen($titulua) < 4 || strlen($titulua) > 50 || $autorea === '' || !in_array($eskuragarri, ['0', '1'], true)) {
                throw new RuntimeException('Egiaztatu izenburua, autorea eta eskuragarritasuna.');
            }

            updateLibraryBook($db, $kodea, $titulua, $autorea, $eskuragarri);
            $_SESSION['liburukontsulta_mezua'] = 'Liburuaren datuak eguneratu dira.';
            header('Location: liburukontsulta.php');
            exit;
        }

        throw new RuntimeException('Ekintza ezezaguna.');
    }

    if (isset($_GET['aldatu'])) {
        $kodea = filter_var($_GET['aldatu'], FILTER_VALIDATE_INT);
        if ($kodea) {
            $editatzekoLiburua = getLibraryBookById($db, $kodea);
        }
    }

    $liburuak = getLibraryBooks($db);
} catch (RuntimeException $e) {
    $errorea = $e->getMessage();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $errorea = 'Ezin izan dira liburuak kargatu edo aldatu.';
}

include 'includes/header.php'; ?>

<main class="book-list-page">
    <h2>LIBURUEN KONTSULTA</h2>
    <div class="book-list-add">
        <a class="orange-button" href="new.php">Liburu berria sortu</a>
    </div>

    <?php if ($mezua !== '') { ?>
        <p class="book-notice book-notice-success"><?= liburutegiaEscape($mezua) ?></p>
    <?php } ?>
    <?php if ($errorea !== '') { ?>
        <p class="book-notice book-notice-error"><?= liburutegiaEscape($errorea) ?></p>
    <?php } ?>

    <?php if ($editatzekoLiburua) { ?>
        <section class="book-edit-panel">
            <h3>Liburua aldatu</h3>
            <form method="post" action="liburukontsulta.php">
                <input type="hidden" name="csrf_token" value="<?= liburutegiaEscape($csrfToken) ?>">
                <input type="hidden" name="ekintza" value="aldatu">
                <input type="hidden" name="kodea" value="<?= (int) $editatzekoLiburua['kodea'] ?>">
                <label for="titulua">Izenburua</label>
                <input type="text" name="titulua" id="titulua" minlength="4" maxlength="50" required value="<?= liburutegiaEscape($editatzekoLiburua['titulua']) ?>">
                <label for="autorea">Autorea</label>
                <input type="text" name="autorea" id="autorea" required value="<?= liburutegiaEscape($editatzekoLiburua['autorea']) ?>">
                <label for="eskuragarri">Eskuragarri?</label>
                <select name="eskuragarri" id="eskuragarri">
                    <option value="1" <?= (int) $editatzekoLiburua['eskuragarri'] === 1 ? 'selected' : '' ?>>Bai</option>
                    <option value="0" <?= (int) $editatzekoLiburua['eskuragarri'] === 0 ? 'selected' : '' ?>>Ez</option>
                </select>
                <div class="book-edit-actions">
                    <button class="orange-button" type="submit">Gorde</button>
                    <a class="orange-button" href="liburukontsulta.php">Utzi</a>
                </div>
            </form>
        </section>
    <?php } ?>

    <p class="book-count"><strong>Guztira:</strong> <?= count($liburuak) ?> liburu aurkitu dira</p>
    <div class="book-table-wrap">
        <table class="book-table">
            <thead>
                <tr>
                    <th scope="col">Kodea</th>
                    <th scope="col">Izenburua</th>
                    <th scope="col">Autorea</th>
                    <th scope="col">Eskuragarri?</th>
                    <th scope="col">Ekintzak</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($liburuak) { ?>
                    <?php foreach ($liburuak as $liburua) { ?>
                        <tr>
                            <td><?= (int) $liburua['kodea'] ?></td>
                            <td><?= liburutegiaEscape($liburua['titulua']) ?></td>
                            <td><?= liburutegiaEscape($liburua['autorea']) ?></td>
                            <td><?= (int) $liburua['eskuragarri'] === 1 ? 'Bai' : 'Ez' ?></td>
                            <td class="book-actions">
                                <a class="orange-button" href="liburukontsulta.php?aldatu=<?= (int) $liburua['kodea'] ?>">Aldatu</a>
                                <form method="post" action="liburukontsulta.php" onsubmit="return confirm('Ziur liburu hau ezabatu nahi duzula?');">
                                    <input type="hidden" name="csrf_token" value="<?= liburutegiaEscape($csrfToken) ?>">
                                    <input type="hidden" name="ekintza" value="ezabatu">
                                    <input type="hidden" name="kodea" value="<?= (int) $liburua['kodea'] ?>">
                                    <button class="orange-button" type="submit">Ezabatu</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td class="book-empty" colspan="5">Ez da libururik aurkitu.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>
<?php include 'includes/footer.php';?>