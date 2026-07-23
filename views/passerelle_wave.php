<?php
// views/passerelle_wave.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once '../config/db.php';
require_once '../models/CompteBancaire.php';
require_once '../models/CompteWave.php';

if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }

// 1. Récupération du Titulaire
$stmt = $bdd->prepare("SELECT prenom, nom FROM utilisateurs WHERE id_user = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_info = $stmt->fetch();
$titulaire = ($user_info) ? strtoupper($user_info['prenom'] . ' ' . $user_info['nom']) : 'TITULAIRE';

// 2. Initialisation des managers
$compteManager = new CompteBancaire($bdd);
$waveManager = new CompteWave($bdd);

$monCompte = $compteManager->getCompteParUser($_SESSION['user_id']);
$monWave = $waveManager->getWaveParUser($_SESSION['user_id']);

$soldeBancaire = ($monCompte && isset($monCompte['solde'])) ? $monCompte['solde'] : 0;
$soldeWave = ($monWave && isset($monWave['solde_wave'])) ? $monWave['solde_wave'] : 0;

$statusMsg = "";
$isError = false;

// 3. Traitement du transfert
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['montant_transfert'])) {
    $montant = intval($_POST['montant_transfert']);
    if ($montant > 0 && isset($monCompte['id_compte'])) {
        $resultat = $waveManager->banqueVersWave($_SESSION['user_id'], $monCompte['id_compte'], $montant);
        if ($resultat === true) {
            $statusMsg = "TRANSFERT EFFECTUÉ AVEC SUCCÈS !";
            // Rechargement immédiat
            $monCompte = $compteManager->getCompteParUser($_SESSION['user_id']);
            $monWave = $waveManager->getWaveParUser($_SESSION['user_id']);
            $soldeBancaire = $monCompte['solde'];
            $soldeWave = $monWave['solde_wave'];
        } else {
            $statusMsg = "ERREUR : " . $resultat;
            $isError = true;
        }
    }
}

include '../inc/header.php';
?>

<div style="max-width: 950px; margin: 50px auto; padding: 25px; font-family: sans-serif;">
    
    <div style="background: #FFFFFF; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); border-left: 8px solid #0B2C5D; margin-bottom: 40px; display: flex; align-items: center; gap: 25px;">
        <div>
            <img src="../yes.png" alt="Logo CNS" style="width: 80px; height: auto; display: block;">
        </div>
        <div>
            <h1 style="color: #0B2C5D; margin: 0; font-size: 26px; text-transform: uppercase; letter-spacing: 1px;">CNS Mobile Money</h1>
            <p style="color: #888; font-size: 13px; margin: 8px 0 0; font-weight: bold;">TITULAIRE : <?= htmlspecialchars($titulaire) ?></p>
        </div>
    </div>

    <?php if ($statusMsg): ?>
        <div style="padding: 15px; margin-bottom: 30px; font-weight: bold; text-align: center; font-size: 16px; color: #333;">
            <?= $statusMsg ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
        <div style="background: #EAE6DF; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.06);">
            <h3 style="color: #0B2C5D; text-align: center; margin-top: 0; margin-bottom: 30px; border-bottom: 2px solid #D1CFC9; padding-bottom: 10px;">ÉCRAN D'INFORMATION</h3>
            
            <div style="background: #FFF; padding: 25px; border-radius: 8px; margin-bottom: 20px;">
                <span style="font-size: 11px; color: #666; font-weight: bold;">COMPTE BANCAIRE</span>
                <p style="font-size: 24px; color: #926E2C; font-weight: bold; margin: 5px 0 15px 0;"><?= number_format($soldeBancaire, 0, ',', ' ') ?> FCFA</p>
                <div style="font-size: 12px; color: #888;">Statut : <strong style="color: #2E7D32;">ACTIF</strong></div>
            </div>

            <div style="background: #FFF; padding: 25px; border-radius: 8px;">
                <span style="font-size: 11px; color: #666; font-weight: bold;">COMPTE CNS Mobile Money</span>
                <p style="font-size: 24px; color: #333; font-weight: bold; margin: 5px 0 15px 0;"><?= number_format($soldeWave, 0, ',', ' ') ?> F</p>
                <div style="font-size: 12px; color: #888;">Passerelle : <strong style="color: #0B2C5D;">EN LIGNE</strong></div>
            </div>
        </div>

        <div style="background: #FFF; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h3 style="color: #0B2C5D; text-align: center; margin-top: 0; margin-bottom: 30px; border-bottom: 2px solid #EEE; padding-bottom: 10px;">TRANSFERT</h3>
            <form method="POST">
                <label style="display: block; margin-bottom: 10px; font-weight: bold; color: #444;">Montant à transférer :</label>
                <input type="number" name="montant_transfert" placeholder="Entrez le montant (FCFA)" required style="width: 100%; padding: 20px; margin-bottom: 25px; border: 2px solid #DDD; border-radius: 8px; box-sizing: border-box; font-size: 18px; text-align: center;">
                
                <button type="submit" style="width: 100%; padding: 20px; background: #926E2C; color: #FFF; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 16px; text-transform: uppercase;">Valider l'opération</button>
                <a href="tableau_de_bord.php" style="display: block; margin-top: 25px; text-align: center; color: #0B2C5D; font-weight: bold; text-decoration: none; font-size: 14px;">ANNULER</a>
            </form>
        </div>
    </div>
</div>

<?php include '../inc/footer.php'; ?>