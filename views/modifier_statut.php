<?php
// views/modifier_statut.php
session_start();
require_once '../config/db.php';

// Verrou d'administration strict
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header('Location: login.php'); 
    exit(); 
}

$id_user = isset($_GET['id']) ? intval($_GET['id']) : 0;
$msg = "";
$isError = false;

// 1. Récupération des informations actuelles du client
$query = $bdd->prepare("SELECT * FROM utilisateurs WHERE id_user = ? AND role = 'client'");
$query->execute([$id_user]);
$u = $query->fetch();

if (!$u) {
    header('Location: admin_users.php');
    exit();
}

// 2. Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['statut'])) {
    $nouveauStatut = $_POST['statut'];
    
    if ($nouveauStatut === 'actif') {
        $update = $bdd->prepare("UPDATE utilisateurs SET statut = ?, tentatives = 0 WHERE id_user = ?");
    } else {
        $update = $bdd->prepare("UPDATE utilisateurs SET statut = ? WHERE id_user = ?");
    }
    
    if ($update->execute([$nouveauStatut, $id_user])) {
        $msg = "Le statut de l'utilisateur a été mis à jour avec succès !";
        $u['statut'] = $nouveauStatut;
    } else {
        $msg = "Une erreur est survenue lors de la modification.";
        $isError = true;
    }
}
include '../inc/header.php';
?>

<div class="login-page-wrapper" style="margin-top: 40px; margin-bottom: 40px;">
    <div class="gab-card-container" style="max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 30px; border-bottom: 2px solid #0B2C5D; padding-bottom: 20px;">
            <img src="../yes.png" alt="Logo CNS" style="width: 60px; height: auto;">
            <div>
                <h1 class="gab-main-title" style="margin: 0; font-size: 20px; color: #0B2C5D;">Gestion des Accès Carte</h1>
                <p class="gab-sub-title" style="margin: 0; font-size: 13px; color: #666;">Modifier les autorisations système du client #<?= intval($u['id_user']) ?></p>
            </div>
        </div>

        <?php if (!empty($msg)): ?>
            <div class="<?= $isError ? 'error-box' : 'success-box' ?>" style="margin-bottom: 20px; padding: 12px; border-radius: 6px; font-weight: bold; text-align: center; background: <?= $isError ? '#f8d7da' : '#d4edda' ?>; color: <?= $isError ? '#721c24' : '#155724' ?>;">
                <?= $msg ?>
            </div>
        <?php endif; ?>

        <div class="inner-form-box" style="text-align: left;">
            <form method="POST" action="">
                
                <div class="form-group-gab" style="margin-bottom: 20px;">
                    <label style="font-weight: bold; color: #666; font-size: 13px; text-transform: uppercase;">Titulaire de la carte</label>
                    <input type="text" class="gab-input" value="<?= htmlspecialchars(strtoupper(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? ''))) ?>" disabled style="width: 100%; padding: 12px; background: #F5F5F5; border: 1px solid #ddd; border-radius: 4px; font-weight: bold;">
                </div>

                <div class="form-group-gab" style="margin-bottom: 20px;">
                    <label style="font-weight: bold; color: #666; font-size: 13px; text-transform: uppercase;">Identifiant Numérique</label>
                    <input type="text" class="gab-input" value="<?= htmlspecialchars($u['identifiant'] ?? '') ?>" disabled style="width: 100%; padding: 12px; background: #F5F5F5; border: 1px solid #ddd; border-radius: 4px; font-family: monospace;">
                </div>

                <div class="form-group-gab" style="margin-bottom: 30px;">
                    <label for="statut" style="font-weight: bold; color: #333; font-size: 14px; display: block; margin-bottom: 10px;">
                        Statut d'activation de la carte GAB
                    </label>
                    <select name="statut" id="statut" class="gab-input" style="width: 100%; padding: 12px; border: 1px solid #D1CFC9; border-radius: 4px; font-weight: bold;">
                        <option value="actif" <?= strtolower($u['statut'] ?? '') !== 'bloqué' ? 'selected' : '' ?> style="color: #2E7D32;">COMPTE ACTIF / AUTORISÉ</option>
                        <option value="bloqué" <?= strtolower($u['statut'] ?? '') === 'bloqué' ? 'selected' : '' ?> style="color: #C62828;">COMPTE BLOQUÉ / INTERDIT</option>
                    </select>
                </div>

                <div style="display: flex; gap: 15px; justify-content: center;">
                    <a href="admin_users.php" style="padding: 14px 25px; font-size: 14px; text-transform: uppercase; color: #FFF !important; text-decoration: none; border-radius: 6px; font-weight: bold; background: #666;">
                        Retour
                    </a>
                    <button type="submit" style="background-color: #0B2C5D; font-size: 14px; color: white; border: none; padding: 14px 25px; border-radius: 6px; font-weight: bold; cursor: pointer; text-transform: uppercase;">
                        Enregistrer
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include '../inc/footer.php'; ?>