<?php
session_start();
require_once 'functions/functions.php';
require_once 'db/conectiondb.php';

$db = connectDB('neighborhood_connect');
$elkarteak = getAssociations($db);
$kategoriak = getCategories($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $izenburua = $_POST['izenburua'] ?? '';
    $data = $_POST['data'] ?? '';
    $plazaKopurua = $_POST['plazaKopurua'] ?? '';

    if ($izenburua === '' || $data === '' || $plazaKopurua === '' ) {
        $errorea = 'Bete eremu guztiak behar bezala.';
    } else {
        try {
            createActivity(libraryDatabase(), $izenburua, $data, $plazaKopurua);
        } catch (PDOException $e) {
            error_log($e->getMessage());
        }
    }
}

include 'includes/header.php';
?>

<h1>Jarduera berria</h1>

<form action="add.php" method="post">
    <label for="izenburua">Izenburua (30 Karaktere)</label>
    <br>
    <input type="text" name="izenburua" id="izenburua" minlength="1" maxlength="30" required>
    <br>
    <br>
    <label for="data">Data:</label>
    <br>
    <input type="date" name="data" id="data" required>
    <br>
    <br>
    <label for="plazaKopurua">Plaza Kopurua</label>
    <br>
    <input type="plazaKopurua" name="plazaKopurua" id="plazaKopurua" required>
    <br>
    <br>
    <label for="elkartea">Elkartea</label>
    <br>
    <SELECT>
        <?php foreach ($elkarteak as $elkartea) { ?>
            <OPTION VALUE="<?php $elkartea['name']  ?>"><?= $elkartea['name'] ?>
        <?php  } ?>
    </SELECT>    
    <br>
    <br>
    <label for="kategoria">Kategoria</label>
    <br>
    <SELECT>
        <?php foreach ($kategoriak as $kategoria) { ?>
            <OPTION NAME="<?php $kategoria['name']  ?>" VALUE="<?php $kategoria['name']  ?>"><?= $kategoria['name'] ?>
            <?php  } ?>
    </SELECT>
    <input type="submit" value="Gehitu">
</form>
<?php
include 'includes/footer.php';
?>