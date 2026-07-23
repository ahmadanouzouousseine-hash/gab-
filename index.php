<?php
session_start();

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: views/admin_dashboard.php');
    } else {
        header('Location: views/tableau_de_bord.php');
    }
    exit();
}

header('Location: accueil.php');
exit();
?>