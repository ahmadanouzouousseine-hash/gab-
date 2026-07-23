<?php
// config/db.php
try {
    $bdd = new PDO('mysql:host=localhost;dbname=gab;charset=utf8', 'gab_user', 'passer123', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (Exception $e) {
    die('Erreur de connexion base de données : ' . $e->getMessage());
}
?>