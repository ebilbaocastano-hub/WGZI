<?php
session_start();

if (isset($_SESSION["erabiltzailea"])) {
    $erabiltzailea = $_SESSION["erabiltzailea"];
} else {
    header("location: index.php");
    exit();
}

include 'header.php';
include 'datuak.php';

global $series;
$mezua = "";
$berria = null;

if (isset($_POST["bidali"])) {
    if (isset($_POST["izenburua"]) && isset($_POST["generoa"]) && isset($_POST["denboraldiak"]) && isset($_POST["balorazioa"]) && isset($_POST["amaituta"])) {
        if (!empty($_POST["izenburua"]) && !empty($_POST["generoa"]) && !empty($_POST["denboraldiak"]) && !empty($_POST["balorazioa"])) {
            
            $amaituta_bool = ($_POST["amaituta"] === "true") ? true : false;

            $berria = [
                "izenburua" => $_POST["izenburua"],
                "generoa" => $_POST["generoa"],
                "denboraldiak" => (int)$_POST["denboraldiak"],
                "balorazioa" => (float)$_POST["balorazioa"],
                "amaituta" => $amaituta_bool,
                "irudia" => "img/default.jpg" 
            ];

            $series[] = $berria;

        } else {
            $mezua = "Datu guztiak behar ditugu.";
        }
    } else {
        $mezua = "Datu guztiak behar ditugu.";
    }
}
?>

<h1>Serie Berria Gehitu</h1>

<?php if (!empty($mezua)) { echo "<p style='color:red;'>$mezua</p>"; } ?>

<form action="gehitu.php" method="POST">

    <label for="izenburua">Izenburua: </label><br>
    <input type="text" id="izenburua" name="izenburua" required><br><br>

    <label for="generoa">Generoa: </label><br>
    <select id="generoa" name="generoa" required>
        <option value="Zientzia fikzioa">Zientzia fikzioa</option>
        <option value="Drama">Drama</option>
        <option value="Fantasia">Fantasia</option>
        <option value="Thriller">Thriller</option>
    </select><br><br>

    <label for="denboraldiak">Denboraldi kopurua: </label><br>
    <input type="number" id="denboraldiak" name="denboraldiak" min="1" required><br><br>

    <label for="balorazioa">Balorazioa: </label><br>
    <input type="number" id="balorazioa" name="balorazioa" min="0" max="10" step="0.1" required><br><br>

    <p>Egoera:</p>
    <input type="radio" id="martxan" name="amaituta" value="false" checked>
    <label for="martxan">Martxan</label><br>
    <input type="radio" id="bukatuta" name="amaituta" value="true">
    <label for="bukatuta">Bukatuta</label><br><br>

    <input type="submit" name="bidali" value="Bidali">

</form>

<?php if ($berria !== null){ ?>
    <h2>Serie berria gehitu da:</h2>
    <article class="seriea">
        <img src="<?php echo $berria['irudia']; ?>" alt="<?php echo $berria['izenburua']; ?>">
        <h2><?php echo $berria['izenburua']; ?></h2>
        <p>Generoa: <?php echo $berria['generoa']; ?></p>
        <p>Denboraldiak: <?php echo $berria['denboraldiak']; ?></p>
        <p>Balorazioa: <?php echo $berria['balorazioa']; ?></p>
        <p>Egoera: <?php echo $berria['amaituta'] ? 'Bukatuta' : 'Martxan'; ?></p>
    </article>
<?php } ?>

<?php
include 'footer.php';
?>