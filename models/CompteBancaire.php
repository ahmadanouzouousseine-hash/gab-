<?php
// models/CompteBancaire.php
class CompteBancaire {
    private $bdd;

    public function __construct($db) {
        $this->bdd = $db;
    }

    public function getCompteParUser($id_user) {
        $stmt = $this->bdd->prepare("SELECT * FROM comptes_bancaires WHERE id_user = :id");
        $stmt->execute(['id' => $id_user]);
        return $stmt->fetch();
    }

    public function getHistorique($id_compte) {
        // Paramètres nommés distincts pour éviter l'erreur SQLSTATE
        $stmt = $this->bdd->prepare("SELECT * FROM transactions WHERE id_compte_source = :id_src OR id_compte_destination = :id_dest ORDER BY date_operation DESC");
        $stmt->execute([
            'id_src'  => $id_compte,
            'id_dest' => $id_compte
        ]);
        return $stmt->fetchAll();
    }

    public function executerDepot($id_compte, $montant) {
        if ($montant <= 0) return false;
        $this->bdd->beginTransaction();
        try {
            $stmt = $this->bdd->prepare("UPDATE comptes_bancaires SET solde = solde + :m WHERE id_compte = :id");
            $stmt->execute(['m' => $montant, 'id' => $id_compte]);

            $log = $this->bdd->prepare("INSERT INTO transactions (id_compte_source, id_compte_destination, type_transaction, montant, statut) VALUES (NULL, :id, 'depot', :m, 'succès')");
            $log->execute(['id' => $id_compte, 'm' => $montant]);

            $this->bdd->commit();
            return true;
        } catch (Exception $e) {
            $this->bdd->rollBack();
            return false;
        }
    }

    public function executerRetrait($id_compte, $montant) {
        if ($montant <= 0) return false;
        
        $stmt = $this->bdd->prepare("SELECT solde FROM comptes_bancaires WHERE id_compte = :id");
        $stmt->execute(['id' => $id_compte]);
        $solde = $stmt->fetchColumn();

        if ($solde < $montant) return false;

        $this->bdd->beginTransaction();
        try {
            $stmt = $this->bdd->prepare("UPDATE comptes_bancaires SET solde = solde - :m WHERE id_compte = :id");
            $stmt->execute(['m' => $montant, 'id' => $id_compte]);

            $log = $this->bdd->prepare("INSERT INTO transactions (id_compte_source, id_compte_destination, type_transaction, montant, statut) VALUES (:id, NULL, 'retrait', :m, 'succès')");
            $log->execute(['id' => $id_compte, 'm' => $montant]);

            $this->bdd->commit();
            return true;
        } catch (Exception $e) {
            $this->bdd->rollBack();
            return false;
        }
    }
}
?>