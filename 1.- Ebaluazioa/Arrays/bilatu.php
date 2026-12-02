<?php
session_start();

// 1. Kontrolatu saioa hasita dagoen
/*if (!isset($_SESSION["erabiltzailea"])) {
    header("location: index.php");
    exit();
}*/

include 'header.php';
include 'datuak.php';

// DECLARACIÓN GLOBAL: Garantiza que $liburuak esté disponible en este script
global $liburuak;

// 2. Bilaketa egiteko funtzioa (stripos erabiliz)
function autorezBilatu($liburuak, $bilaketa) {
    $emaitza = [];
    if (is_array($liburuak)) {
        foreach ($liburuak as $liburua) {
            // Autorearen izenean bilatzen dugu, maiuskulak/minuskulak kontuan hartu gabe
            if (stripos($liburua['autorea'], $bilaketa) !== false) {
                $emaitza[] = $liburua;
            }
        }
    }
    return $emaitza;
}

$bilatutako_liburuak = null;
$mezua = "";

// 3. Formularioaren prozesamendua
if (isset($_POST["bidali"])) {
    if (isset($_POST["autorea"]) && !empty($_POST["autorea"])) {
        $bilaketa = $_POST["autorea"];
        $bilatutako_liburuak = autorezBilatu($liburuak, $bilaketa);
    } else {
        $mezua = "Sartu autore baten izena bilatzeko.";
    }
}
?>

<h1>Liburuak Autorez Bilatu</h1>

<!-- Formularioa -->
<form action="bilatu.php" method="POST">
    <label for="autorea">Autorearen izena: </label><br>
    <input type="text" id="autorea" name="autorea" required><br><br>
    
    <input type="submit" name="bidali" value="Bilatu">
</form>

<hr>

<!-- Emaitzen atala -->
<?php if (!empty($mezua)): ?>
    <p style="color: red;"><?php echo $mezua; ?></p>
<?php endif; ?>

<?php if ($bilatutako_liburuak !== null): ?>
    <h2>Bilaketaren emaitzak:</h2>
    
    <?php if (empty($bilatutako_liburuak)): ?>
        <p>Ez da libururik aurkitu autore horrekin.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($bilatutako_liburuak as $liburua): ?>
                <li>
                    <strong><?php echo $liburua['titulua']; ?></strong> - 
                    <?php echo $liburua['autorea']; ?> 
                    (<?php echo $liburua['eskuragarri'] ? 'Eskuragarri' : 'Mailegatuta'; ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php endif; ?>

<?php
include 'footer.php';
?>