<?php
// views/admin_transactions.php
session_start();
require_once '../config/db.php';

// Configuration erreurs & Sécurité
ini_set('display_errors', 1); error_reporting(E_ALL);
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: login.php'); exit(); }

try {
    $query = "SELECT t.*, c.numero_compte, u.prenom, u.nom, u.identifiant 
              FROM transactions t
              LEFT JOIN comptes_bancaires c ON t.id_compte_source = c.id_compte
              LEFT JOIN utilisateurs u ON c.id_user = u.id_user
              ORDER BY t.id_transaction DESC";
    $all_transactions = $bdd->query($query)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { $error_msg = $e->getMessage(); }

include '../inc/header.php';
?>

<div class="dashboard-wrapper" style="max-width: 1200px; margin: 30px auto; padding: 0 20px; font-family: sans-serif;">
    
    <div style="background: #FFF; padding: 20px 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; border-left: 5px solid #926E2C; margin-bottom: 25px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <img src="../yes.png" alt="Logo CNS" style="width: 70px; height: auto;">
                <h1 style="color: #0B2C5D; margin: 0; font-size: 22px; font-weight: bold; text-transform: uppercase;">Console d'Audit</h1>
            </div>
            <p style="color: #666; margin: 5px 0 0 0; font-size: 13px;">Supervision en temps réel de l'intégralité des flux et transactions.</p>
        </div>
        <a href="admin_dashboard.php" style="padding: 10px 18px; background: #0B2C5D; color: #FFF !important; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 13px; text-transform: uppercase; box-shadow: 0 2px 4px rgba(11,44,93,0.2);">Retour</a>
    </div>

    <?php if (isset($error_msg)): ?>
        <div style="background: #FFEBEE; color: #C62828; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: bold;">Erreur système : <?= htmlspecialchars($error_msg) ?></div>
    <?php else: ?>
        <div style="background: #FFF; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.06); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="background: #0B2C5D; color: #FFF; text-transform: uppercase; font-size: 11px; letter-spacing: 0.8px;">
                        <th style="padding: 18px 20px; width: 80px;">Réf</th>
                        <th style="padding: 18px 20px;">Client</th>
                        <th style="padding: 18px 20px;">N° Compte Source</th>
                        <th style="padding: 18px 20px;">Type d'Opération</th>
                        <th style="padding: 18px 20px; text-align: right;">Montant</th>
                        <th style="padding: 18px 20px; text-align: center;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($all_transactions)): ?>
                        <tr><td colspan="6" style="text-align: center; padding: 50px; color: #888; background: #FAF9F6;">Aucun mouvement de fonds n'a été enregistré pour le moment.</td></tr>
                    <?php else: foreach($all_transactions as $t): 
                        $isWave = $t['type_transaction'] === 'banque_vers_wave';
                        $isRetrait = $t['type_transaction'] === 'retrait';
                        $isDepot = $t['type_transaction'] === 'depot';
                    ?>
                        <tr style="border-bottom: 1px solid #EAEAEA;" onmouseover="this.style.background='#F9FBFD'" onmouseout="this.style.background='#FFF'">
                            <td style="padding: 15px 20px; font-family: monospace; color: #888;">#<?= $t['id_transaction'] ?></td>
                            <td style="padding: 15px 20px; font-weight: bold; color: #0B2C5D;">
                                <?php if (!empty($t['nom'])): ?>
                                    <?= htmlspecialchars(strtoupper($t['nom']) . ' ' . $t['prenom']) ?>
                                    <span style="display: block; font-size: 11px; color: #926E2C; font-weight: normal; font-family: monospace;">(@<?= htmlspecialchars($t['identifiant']) ?>)</span>
                                <?php else: ?><span style="color: #888; font-weight: normal; font-style: italic;">Système / Guichet</span><?php endif; ?>
                            </td>
                            <td style="padding: 15px 20px; font-family: monospace; color: #555;"><?= !empty($t['numero_compte']) ? htmlspecialchars($t['numero_compte']) : '---' ?></td>
                            <td style="padding: 15px 20px; font-weight: bold; font-size: 12px; color: #333;">
                                <?= $isWave ? 'TRANSFERT' : ($isRetrait ? 'RETRAIT' : 'DÉPÔT') ?>
                            </td>
                            <td style="padding: 15px 20px; text-align: right; font-weight: bold; font-size: 15px; color: <?= $isDepot ? '#2E7D32' : '#C62828' ?>;">
                                <?= $isDepot ? '+' : '-' ?> <?= number_format($t['montant'], 0, ',', ' ') ?> FCFA
                            </td>
                            <td style="text-align: center; padding: 15px 20px; font-weight: bold; color: #333; font-size: 12px;">[ <?= htmlspecialchars(strtoupper($t['statut'])) ?> ]</td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include '../inc/footer.php'; ?>