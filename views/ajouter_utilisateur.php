<?php
// views/ajouter_utilisateur.php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: login.php'); exit(); }
require_once '../config/db.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom_client'] ?? '');
    $nom = trim($_POST['nom_client'] ?? '');
    $pin = trim($_POST['pin_client'] ?? '');
    $telephone = trim($_POST['telephone_client'] ?? '');

    if ($prenom !== '' && $nom !== '' && $pin !== '' && $telephone !== '') {
        $identifiant = strtolower($prenom);
        try {
            $bdd->beginTransaction();

            // 1. Insertion utilisateur
            $bdd->prepare("INSERT INTO utilisateurs (prenom, nom, identifiant, code_pin, role, statut, tentatives) VALUES (?, ?, ?, ?, 'client', 'actif', 0)")
                ->execute([$prenom, $nom, $identifiant, $pin]);
            
            $id_user = $bdd->lastInsertId();

            // 2. Création compte bancaire
            $numero_compte = rand(10000000, 99999999);
            $bdd->prepare("INSERT INTO comptes_bancaires (id_user, numero_compte, solde) VALUES (?, ?, 0)")
                ->execute([$id_user, $numero_compte]);

            // 3. Création compte Wave
            $bdd->prepare("INSERT INTO comptes_wave (id_user, solde_wave, telephone) VALUES (?, 0, ?)")
                ->execute([$id_user, $telephone]);

            $bdd->commit();

            $msg = "COMPTE CRÉÉ AVEC SUCCÈS";
            $prenom = $nom = $telephone = "";
        } catch (PDOException $e) {
            $bdd->rollBack();
            $msg = ($e->getCode() == 23000) ? "L'identifiant ou le téléphone existe déjà." : "ERREUR SQL : " . htmlspecialchars($e->getMessage());
        }
    } else {
        $msg = "Tous les champs sont obligatoires.";
    }
}

include '../inc/header.php'; 
?>

<div class="login-page-wrapper" style="margin: 40px 0;">
    <div class="gab-card-container" style="max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        
        <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px; border-bottom: 2px solid #0B2C5D; padding-bottom: 20px;">
            <img src="../yes.png" alt="Logo CNS" style="width: 70px; height: auto;">
            <div>
                <h1 style="margin: 0; color: #926E2C; font-size: 22px; font-weight: bold; text-transform: uppercase;">Enregistrer un Client</h1>
                <p style="margin: 5px 0 0 0; color: #0B2C5D; font-weight: bold; font-size: 13px; text-transform: uppercase;">Espace d'inscription CNS BANK</p>
            </div>
        </div>

        <?php if(!empty($msg)): ?>
            <div style="margin-bottom: 25px; text-align: center; font-weight: bold; font-size: 15px; color: #333;">
                <?= $msg ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="ajouter_utilisateur.php" autocomplete="off">
            <div style="display: flex; gap: 20px; margin-bottom: 25px;">
                <div style="flex: 1;">
                    <label style="display: block; font-weight: bold; color: #0B2C5D; text-transform: uppercase; margin-bottom: 10px; font-size: 14px;">Prénom</label>
                    <input type="text" name="prenom_client" required value="<?= htmlspecialchars($prenom ?? '') ?>" style="width: 100%; height: 50px; text-align: center; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;">
                </div>
                <div style="flex: 1;">
                    <label style="display: block; font-weight: bold; color: #0B2C5D; text-transform: uppercase; margin-bottom: 10px; font-size: 14px;">Nom</label>
                    <input type="text" name="nom_client" required value="<?= htmlspecialchars($nom ?? '') ?>" style="width: 100%; height: 50px; text-align: center; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;">
                </div>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: bold; color: #0B2C5D; text-transform: uppercase; margin-bottom: 10px; font-size: 14px;">Numéro de Téléphone</label>
                <input type="text" name="telephone_client" required value="<?= htmlspecialchars($telephone ?? '') ?>" style="width: 100%; height: 50px; text-align: center; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;">
            </div>

            <div style="margin-bottom: 35px;">
                <label style="display: block; font-weight: bold; color: #0B2C5D; text-transform: uppercase; margin-bottom: 10px; font-size: 14px;">Code PIN (4 chiffres)</label>
                <input type="password" name="pin_client" required maxlength="4" style="width: 100%; height: 50px; text-align: center; border: 1px solid #ccc; border-radius: 6px; font-size: 22px; letter-spacing: 8px;">
            </div>

            <div style="display: flex; gap: 20px; justify-content: center;">
                <a href="admin_dashboard.php" style="width: 45%; padding: 15px; background: #666; color: #fff; text-align: center; text-decoration: none; border-radius: 6px; font-weight: bold; text-transform: uppercase; font-size: 14px;">Annuler</a>
                <button type="submit" style="width: 45%; padding: 15px; background: #926E2C; color: #fff; font-weight: bold; border-radius: 6px; text-transform: uppercase; font-size: 14px; border: none; cursor: pointer;">Créer le compte</button>
            </div>
        </form>
    </div>
</div>

<?php include '../inc/footer.php'; ?>