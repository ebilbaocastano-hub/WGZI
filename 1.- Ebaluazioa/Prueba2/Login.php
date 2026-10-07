<?php
session_start();

$mezua = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erabiltzaileZuzena = 'Aratz';
    $pasahitzaZuzena = '123';
    $erabiltzailea = $_POST['erabiltzailea'] ?? '';
    $pasahitza = $_POST['pasahitza'] ?? '';

    if ($erabiltzaileZuzena === $erabiltzailea && $pasahitzaZuzena === $pasahitza) {
        $_SESSION['erabiltzailea'] = $erabiltzailea;
        header('Location: Hasiera.php');
        exit;
    }

    $mezua = 'Erabiltzailea edo pasahitza ez da zuzena';
}
?>
<!DOCTYPE html>
<html lang="eu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tx_Series</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <?php include 'edukiera/header.php'; ?>

    <main>

        <h1>Login</h1>
         <section class="serieak">
    <form action="Login.php" method="post">

        <label for="erabiltzailea">Erabiltzailea:</label>
        <br>
        <input type="text" name="erabiltzailea" id="erabiltzailea">
        <br>
        <br>

        <label for="pasahitza">Pasahitza:</label>
        <br>
        <input type="password" name="pasahitza" id="pasahitza">
        <br>
        <br>

        <input type="submit" value="Login">
        </form>
        <?php if ($mezua !== '') { ?>
            <p><?php echo htmlspecialchars($mezua, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php } ?>

        </section>
    </main>

    <?php include 'edukiera/footer.html'; ?>

</body>
</html>