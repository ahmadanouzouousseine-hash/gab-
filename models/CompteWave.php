<?php
// models/CompteWave.php
class CompteWave {
    private $bdd;

    public function __construct($db) {
        $this->bdd = $db;
    }

    public function getWaveParUser($id_user) {
        $stmt = $this->bdd->prepare("SELECT * FROM comptes_wave WHERE id_user = :id");
        $stmt->execute(['id' => $id_user]);
        $compteWave = $stmt->fetch();

        // Sécurité anti-bug : si la ligne n'existe pas en BDD, on la crée automatiquement
        if (!$compteWave) {
            $insert = $this->bdd->prepare("INSERT INTO comptes_wave (id_user, solde_wave) VALUES (:id, 0)");
            $insert->execute(['id' => $id_user]);
            
            // Re-lecture après insertion
            $stmt->execute(['id' => $id_user]);
            $compteWave = $stmt->fetch();
        }

        return $compteWave;
    }

    public function banqueVersWave($id_user, $id_compte_banque, $montant) {
        if ($montant <= 0) return "Le montant doit être supérieur à 0.";

        // 1. Contrôle du solde de la banque
        $stmt = $this->bdd->prepare("SELECT solde FROM comptes_bancaires WHERE id_compte = :id");
        $stmt->execute(['id' => $id_compte_banque]);
        $soldeBanque = $stmt->fetchColumn();

        if ($soldeBanque < $montant) {
            return "Solde bancaire insuffisant.";
        }

        $this->bdd->beginTransaction();
        try {
            // Débiter la banque
            $sub = $this->bdd->prepare("UPDATE comptes_bancaires SET solde = solde - :m WHERE id_compte = :id");
            $sub->execute(['m' => $montant, 'id' => $id_compte_banque]);

            // Créditer Wave (L'existence de la ligne est désormais garantie à 100%)
            $add = $this->bdd->prepare("UPDATE comptes_wave SET solde_wave = solde_wave + :m WHERE id_user = :id_user");
            $add->execute(['m' => $montant, 'id_user' => $id_user]);

            // Logger l'historique dans les transactions
            $log = $this->bdd->prepare("INSERT INTO transactions (id_compte_source, id_compte_destination, type_transaction, montant, statut) VALUES (:id_src, NULL, 'banque_vers_wave', :m, 'succès')");
            $log->execute(['id_src' => $id_compte_banque, 'm' => $montant]);

            $this->bdd->commit();
            return true;
        } catch (Exception $e) {
            $this->bdd->rollBack();
            return "Erreur lors du traitement système : " . $e->getMessage();
        }
    }
}
?>