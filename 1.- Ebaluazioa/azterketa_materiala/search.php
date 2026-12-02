<?php
session_start();
require_once 'functions/functions.php';
require_once 'db/conectiondb.php';

$db = connectDB('neighborhood_connect');
$kategoriak = getCategories($db);
$enviado = false;

if (isset($_POST["bidali"])) {
    $enviado = true;
    // Aqui recogeria NAME="<?php $kategoria['name'], si es que se hace asi.
    $kategoriaHautatuta = $_POST[''];
}

include 'includes/header.php';
?>


<h1>Jaruderak bilatu</h1>
<p>Elkartearen Kategoria</p>

<form action="search.php" method="post">
    <SELECT>
        <?php foreach ($kategoriak as $kategoria) { ?>
            <OPTION NAME="<?php $kategoria['name']  ?>" VALUE="<?php $kategoria['name']  ?>"><?= $kategoria['name'] ?>
            <?php  } ?>
    </SELECT>
    <input type="submit" name="bidali" value="Bidali">
</form>

<?php if ($enviado) { ?>
    <?php $kategoriaActivity = getActivitiesByCategorie($db, $kategoriaHautatuta); ?>
    <?php foreach ($kategoriaActivity as $activity) { ?>
        <div class='cards'>
            <article class='card'>
                <img src="images/<?= $activity['argazkia'] ?>" alt="Argazkia">
                <div class='card-body'>
                    <h3><?= $activity['title'] ?> </h3>
                    <p><strong>Data:</strong><?= $activity['activity_date'] ?></p>
                    <p><strong>Plaza kopurua:</strong><?= $activity['capacity'] ?> </p>
                    <p><strong>Elkartea:</strong><?= $activity['namea'] ?></p>
                    <p><small>Kategoria: <?= $activity['namec'] ?></small></p>
                    <button type='submit'>Gogokoetara gehitu</button>
                </div>
            </article>
        </div>
    <?php } ?>
<?php } ?>


<?php
include 'includes/footer.php';
?>