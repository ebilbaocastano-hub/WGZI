<?php
session_start();

require_once 'functions/functions.php';
requireAuthenticatedUser();

$errorea = '';
$liburuak = [];
$izenburuaSarrera = $_GET['izenburua'] ?? '';
$autoreaSarrera = $_GET['autorea'] ?? '';
$eskuragarriSarrera = $_GET['eskuragarri'] ?? '';

if (!is_string($izenburuaSarrera) || !is_string($autoreaSarrera) || !is_string($eskuragarriSarrera)) {
    $errorea = 'Bilaketaren datuak ez dira baliozkoak.';
}

$izenburua = is_string($izenburuaSarrera) ? trim($izenburuaSarrera) : '';
$autorea = is_string($autoreaSarrera) ? trim($autoreaSarrera) : '';
$eskuragarri = is_string($eskuragarriSarrera) ? $eskuragarriSarrera : '';

if ($errorea === '' && !in_array($eskuragarri, ['', '0', '1'], true)) {
    $errorea = 'Eskuragarritasunaren balioa ez da baliozkoa.';
}

if ($errorea === '') {
    try {
        $liburuak = searchLibraryBooks(libraryDatabase(), $izenburua, $autorea, $eskuragarri);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errorea = 'Ezin izan dira liburuak bilatu. Saiatu berriro.';
    }
}

include 'includes/header.php'; ?>

<main class="book-search-page">
    <h2>BILATZAILEA</h2>
    <p class="book-search-description">Liburuen kontsulta moduko orria izango dugu, baina kasu honetan liburu zehatz bat bilatzeko aukera emango dugu.</p>

    <?php if ($errorea !== '') { ?>
        <p class="book-notice book-notice-error"><?= liburutegiaEscape($errorea) ?></p>
    <?php } ?>

    <form class="book-search-form" action="bilatzailea.php" method="get">
        <div class="book-search-field">
            <label for="izenburua">Izenburua</label>
            <input type="search" name="izenburua" id="izenburua" value="<?= liburutegiaEscape($izenburua) ?>">
        </div>
        <div class="book-search-field">
            <label for="autorea">Autorea</label>
            <input type="search" name="autorea" id="autorea" value="<?= liburutegiaEscape($autorea) ?>">
        </div>
        <fieldset class="book-search-availability">
            <legend>Erabilgarri?</legend>
            <label><input type="radio" name="eskuragarri" value="1" <?= $eskuragarri === '1' ? 'checked' : '' ?>> Bai</label>
            <label><input type="radio" name="eskuragarri" value="0" <?= $eskuragarri === '0' ? 'checked' : '' ?>> Ez</label>
        </fieldset>
        <div class="book-search-actions">
            <button class="orange-button" type="submit">Bilatu</button>
            <a class="orange-button" href="bilatzailea.php">Garbitu</a>
        </div>
    </form>

    <?php if ($errorea === '') { ?>
        <?php if ($izenburua !== '' || $autorea !== '' || $eskuragarri !== '') { ?>
            <p class="book-search-summary"><strong>Bilaketa:</strong>
                <?= liburutegiaEscape(implode(' · ', describeLibrarySearch($izenburua, $autorea, $eskuragarri))) ?>
            </p>
        <?php } ?>

        <div class="book-table-wrap">
            <table class="book-table">
                <thead>
                    <tr>
                        <th scope="col">Kodea</th>
                        <th scope="col">Izenburua</th>
                        <th scope="col">Autorea</th>
                        <th scope="col">Erabilgarri?</th>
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
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td class="book-empty" colspan="4">Ez da libururik aurkitu.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</main>
<?php include 'includes/footer.php'; ?>