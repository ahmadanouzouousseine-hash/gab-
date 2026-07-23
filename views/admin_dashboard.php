<?php
// views/admin_dashboard.php
session_start();
require_once '../config/db.php';

// Verrou d'administration strict
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php'); exit();
}

// Récupération des données condensée
$nbClients = $bdd->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'client'")->fetchColumn();
$soldeTotal = $bdd->query("SELECT SUM(solde) FROM comptes_bancaires")->fetchColumn();
$nbTransac = $bdd->query("SELECT COUNT(*) FROM transactions")->fetchColumn();

include '../inc/header.php';
?>

<div style="width: 100%; display: flex; justify-content: center; align-items: flex-start; padding: 40px 0; background-color: #F4F6F9; min-height: 85vh; box-sizing: border-box;">

    <div class="dashboard-container" style="width: 100%; max-width: 1200px; margin: 0 auto; padding: 30px; background: #FFFFFF; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); box-sizing: border-box; height: 700px;">
        
        <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 25px; border-bottom: 2px solid #0B2C5D; margin-bottom: 40px; gap: 25px;">
            <div style="display: flex; align-items: center; gap: 25px;">
                <img src="../yes.png" alt="Logo CNS" style="width: 90px; height: auto; display: block; object-fit: contain;">
                <div>
                    <h2 style="margin: 0; color: #0B2C5D; font-size: 24px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">Console Centralisée d'Administration GAB</h2>
                    <p style="margin: 6px 0 0 0; color: #666; font-size: 14px; font-weight: 500;">Surveillance des actifs financiers et gestion des accès sécurisés.</p>
                </div>
            </div>
            
            <div>
                <a href="deconnexion.php" style="display: inline-block; padding: 14px 28px; background: #0B2C5D; color: #FFFFFF !important; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 2px 5px rgba(11,44,93,0.15);">
                    RETOUR 
                </a>
            </div>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; margin-bottom: 45px;">
            <div style="text-align: center; padding: 35px 20px; border-top: 5px solid #0B2C5D; background: #FFF; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.04); border: 1px solid #EAEAEA;">
                <p style="margin:0; font-size: 13px; font-weight: bold; color: #777; text-transform: uppercase; letter-spacing: 0.5px;">Comptes Clients</p>
                <h1 style="margin: 15px 0 0 0; color: #0B2C5D; font-size: 48px; font-weight: bold; line-height: 1;"><?= intval($nbClients) ?></h1>
            </div>
            <div style="text-align: center; padding: 35px 20px; border-top: 5px solid #2E7D32; background: #FFF; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.04); border: 1px solid #EAEAEA;">
                <p style="margin:0; font-size: 13px; font-weight: bold; color: #777; text-transform: uppercase; letter-spacing: 0.5px;">Coffre Total</p>
                <h1 style="margin: 15px 0 0 0; color: #926E2C; font-size: 40px; font-weight: bold; line-height: 1;"><?= number_format($soldeTotal ?? 0, 0, ',', ' ') ?> <span style="font-size: 20px;">F</span></h1>
            </div>
            <div style="text-align: center; padding: 35px 20px; border-top: 5px solid #926E2C; background: #FFF; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.04); border: 1px solid #EAEAEA;">
                <p style="margin:0; font-size: 13px; font-weight: bold; color: #777; text-transform: uppercase; letter-spacing: 0.5px;">Transactions</p>
                <h1 style="margin: 15px 0 0 0; color: #444; font-size: 48px; font-weight: bold; line-height: 1;"><?= intval($nbTransac) ?></h1>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 30px; margin-bottom: 70px; padding-top: 70px;" >
            <a href="admin_users.php" style="padding: 22px 20px; background: #0B2C5D; color: #FFF !important; text-align: center; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 2px 5px rgba(11,44,93,0.15);">Gestion des Cartes Clients</a>
            <a href="admin_logs.php" style="padding: 22px 20px; background: #0B2C5D; color: #FFF !important; text-align: center; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 2px 5px rgba(11,44,93,0.15);">Traçabilité Logs & Sécurité</a>
            <a href="ajouter_utilisateur.php" style="padding: 22px 20px; background: #0B2C5D; color: #FFF !important; text-align: center; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 2px 5px rgba(146,110,44,0.15);">+ Ajouter un Client</a>
            <a href="admin_transactions.php" style="padding: 22px 20px; background: #0B2C5D; color: #FFF !important; text-align: center; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 2px 5px rgba(146,110,44,0.15);">Auditer les Transactions</a>
        </div>

    </div>
</div>

<?php include '../inc/footer.php'; ?>