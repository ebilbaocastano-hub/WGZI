<?php
// EJERCICIO 1. PHP se ejecuta primero; el HTML de abajo muestra sus resultados.

// Paso 1. const declara valores que no deben cambiar durante el programa.
// Las constantes no llevan $. Los decimales en PHP se escriben con punto.
const DENDA_IZENA = 'TxShop Txurdinaga';
const BEZ_EHUNEKOA = 21;
const GARRAIO_PREZIOA = 5.99;
const DOAN_GARRAIO_MUGA = 50;

// Paso 2. Cada variable empieza por $ y guarda un dato: texto, decimal o entero.
$produktu1_izena = 'Ordenagailu sagua';
$produktu1_prezioa = 25.50;
$produktu1_kantitatea = 2;
$produktu2_izena = 'Teklatua';
$produktu2_prezioa = 45.00;
$produktu2_kantitatea = 1;
$produktu3_izena = 'Pantaila kablea';
$produktu3_prezioa = 15.75;
$produktu3_kantitatea = 3;

// Paso 3. * multiplica el precio de cada unidad por su cantidad.
$produktu1_guztira = $produktu1_prezioa * $produktu1_kantitatea;
$produktu2_guztira = $produktu2_prezioa * $produktu2_kantitatea;
$produktu3_guztira = $produktu3_prezioa * $produktu3_kantitatea;

// Paso 4. + suma los importes. / divide entre 100 para aplicar el porcentaje.
// round(..., 2) redondea el IVA a céntimos antes de sumarlo a la factura.
$azpitotala = $produktu1_guztira + $produktu2_guztira + $produktu3_guztira;
$bez_kantitatea = round($azpitotala * BEZ_EHUNEKOA / 100, 2);

// Paso 5. El enunciado dice «más de 50», por eso usamos >, no >=.
// Comparamos el subtotal de los productos, antes del IVA y del transporte.
if ($azpitotala > DOAN_GARRAIO_MUGA) {
    $garraio_kostua = 0;
} else {
    $garraio_kostua = GARRAIO_PREZIOA;
}
$faktura_totala = $azpitotala + $bez_kantitatea + $garraio_kostua;

// Paso 6. La cantidad total suma unidades, no tipos de producto: 2 + 1 + 3.
$produktu_kopurua = $produktu1_kantitatea + $produktu2_kantitatea + $produktu3_kantitatea;

// max devuelve el precio unitario más alto. Después buscamos su nombre.
$max_prezioa = max($produktu1_prezioa, $produktu2_prezioa, $produktu3_prezioa);
if ($max_prezioa === $produktu1_prezioa) {
    $garestiena = $produktu1_izena;
} elseif ($max_prezioa === $produktu2_prezioa) {
    $garestiena = $produktu2_izena;
} else {
    $garestiena = $produktu3_izena;
}

// La media de precios de los tres productos NO pondera las cantidades.
$batez_besteko_prezioa = ($produktu1_prezioa + $produktu2_prezioa + $produktu3_prezioa) / 3;
// Como dato adicional, la media por unidad comprada sí pondera las cantidades.
$batez_besteko_unitatea = $azpitotala / $produktu_kopurua;

// Paso 7. date usa la zona horaria indicada. El array traduce los meses al euskera.
date_default_timezone_set('Europe/Madrid');
$hilabeteak = [1 => 'Urtarrila', 'Otsaila', 'Martxoa', 'Apirila', 'Maiatza', 'Ekaina',
    'Uztaila', 'Abuztua', 'Iraila', 'Urria', 'Azaroa', 'Abendua'];
$data = date('Y') . 'ko ' . $hilabeteak[(int) date('n')] . ' · ' . date('d/m/Y');

// Paso 8. Una función evita repetir el formato del dinero en todas las celdas.
// number_format devuelve TEXTO: lo usamos al mostrar, no para seguir calculando.
function euroak(float $prezioa): string
{
    return number_format($prezioa, 2, ',', '.') . ' €';
}
?>
<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= DENDA_IZENA ?> · Faktura</title>
    <link rel="stylesheet" href="../../estilos.css">
</head>
<body>
<header>
    <a href="../../index.php">← Ariketak / Ejercicios</a>
    <h1><?= DENDA_IZENA ?></h1>
    <p>Faktura · <?= $data ?></p>
</header>
<main>
    <section>
        <h2>Erosketaren zerrenda</h2>
        <div class="tabla-contenedor">
            <table>
                <caption>Produktuak eta prezioak</caption>
                <thead><tr><th scope="col">Izena</th><th scope="col" class="numero">Prezioa</th><th scope="col" class="numero">Kantitatea</th><th scope="col" class="numero">Guztira</th></tr></thead>
                <tbody>
                    <?php // <?= ... es la abreviatura de <?php echo ...; ?>
                    <tr><td><?= $produktu1_izena ?></td><td class="numero"><?= euroak($produktu1_prezioa) ?></td><td class="numero"><?= $produktu1_kantitatea ?></td><td class="numero"><?= euroak($produktu1_guztira) ?></td></tr>
                    <tr><td><?= $produktu2_izena ?></td><td class="numero"><?= euroak($produktu2_prezioa) ?></td><td class="numero"><?= $produktu2_kantitatea ?></td><td class="numero"><?= euroak($produktu2_guztira) ?></td></tr>
                    <tr><td><?= $produktu3_izena ?></td><td class="numero"><?= euroak($produktu3_prezioa) ?></td><td class="numero"><?= $produktu3_kantitatea ?></td><td class="numero"><?= euroak($produktu3_guztira) ?></td></tr>
                </tbody>
            </table>
        </div>
    </section>
    <div class="rejilla">
        <section>
            <h2>Laburpena</h2>
            <table><tbody>
                <tr><th scope="row">Azpitotala</th><td class="numero"><?= euroak($azpitotala) ?></td></tr>
                <tr><th scope="row">BEZ (<?= BEZ_EHUNEKOA ?> %)</th><td class="numero"><?= euroak($bez_kantitatea) ?></td></tr>
                <tr><th scope="row">Garraio kostua</th><td class="numero"><?= euroak($garraio_kostua) ?></td></tr>
                <tr class="total"><th scope="row">TOTALA</th><td class="numero"><?= euroak($faktura_totala) ?></td></tr>
            </tbody></table>
            <p>50 €-tik gorako azpitotalarekin, garraioa doan.</p>
        </section>
        <section>
            <h2>Estatistikak</h2>
            <dl>
                <dt>Produktu kopuru totala</dt><dd><?= $produktu_kopurua ?></dd>
                <dt>Produktu garestiena</dt><dd><?= $garestiena ?> (<?= euroak($max_prezioa) ?>)</dd>
                <dt>Batez besteko prezioa</dt><dd><?= euroak($batez_besteko_prezioa) ?> (3 produktu motak)</dd>
                <dt>Erositako unitateko batezbestekoa</dt><dd><?= euroak($batez_besteko_unitatea) ?> (6 unitateak)</dd>
            </dl>
        </section>
    </div>
</main>
<footer><?= DENDA_IZENA ?> · <?= date('Y') ?></footer>
</body>
</html>
