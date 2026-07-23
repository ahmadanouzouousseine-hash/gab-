<?php
// views/login.php
session_start();
require_once '../config/db.php';

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant']);
    $code_pin = trim($_POST['code_pin']);

    if (!empty($identifiant) && !empty($code_pin)) {
        $stmt = $bdd->prepare("SELECT * FROM utilisateurs WHERE identifiant = :id");
        $stmt->execute(['id' => $identifiant]);
        $user = $stmt->fetch();

        if ($user) {
            if ($user['statut'] === 'bloqué' || $user['tentatives'] >= 3) {
                $erreur = "CARTE BLOQUÉE : Contactez l'administrateur.";
            } else {
                if ($code_pin === $user['code_pin']) {
                    $reset = $bdd->prepare("UPDATE utilisateurs SET tentatives = 0 WHERE id_user = :id");
                    $reset->execute(['id' => $user['id_user']]);

                    $_SESSION['user_id'] = $user['id_user'];
                    $_SESSION['username'] = $user['prenom'] . ' ' . $user['nom'];
                    $_SESSION['role'] = $user['role'];

                    $log = $bdd->prepare("INSERT INTO logs_systeme (id_user, action) VALUES (:id, 'Connexion réussie')");
                    $log->execute(['id' => $user['id_user']]);

                    header('Location: ' . ($user['role'] === 'admin' ? 'admin_dashboard.php' : 'tableau_de_bord.php'));
                    exit();
                } else {
                    $nouvelles_tentatives = $user['tentatives'] + 1;
                    $lock = $bdd->prepare("UPDATE utilisateurs SET tentatives = :t " . ($nouvelles_tentatives >= 3 ? ", statut = 'bloqué'" : "") . " WHERE id_user = :id");
                    $lock->execute(['t' => $nouvelles_tentatives, 'id' => $user['id_user']]);
                    $erreur = "CODE PIN ERRONÉ. Tentatives restantes : " . (3 - $nouvelles_tentatives);
                }
            }
        } else { $erreur = "Identifiant introuvable."; }
    } else { $erreur = "Veuillez remplir tous les champs."; }
}
include '../inc/header.php';
?>

<div style="max-width: 750px; height:800px;margin: 40px auto 50px; padding: 50px; background: #fff; border-radius: 10px; border: 2px solid #C9A24A; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
    
    <div style="text-align: center; border-bottom: 2px solid #0B2C5D; padding-bottom: 25px; margin-bottom: 40px;">
        <img src="../yes.png" alt="Logo" style="width: 100px; height: auto; margin-bottom: 15px;">
        <h2 style="margin: 0; color: #0B2C5D; font-size: 24px; font-weight: bold;">INTERFACE D'ACCÈS AU GAB</h2>
        <p style="margin: 6px 0 0 0; color: #666; font-size: 14px;">REMPLISSEZ VOTRE IDENTIFIANT ET CODE PIN</p>
    </div>

    <?php if(!empty($erreur)): ?><div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 25px; text-align: center; font-weight: bold; border: 1px solid #f5c6cb;"><?= $erreur ?></div><?php endif; ?>

    <form method="POST" action="login.php">
        <label style="display:block; margin-bottom: 10px; color: #0B2C5D; font-weight:bold;">IDENTIFIANT CARTE</label>
        <input type="text" name="identifiant" style="width: 100%; padding: 20px; margin-bottom: 25px; border: 2px solid #0B2C5D; border-radius: 5px; font-size: 18px; box-sizing: border-box;" required>

        <label style="display:block; margin-bottom: 10px; color: #0B2C5D; font-weight:bold;">CODE CONFIDENTIEL PIN</label>
        <input type="password" name="code_pin" style="width: 100%; padding: 20px; margin-bottom: 25px; border: 2px solid #0B2C5D; border-radius: 5px; font-size: 18px; box-sizing: border-box;" required>

        <button type="submit" style="width: 100%; padding: 20px; background: #0B2C5D; color: white; margin-top: 40px; border: none; font-size: 20px; border-radius: 20px; font-weight: bold; cursor: pointer; text-transform: uppercase; margin-bottom: 15px;">CONNEXION</button>
        
        <a href="../accueil.php" style="display: block; text-align: center; padding: 16px; background: #0B2C5D; color: #FFFFFF !important; text-decoration: none; border-radius: 20px; font-weight: bold; font-size: 15px; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 40px; box-shadow: 0 2px 5px rgba(11,44,93,0.15);">
            RETOUR À L'ACCUEIL
        </a>
    </form>
</div>

<?php include '../inc/footer.php'; ?>