<?php 
session_start();

if (!isset($_SESSION['erabiltzailea'])) {
    header('Location: hasiera.php');
}

include 'edukiera/header.php'; ?>

<?php include 'edukiera/footer.php';?>