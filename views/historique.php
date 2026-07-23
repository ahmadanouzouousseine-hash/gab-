<?php
// views/historique.php
session_start();
require_once '../config/db.php';
require_once '../models/CompteBancaire.php';

if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }

$compteManager = new CompteBancaire($bdd);
$monCompte = $compteManager->getCompteParUser($_SESSION['user_id']);
$listeTransactions = $compteManager->getHistorique($monCompte['id_compte']);

include '../inc/header.php';
?>

<div class="dashboard-container">
    
    <div class="dashboard-header" style="display: flex; align-items: center; justify-content: space-between; gap: 20px;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <img src="../yes.png" alt="Logo CNS" style="width: 70px; height: auto;">
            <div>
                <h2>Historique de vos comptes</h2>
                <p style="color: #666; margin-top: 5px; font-size: 14px;">Consultez l'ensemble des flux et opérations enregistrés sur votre carte.</p>
            </div>
        </div>
        <a href="tableau_de_bord.php" class="btn-secondary" style="padding: 12px 25px; background: #0B2C5D; color: #FFFFFF !important; text-decoration: none; border-radius: 6px;">
            Retour au GAB
        </a>
    </div>

    <div class="admin-table-wrapper">
        <table class="cns-table">
            <thead>
                <tr>
                    <th>Date / Heure</th>
                    <th>Nature Opération</th>
                    <th style="text-align: right;">Montant</th>
                    <th style="text-align: center;">Statut Règlement</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($listeTransactions)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #888; padding: 40px; font-weight: bold;">
                            Aucun flux enregistré sur cette carte.
                        </td>
                    </tr>
                <?php else: foreach ($listeTransactions as $t): ?>
                    <?php 
                        $dateOp = $t['date_operation'] ?? $t['date_heure'] ?? 'Date inconnue';
                        $typeTx = $t['type_transaction'] ?? $t['nature'] ?? 'Opération';
                        $montant = $t['montant'] ?? 0;
                        $statut = $t['statut'] ?? $t['statut_reglement'] ?? 'SUCCES';
                    ?>
                    <tr>
                        <td><code><?= htmlspecialchars($dateOp) ?></code></td>
                        <td style="font-weight: bold; color: #0B2C5D;">
                            <?= htmlspecialchars(strtoupper(str_replace('_', ' ', $typeTx))) ?>
                        </td>
                        <td style="text-align: right; font-weight: bold; color: <?= (strtolower($typeTx) === 'depot') ? '#2E7D32' : '#D32F2F' ?>;">
                            <?= (strtolower($typeTx) === 'depot' ? '+' : '-') ?> <?= number_format($montant, 0, ',', ' ') ?> F
                        </td>
                        <td style="text-align: center;">
                            <?php if (strpos(strtolower($statut), 'succ') !== false): ?>
                                <span class="badge badge-success">SUCCÈS</span>
                            <?php else: ?>
                                <span class="badge badge-danger"><?= htmlspecialchars(strtoupper($statut)) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include '../inc/footer.php'; ?>