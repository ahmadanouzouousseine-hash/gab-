<?php
// views/tableau_de_bord.php
session_start();
require_once '../config/db.php';
require_once '../models/CompteBancaire.php';
require_once '../models/CompteWave.php';

// Sécurité : Vérification d'accès
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { header('Location: admin_dashboard.php'); exit(); }

$compteManager = new CompteBancaire($bdd);
$waveManager = new CompteWave($bdd);

$monCompte = $compteManager->getCompteParUser($_SESSION['user_id']);
$monWave = $waveManager->getWaveParUser($_SESSION['user_id']);

$msg = "";
$isError = false;

// Traitement des opérations
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_variable'])) {
    $action = $_POST['action_variable'];
    $montant = intval($_POST['montant_saisi']);

    if ($montant <= 0) {
        $msg = "Erreur : Veuillez saisir un montant valide.";
        $isError = true;
    } else {
        if ($action === 'depot') {
            if ($compteManager->executerDepot($monCompte['id_compte'], $montant)) {
                $msg = "Dépôt de " . number_format($montant, 0, ',', ' ') . " F effectué avec succès !";
            } else {
                $msg = "Erreur technique lors du dépôt.";
                $isError = true;
            }
        } elseif ($action === 'retrait') {
            if ($compteManager->executerRetrait($monCompte['id_compte'], $montant)) {
                $msg = "Retrait de " . number_format($montant, 0, ',', ' ') . " F délivré par le casier !";
            } else {
                $msg = "Erreur : Solde bancaire insuffisant pour ce retrait.";
                $isError = true;
            }
        }
    }
    // Rechargement des données fraîches
    $monCompte = $compteManager->getCompteParUser($_SESSION['user_id']);
    $monWave = $waveManager->getWaveParUser($_SESSION['user_id']);
}

include '../inc/header.php';
?>

<div class="dashboard-container">

    <div class="dashboard-header" style="display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <img src="../yes.png" alt="Logo CNS" style="width: 70px; height: auto;">
            <div>
                <h2>CNS GAB - DISTRIBUTEUR AUTOMATIQUE</h2>
                <p style="color: #666; margin-top: 5px; font-size: 14px; font-weight: bold; text-transform: uppercase;">
                    TITULAIRE DE LA CARTE : <?= htmlspecialchars($_SESSION['username']) ?>
                </p>
            </div>
        </div>
        <span class="badge badge-success" style="padding: 10px 15px;">Système : En Ligne</span>
    </div>

    <?php if(!empty($msg)): ?>
        <div class="<?= $isError ? 'error-box' : 'success-box' ?>" style="margin-bottom: 25px; text-transform: uppercase; text-align: center; font-weight: bold; padding: 15px; border-radius: 8px;">
            <?= $msg ?>
        </div>
    <?php endif; ?>

    <div class="gab-grid-actions" style="grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); align-items: start;">
        
        <div class="gab-card-container" style="background: #E5E2DC; padding: 30px;">
            <h3 style="color: #0B2C5D; font-size: 18px; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 0.5px;">Écran d'Information</h3>
            
            <div class="inner-form-box" style="text-align: left; padding: 25px;">
                <p style="font-size: 13px; font-weight: bold; color: #666; margin: 0; text-transform: uppercase;">Solde Compte Bancaire</p>
                <h1 style="color: #926E2C; font-size: 42px; font-weight: bold; margin: 5px 0 25px 0; border-bottom: 2px dashed #E5E2DC; padding-bottom: 15px;">
                    <?= number_format($monCompte['solde'] ?? 0, 0, ',', ' ') ?> <span style="font-size: 24px;">FCFA</span>
                </h1>

                <p style="font-size: 13px; font-weight: bold; color: #666; margin: 0; text-transform: uppercase;">Solde Mobile Money</p>
                <h2 style="color: #444; font-size: 28px; font-weight: bold; margin: 5px 0 25px 0;">
                    <?= number_format($monWave['solde_wave'] ?? 0, 0, ',', ' ') ?> <span style="font-size: 18px; color: #888;">F</span>
                </h2>

                <div style="display: flex; gap: 15px; margin-top: 10px;">
                    <a href="passerelle_wave.php" class="btn-secondary" style="flex: 1; text-align: center; padding: 12px; background: #0B2C5D;">Transfert vers CNS Mobile Money</a>
                    <a href="historique.php" class="btn-secondary" style="flex: 1; text-align: center; padding: 12px; background: #0B2C5D;"> Historique</a>
                </div>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 25px;">
            
            <div class="inner-form-box" style="border-top: 4px solid #D32F2F;">
                <form method="POST">
                    <div class="form-group-gab" style="margin-bottom: 15px;">
                        <label for="retrait_id" style="font-size: 18px; color: #D32F2F;">Retirer un montant du compte</label>
                        <input type="number" name="montant_saisi" id="retrait_id" class="gab-input" required placeholder="Montant en FCFA" min="100" step="100">
                    </div>
                    <button type="submit" name="action_variable" value="retrait" class="gab-btn-submit" style="background-color: #D32F2F;">
                        Valider le retrait
                    </button>
                </form>
            </div>

            <div class="inner-form-box" style="border-top: 4px solid #2E7D32;">
                <form method="POST">
                    <div class="form-group-gab" style="margin-bottom: 15px;">
                        <label for="depot_id" style="font-size: 18px; color: #2E7D32;">Deposer un montant au compte</label>
                        <input type="number" name="montant_saisi" id="depot_id" class="gab-input" required placeholder="Montant en FCFA" min="100" step="100">
                    </div>
                    <button type="submit" name="action_variable" value="depot" class="gab-btn-submit" style="background-color: #2E7D32;">
                        Valider le dépôt
                    </button>
                </form>
            </div>

        </div>
    </div>

    <div style="text-align: center; margin-top: 40px; border-top: 1px solid #D1CFC9; padding-top: 30px;">
        <a href="deconnexion.php" class="btn" style="background: #0B2C5D; color: #FFFFFF !important; padding: 15px 40px; font-size: 16px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; text-decoration: none; border-radius: 15px;">
            Annuler / Retirer la carte
        </a>
    </div>

</div>

<?php include '../inc/footer.php'; ?>