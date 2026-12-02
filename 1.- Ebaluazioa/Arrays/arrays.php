<?php
// Inportamos los datos. $liburuak ya está disponible en el entorno global.
include 'datuak.php';

function eskuragarriDaudenak($liburuak)
{
    $eskuragarriLiburuak = [];
    foreach ($liburuak as $liburua) {
        if ($liburua['eskuragarri'] == true) {
            // Usar corchetes es la forma moderna y rápida de hacer array_push en PHP
            $eskuragarriLiburuak[] = $liburua;

            // Pero con array_push también funciona, aunque es más verboso:
            // array_push($eskuragarriLiburuak, $liburua);
        }
    }
    return $eskuragarriLiburuak;
}

function liburuaMailegatu(&$liburuak, $bilaketa)
{
    // Usamos $key para acceder a la posición exacta y modificar el array original
    foreach ($liburuak as $key => $liburua) {

        // 1. stripos devuelve la posición numérica si lo encuentra, o false si no
        if (stripos($liburua['titulua'], $bilaketa) !== false) {

            // 2. Comprobamos si el libro está disponible
            if ($liburua['eskuragarri'] == true) {

                // 3. Modificamos el estado a false usando la clave ($key)
                $liburuak[$key]['eskuragarri'] = false;
                return true; // Terminamos la función con éxito
            }
        }
    }
    // Si acaba el bucle y no ha devuelto true, significa que no lo encontró o no estaba disponible
    return false;
}
?>
<!DOCTYPE html>
<html lang="eu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array Ariketak</title>
</head>

<body>
    <h1>1. Stripos erabiltzen liburua mailegatzeko</h1>
    <?php
    // ORDEN CORRECTO: 
    // Primero intentamos prestar el libro. Al pasar $liburuak por referencia (&), 
    // se modifica directamente el array original traído de 'datuak.php'.
    $mailegua_ondo = liburuaMailegatu($liburuak, "hirugarren");

    // Imprimimos el resultado de la operación (true/false)
    echo "<p>Mailegua burutu da? ";
    var_dump($mailegua_ondo);
    echo "</p>";
    ?>

    <h1>2. Liburuak eskuragarri</h1>
    <ul>
        <?php
        // Como el préstamo se hizo arriba, al llamar a esta función ahora, 
        // "Hirugarren Liburua" ya tiene eskuragarri = false y no aparecerá en la lista.
        $liburuFiltratuak = eskuragarriDaudenak($liburuak);

        foreach ($liburuFiltratuak as $liburua) {
            echo "<li>" . $liburua['titulua'] . " - " . $liburua['autorea'] . "</li>";
        }
        ?>
    </ul>

    <h1>3. Array-aren egoera osoa</h1>
    <?php
    // Verificamos visualmente que el array original ha cambiado por completo
    echo "<pre>";
    var_dump($liburuak);
    echo "</pre>";
    ?>
</body>

</html>