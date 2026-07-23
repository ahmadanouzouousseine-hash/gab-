<?php
// views/admin_logs.php
session_start();
require_once '../config/db.php';

// Verrou d'administration strict
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header('Location: login.php'); 
    exit(); 
}

$query = "SELECT l.*, u.prenom, u.nom FROM logs_systeme l 
          LEFT JOIN utilisateurs u ON l.id_user = u.id_user 
          ORDER BY l.date_action DESC LIMIT 15";
$logs = $bdd->query($query)->fetchAll();

include '../inc/header.php';
?>

<div class="dashboard-container" style="max-width: 1200px; margin: 30px auto; padding: 20px;">
    
    <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #0B2C5D; padding-bottom: 20px;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <img src="../yes.png" alt="Logo CNS" style="width: 70px; height: auto;">
            <div>
                <h2 style="color: #0B2C5D; margin: 0; font-size: 24px; font-weight: bold;">Audit et Traçabilité des Logs Sécurité</h2>
                <p style="color: #666; margin: 5px 0 0 0; font-size: 14px;">Historique en temps réel des accès au serveur et requêtes de connexion réseau du GAB.</p>
            </div>
        </div>
        <a href="admin_dashboard.php" style="padding: 12px 20px; background: #0B2C5D; color: #FFFFFF !important; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 13px; text-transform: uppercase;">
            Retour Console
        </a>
    </div>

    <div class="admin-table-wrapper" style="background: #FFFFFF; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead style="background: #0B2C5D; color: #FFFFFF; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">
                <tr>
                    <th style="padding: 15px 20px;">Date / Heure</th>
                    <th style="padding: 15px 20px;">Opérateur</th>
                    <th style="padding: 15px 20px;">Événement Interne Sécurisé</th>
                    <th style="padding: 15px 20px;">Adresse IP</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #888; padding: 30px; font-weight: bold;">
                            Aucun log de sécurité enregistré dans le système.
                        </td>
                    </tr>
                <?php else: foreach($logs as $l): ?>
                    <tr style="border-bottom: 1px solid #EAEAEA;">
                        <td style="padding: 15px 20px;"><code><?= htmlspecialchars($l['date_action'] ?? '') ?></code></td>
                        
                        <td style="padding: 15px 20px; font-weight: bold; color: #0B2C5D;">
                            <?php if (!empty($l['id_user'])): ?>
                                <?= htmlspecialchars(strtoupper(($l['prenom'] ?? '') . ' ' . ($l['nom'] ?? ''))) ?>
                            <?php else: ?>
                                <span style="color: #926E2C; font-style: italic;">AUTOMATE CENTRAL</span>
                            <?php endif; ?>
                        </td>
                        
                        <td style="padding: 15px 20px;"><?= htmlspecialchars($l['action'] ?? '') ?></td>
                        
                        <td style="padding: 15px 20px;">
                            <code style="background: #F5F5F5; padding: 4px 8px; border-radius: 4px; color: #555; font-size: 12px;">
                                <?= htmlspecialchars($l['adresse_ip'] ?? '') ?>
                            </code>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include '../inc/footer.php'; ?>