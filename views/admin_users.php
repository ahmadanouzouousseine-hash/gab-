<?php
// views/admin_users.php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header('Location: login.php'); 
    exit(); 
}

$query = "SELECT * FROM utilisateurs WHERE role = 'client' ORDER BY id_user ASC";
$utilisateurs = $bdd->query($query)->fetchAll();

include '../inc/header.php';
?>

<div class="dashboard-container" style="max-width: 1200px; margin: 30px auto; padding: 20px; font-family: sans-serif;">
    
    <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #0B2C5D; padding-bottom: 20px;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <img src="../yes.png" alt="Logo CNS" style="width: 70px; height: auto;">
            <div>
                <h2 style="color: #0B2C5D; margin: 0; text-transform: uppercase; font-size: 24px; font-weight: bold;">Supervision des Utilisateurs</h2>
                <p style="color: #666; margin: 5px 0 0 0; font-size: 14px;">Gestion centralisée des identifiants d'accès et statuts de sécurité.</p>
            </div>
        </div>
        
        <a href="admin_dashboard.php" style="padding: 12px 20px; background: #0B2C5D; color: #FFFFFF !important; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 13px; text-transform: uppercase;">
            Retour Console
        </a>
    </div>

    <div style="background: #FFFFFF; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="background: #0B2C5D; color: #FFFFFF; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">
                    <th style="padding: 15px 20px;">Identifiant de Connexion</th>
                    <th style="padding: 15px 20px;">Nom Complet</th>
                    <th style="padding: 15px 20px; text-align: center;">Tentatives Erronées</th>
                    <th style="padding: 15px 20px; text-align: center;">Statut</th>
                    <th style="padding: 15px 20px; text-align: center;">Manipulation Système</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($utilisateurs)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #888; padding: 40px; font-weight: bold;">
                            Aucun client trouvé dans la base de données.
                        </td>
                    </tr>
                <?php else: foreach($utilisateurs as $u): ?>
                    <tr style="border-bottom: 1px solid #EAEAEA; background: #FFF;">
                        
                        <td style="padding: 15px 20px; font-family: monospace; font-weight: bold; color: #926E2C; font-size: 15px;">
                            <?= htmlspecialchars($u['identifiant'] ?? '') ?>
                        </td>
                        
                        <td style="padding: 15px 20px; font-weight: bold; color: #0B2C5D; text-transform: uppercase;">
                            <?= htmlspecialchars(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '')) ?>
                        </td>
                        
                        <td style="padding: 15px 20px; text-align: center; font-weight: bold; color: #C62828;">
                            <?= isset($u['tentatives']) ? intval($u['tentatives']) : '0' ?> / 3
                        </td>
                        
                        <td style="text-align: center; padding: 15px 20px;">
                            <?php if (isset($u['statut']) && strtolower($u['statut']) === 'bloqué'): ?>
                                <span style="display: inline-block; background: #FFEBEE; color: #C62828; padding: 5px 12px; border-radius: 4px; font-weight: bold; font-size: 12px;">BLOQUÉ</span>
                            <?php else: ?>
                                <span style="display: inline-block; background: #E8F5E9; color: #2E7D32; padding: 5px 12px; border-radius: 4px; font-weight: bold; font-size: 12px;">ACTIF</span>
                            <?php endif; ?>
                        </td>
                        
                        <td style="text-align: center; padding: 15px 20px;">
                            <a href="modifier_statut.php?id=<?= intval($u['id_user']) ?>" style="display: inline-block; background: #926E2C; color: #FFFFFF !important; font-size: 12px; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold; text-transform: uppercase;">
                                GERER / BLOQUER
                            </a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include '../inc/footer.php'; ?>