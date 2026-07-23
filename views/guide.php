<?php
// views/guide_utilisateur.php
include '../inc/header.php';
?>

<div style="max-width: 850px; margin: 40px auto; padding: 40px; font-family: sans-serif; background: #FFFFFF; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); line-height: 1.8; color: #333;">

    <div style="display: flex; align-items: center; gap: 20px; border-bottom: 2px solid #0B2C5D; margin-bottom: 40px; padding-bottom: 20px;">
        <img src="../yes.png" alt="Logo CNS" style="width: 80px; height: auto;">
        <h1 style="color: #0B2C5D; text-transform: uppercase; margin: 0; font-size: 26px;">Guide Utilisateur : Système GAB</h1>
    </div>

    <div style="margin-bottom: 40px;">
        <h3 style="color: #926E2C; margin-bottom: 15px;">1. Présentation du Système</h3>
        <p style="margin: 0;">La plateforme <strong>CNS GAB</strong> est un simulateur numérique conçu pour effectuer vos opérations bancaires courantes et gérer vos transferts de fonds, avec une attention particulière portée à la sécurité.</p>
    </div>

    <div style="margin-bottom: 40px;">
        <h3 style="color: #926E2C; margin-bottom: 15px;">2. Accès au Système</h3>
        <p style="margin: 0 0 10px 0;">L'accès à la plateforme se fait via votre identifiant et votre code PIN personnel.</p>
        <ul style="margin: 0; padding-left: 20px;">
            <li style="margin-bottom: 8px;"><strong>Sécurité :</strong> Vous disposez de 3 tentatives de connexion.</li>
            <li style="margin-bottom: 8px;"><strong>Blocage :</strong> Le compte est automatiquement bloqué après 3 échecs pour protéger vos données.</li>
            <li style="margin-bottom: 8px;"><strong>Déconnexion :</strong> Le système vous déconnecte automatiquement après une période d'inactivité.</li>
        </ul>
    </div>

    <div style="margin-bottom: 40px;">
        <h3 style="color: #926E2C; margin-bottom: 15px;">3. Fonctionnalités Bancaires</h3>
        <p style="margin: 0 0 10px 0;">Le système vous permet de réaliser les opérations suivantes :</p>
        <ul style="margin: 0; padding-left: 20px;">
            <li style="margin-bottom: 8px;"><strong>Consultation :</strong> Affichage de votre solde en temps réel.</li>
            <li style="margin-bottom: 8px;"><strong>Retrait :</strong> Choix du montant et mise à jour immédiate du solde.</li>
            <li style="margin-bottom: 8px;"><strong>Dépôt :</strong> Saisie du montant pour augmenter votre capital.</li>
            <li style="margin-bottom: 8px;"><strong>Transfert Wave :</strong> Envoi de fonds sécurisé vers un compte mobile.</li>
        </ul>
    </div>

    <div style="margin-bottom: 40px;">
        <h3 style="color: #926E2C; margin-bottom: 15px;">4. Historique et Assistance</h3>
        <p style="margin: 0 0 10px 0;">Chaque utilisateur dispose d'un accès à son propre historique d'opérations.</p>
        <p style="margin: 0;">Un module "Guide/Aide" est intégré pour faciliter la prise en main de l'interface.</p>
    </div>

    <div style="text-align: center; margin-top: 50px;">
        <a href="/cns_gab/accueil.php" style="padding: 15px 30px; background: #0B2C5D; color: #FFFFFF; text-decoration: none; border-radius: 8px; font-weight: bold; text-transform: uppercase;">Retour à l'accueil</a>
    </div>

</div>

<?php include '../inc/footer.php'; ?>