<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;
use PDO;

class Client extends ActiveRecord
{
    private $pdo;

    public function __construct($databaseConnection)
    {
        parent::__construct($databaseConnection, 'client');
        $this->pdo = $databaseConnection;
    }

    public static function normalizeSort($sort)
    {
        if ($sort === '-name') {
            return '-name';
        }
        if ($sort === '-joined') {
            return '-joined';
        }

        return 'name';
    }

    public static function normalizeStatus($status)
    {
        if ($status === 'active') {
            return 'active';
        }
        if ($status === 'none') {
            return 'none';
        }

        return '';
    }

    private function requeteBase()
    {
        return "SELECT c.id, p.nom, p.prenom, p.email, p.telephone, c.date_creation,
                (SELECT COUNT(*) FROM emprunt e
                  WHERE e.id_client = c.id AND e.date_retour IS NULL) AS en_cours
            FROM client c
            JOIN personne p ON p.id = c.id_personne";
    }

    private function ajouterFiltres($search, $status)
    {
        $filtres = "";

        if (!empty($search)) {
            $filtres .= " AND (nom LIKE :recherche OR prenom LIKE :recherche OR email LIKE :recherche OR COALESCE(telephone, '') LIKE :recherche)";
        }
        if ($status === 'active') {
            $filtres .= " AND en_cours > 0";
        }
        if ($status === 'none') {
            $filtres .= " AND en_cours = 0";
        }

        return $filtres;
    }

    public function countListing($search = '', $status = ''): int
    {
        $query = "SELECT COUNT(*) FROM (" . $this->requeteBase() . ") t WHERE 1=1";
        $query .= $this->ajouterFiltres($search, $status);

        $stmt = $this->pdo->prepare($query);
        if (!empty($search)) {
            $stmt->bindValue(':recherche', '%' . $search . '%', PDO::PARAM_STR);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function listing($search, $status, $sort, $limit, $offset): array
    {
        $query = "SELECT * FROM (" . $this->requeteBase() . ") t WHERE 1=1";
        $query .= $this->ajouterFiltres($search, $status);

        $sortKey = Client::normalizeSort($sort);
        if ($sortKey === '-name') {
            $query .= " ORDER BY nom COLLATE NOCASE DESC, prenom COLLATE NOCASE DESC";
        } elseif ($sortKey === '-joined') {
            $query .= " ORDER BY date_creation DESC, id DESC";
        } else {
            $query .= " ORDER BY nom COLLATE NOCASE ASC, prenom COLLATE NOCASE ASC";
        }

        $query .= " LIMIT :limite OFFSET :debutDonnee";

        $stmt = $this->pdo->prepare($query);
        if (!empty($search)) {
            $stmt->bindValue(':recherche', '%' . $search . '%', PDO::PARAM_STR);
        }
        $stmt->bindValue(':limite', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':debutDonnee', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findDetail($id)
    {
        $stmt = $this->pdo->prepare("SELECT c.id, c.id_personne, p.nom, p.prenom, p.email, p.telephone, c.date_creation,
                (SELECT COUNT(*) FROM emprunt e
                  WHERE e.id_client = c.id) AS total,
                (SELECT COUNT(*) FROM emprunt e
                  WHERE e.id_client = c.id AND e.date_retour IS NULL) AS en_cours,
                (SELECT COUNT(*) FROM emprunt e
                  WHERE e.id_client = c.id
                    AND e.date_retour IS NULL
                    AND e.date_retour_max < CURRENT_DATE) AS late
            FROM client c
            JOIN personne p ON p.id = c.id_personne
            WHERE c.id = :id
        ");
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();

        $client = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($client === false) {
            return null;
        }

        return $client;
    }

    public function loans($id, $rendu): array
    {
        $query = "SELECT e.id, l.titre, e.date_creation, e.date_retour_max, e.date_retour
            FROM emprunt e
            JOIN emprunt_details d ON d.id_emprunt = e.id
            JOIN livre l ON l.id = d.id_livre
            WHERE e.id_client = :id";

        if ($rendu) {
            $query .= " AND e.date_retour IS NOT NULL";
        } else {
            $query .= " AND e.date_retour IS NULL";
        }

        $query .= " ORDER BY e.date_creation DESC";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function emailExiste($email, $idPersonneIgnoree = 0)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM personne
            WHERE LOWER(email) = LOWER(:email) AND id <> :id_personne
        ");
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':id_personne', (int) $idPersonneIgnoree, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetchColumn() > 0;
    }

    public function creer($nom, $prenom, $email, $telephone)
    {
        $maintenant = date('Y-m-d H:i:s');
        if ($telephone === '') {
            $telephone = null;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("INSERT INTO personne (nom, prenom, email, telephone, date_creation, date_modification)
                VALUES (:nom, :prenom, :email, :telephone, :date_creation, :date_modification)
            ");
            $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
            $stmt->bindValue(':prenom', $prenom, PDO::PARAM_STR);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->bindValue(':telephone', $telephone, $telephone === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindValue(':date_creation', $maintenant, PDO::PARAM_STR);
            $stmt->bindValue(':date_modification', $maintenant, PDO::PARAM_STR);
            $stmt->execute();
            $idPersonne = (int) $this->pdo->lastInsertId();

            $stmt = $this->pdo->prepare("INSERT INTO client (id_personne, date_creation, date_modification)
                VALUES (:id_personne, :date_creation, :date_modification)
            ");
            $stmt->bindValue(':id_personne', $idPersonne, PDO::PARAM_INT);
            $stmt->bindValue(':date_creation', $maintenant, PDO::PARAM_STR);
            $stmt->bindValue(':date_modification', $maintenant, PDO::PARAM_STR);
            $stmt->execute();
            $idClient = (int) $this->pdo->lastInsertId();

            $this->pdo->commit();
        } catch (\Throwable $erreur) {
            $this->pdo->rollBack();
            throw $erreur;
        }

        return $idClient;
    }

    public function modifier($id, $nom, $prenom, $email, $telephone)
    {
        $maintenant = date('Y-m-d H:i:s');
        if ($telephone === '') {
            $telephone = null;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("UPDATE personne
                SET nom = :nom, prenom = :prenom, email = :email, telephone = :telephone, date_modification = :date_modification
                WHERE id = (SELECT id_personne FROM client WHERE id = :id)
            ");
            $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
            $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
            $stmt->bindValue(':prenom', $prenom, PDO::PARAM_STR);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->bindValue(':telephone', $telephone, $telephone === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindValue(':date_modification', $maintenant, PDO::PARAM_STR);
            $stmt->execute();

            $stmt = $this->pdo->prepare("UPDATE client SET date_modification = :date_modification WHERE id = :id");
            $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
            $stmt->bindValue(':date_modification', $maintenant, PDO::PARAM_STR);
            $stmt->execute();

            $this->pdo->commit();
        } catch (\Throwable $erreur) {
            $this->pdo->rollBack();
            throw $erreur;
        }
    }

    public function supprimer($id)
    {
        $detail = $this->findDetail($id);
        if ($detail === null) {
            return false;
        }
        if ((int) $detail['en_cours'] > 0) {
            return false;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("UPDATE emprunt SET id_client = NULL WHERE id_client = :id");
            $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
            $stmt->execute();

            $stmt = $this->pdo->prepare("DELETE FROM client WHERE id = :id");
            $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
            $stmt->execute();

            $stmt = $this->pdo->prepare("DELETE FROM personne
                WHERE id = :id_personne
                AND NOT EXISTS (SELECT 1 FROM utilisateur WHERE utilisateur.id_personne = :id_personne)
            ");
            $stmt->bindValue(':id_personne', (int) $detail['id_personne'], PDO::PARAM_INT);
            $stmt->execute();

            $this->pdo->commit();
        } catch (\Throwable $erreur) {
            $this->pdo->rollBack();
            throw $erreur;
        }

        return true;
    }
}
