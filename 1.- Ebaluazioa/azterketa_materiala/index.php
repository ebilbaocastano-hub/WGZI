<?php
session_start();
require_once 'functions/functions.php';
require_once 'db/conectiondb.php';

$db = connectDB('neighborhood_connect');
$jarduerak = getActivities($db);

include 'includes/header.php';
    
?>

<h2>Auzoko jarduerak</h2>
<p>Ezagutu gure auzoetako jarduerak eta parte hartu!</p>
<?php  foreach($jarduerak as $jarduera) {?>
    <div class='cards'>
    <article class='card'>
    <img src="images/<?= $jarduera['argazkia'] ?>" alt="Argazkia">
    <div class='card-body'>
    <h3><?= $jarduera['title'] ?> </h3>
    <p><strong>Data:</strong><?=$jarduera['activity_date']?></p>
    <p><strong>Plaza kopurua:</strong><?=$jarduera['capacity']?> </p>
    <p><strong>Elkartea:</strong><?= $jarduera['namea'] ?></p>
    <p><small>Kategoria: <?= $jarduera['namec'] ?></small></p>
    <button type='submit'>Gogokoetara gehitu</button>
    </div>
    </article>
    </div>
<?php } ?>

   
<?php  
    include 'includes/footer.php';
?>