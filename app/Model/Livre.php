<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;
use PDO;

class Livre extends ActiveRecord
{
    private $pdo;

    public function __construct($databaseConnection)
    {
        parent::__construct($databaseConnection, 'livre');
        $this->pdo = $databaseConnection;
    }

    public static function normalizeSort($sort)
    {
        if ($sort === '-title') {
            return '-title';
        }
        if ($sort === 'author') {
            return 'author';
        }

        return 'title';
    }

    public static function normalizeAvailability($availability)
    {
        if ($availability === 'available') {
            return 'available';
        }
        if ($availability === 'out') {
            return 'out';
        }

        return '';
    }

    private function requeteBase()
    {
        return "SELECT l.id, l.titre, l.auteur, l.quantite, l.date_publication, l.date_creation,
                (SELECT GROUP_CONCAT(c.nom, ', ')
                   FROM livre_categorie lc
                   JOIN categorie c ON c.id = lc.id_categorie
                  WHERE lc.id_livre = l.id) AS categories,
                (SELECT COUNT(*)
                   FROM emprunt_details d
                   JOIN emprunt e ON e.id = d.id_emprunt
                  WHERE d.id_livre = l.id AND e.date_retour IS NULL) AS sortis
            FROM livre l";
    }

    private function ajouterFiltres($search, $categorie, $disponibilite)
    {
        $filtres = "";

        if (!empty($search)) {
            $filtres .= " AND (titre LIKE :recherche OR auteur LIKE :recherche)";
        }
        if ((int) $categorie > 0) {
            $filtres .= " AND id IN (SELECT id_livre FROM livre_categorie WHERE id_categorie = :categorie)";
        }
        if ($disponibilite === 'available') {
            $filtres .= " AND quantite - sortis > 0";
        }
        if ($disponibilite === 'out') {
            $filtres .= " AND quantite - sortis <= 0";
        }

        return $filtres;
    }

    public function countListing($search = '', $categorie = 0, $disponibilite = '')
    {
        $query = "SELECT COUNT(*) FROM (" . $this->requeteBase() . ") t WHERE 1=1";
        $query .= $this->ajouterFiltres($search, $categorie, $disponibilite);

        $stmt = $this->pdo->prepare($query);
        if (!empty($search)) {
            $stmt->bindValue(':recherche', '%' . $search . '%', PDO::PARAM_STR);
        }
        if ((int) $categorie > 0) {
            $stmt->bindValue(':categorie', (int) $categorie, PDO::PARAM_INT);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function listing($search, $categorie, $disponibilite, $sort, $limit, $offset)
    {
        $query = "SELECT * FROM (" . $this->requeteBase() . ") t WHERE 1=1";
        $query .= $this->ajouterFiltres($search, $categorie, $disponibilite);

        $sortKey = Livre::normalizeSort($sort);
        if ($sortKey === '-title') {
            $query .= " ORDER BY titre COLLATE NOCASE DESC, id DESC";
        } elseif ($sortKey === 'author') {
            $query .= " ORDER BY auteur COLLATE NOCASE ASC, titre COLLATE NOCASE ASC";
        } else {
            $query .= " ORDER BY titre COLLATE NOCASE ASC, id ASC";
        }

        $query .= " LIMIT :limite OFFSET :debutDonnee";

        $stmt = $this->pdo->prepare($query);
        if (!empty($search)) {
            $stmt->bindValue(':recherche', '%' . $search . '%', PDO::PARAM_STR);
        }
        if ((int) $categorie > 0) {
            $stmt->bindValue(':categorie', (int) $categorie, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limite', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':debutDonnee', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function totaux()
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) AS titres, COALESCE(SUM(quantite), 0) AS exemplaires FROM livre");
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function categories()
    {
        $stmt = $this->pdo->prepare("SELECT id, nom FROM categorie ORDER BY nom COLLATE NOCASE ASC");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function idsCategories($id)
    {
        $stmt = $this->pdo->prepare("SELECT id_categorie FROM livre_categorie WHERE id_livre = :id ORDER BY id_categorie");
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();

        $ids = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $ids[] = (int) $ligne['id_categorie'];
        }

        return $ids;
    }

    public function findDetail($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM (" . $this->requeteBase() . ") t WHERE id = :id");
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();

        $livre = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($livre === false) {
            return null;
        }

        return $livre;
    }

    public function emprunts($id)
    {
        $stmt = $this->pdo->prepare("SELECT e.id, e.date_creation, e.date_retour_max,
                c.id AS id_client, p.nom, p.prenom
            FROM emprunt_details d
            JOIN emprunt e ON e.id = d.id_emprunt
            LEFT JOIN client c ON c.id = e.id_client
            LEFT JOIN personne p ON p.id = c.id_personne
            WHERE d.id_livre = :id AND e.date_retour IS NULL
            ORDER BY e.date_creation DESC
        ");
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function creer($titre, $auteur, $quantite, $datePublication, $idsCategories)
    {
        $maintenant = date('Y-m-d H:i:s');
        if ($datePublication === '') {
            $datePublication = null;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("INSERT INTO livre (titre, auteur, quantite, date_publication, date_creation, date_modification)
                VALUES (:titre, :auteur, :quantite, :date_publication, :date_creation, :date_modification)
            ");
            $stmt->bindValue(':titre', $titre, PDO::PARAM_STR);
            $stmt->bindValue(':auteur', $auteur, PDO::PARAM_STR);
            $stmt->bindValue(':quantite', (int) $quantite, PDO::PARAM_INT);
            $stmt->bindValue(':date_publication', $datePublication, $datePublication === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindValue(':date_creation', $maintenant, PDO::PARAM_STR);
            $stmt->bindValue(':date_modification', $maintenant, PDO::PARAM_STR);
            $stmt->execute();
            $idLivre = (int) $this->pdo->lastInsertId();

            $this->enregistrerCategories($idLivre, $idsCategories);

            $this->pdo->commit();
        } catch (\Throwable $erreur) {
            $this->pdo->rollBack();
            throw $erreur;
        }

        return $idLivre;
    }

    public function modifier($id, $titre, $auteur, $quantite, $datePublication, $idsCategories)
    {
        $maintenant = date('Y-m-d H:i:s');
        if ($datePublication === '') {
            $datePublication = null;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("UPDATE livre
                SET titre = :titre, auteur = :auteur, quantite = :quantite,
                    date_publication = :date_publication, date_modification = :date_modification
                WHERE id = :id
            ");
            $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
            $stmt->bindValue(':titre', $titre, PDO::PARAM_STR);
            $stmt->bindValue(':auteur', $auteur, PDO::PARAM_STR);
            $stmt->bindValue(':quantite', (int) $quantite, PDO::PARAM_INT);
            $stmt->bindValue(':date_publication', $datePublication, $datePublication === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $stmt->bindValue(':date_modification', $maintenant, PDO::PARAM_STR);
            $stmt->execute();

            $this->enregistrerCategories((int) $id, $idsCategories);

            $this->pdo->commit();
        } catch (\Throwable $erreur) {
            $this->pdo->rollBack();
            throw $erreur;
        }
    }

    public function aDesEmprunts($id)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM emprunt_details WHERE id_livre = :id");
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetchColumn() > 0;
    }

    public function supprimer($id)
    {
        if ($this->aDesEmprunts($id)) {
            return false;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("DELETE FROM livre_categorie WHERE id_livre = :id");
            $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
            $stmt->execute();

            $stmt = $this->pdo->prepare("DELETE FROM livre WHERE id = :id");
            $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->pdo->commit();
        } catch (\Throwable $erreur) {
            $this->pdo->rollBack();
            throw $erreur;
        }

        return true;
    }

    private function enregistrerCategories($idLivre, $idsCategories)
    {
        $stmt = $this->pdo->prepare("DELETE FROM livre_categorie WHERE id_livre = :id_livre");
        $stmt->bindValue(':id_livre', (int) $idLivre, PDO::PARAM_INT);
        $stmt->execute();

        foreach ($idsCategories as $idCategorie) {
            $stmt = $this->pdo->prepare("INSERT INTO livre_categorie (id_livre, id_categorie) VALUES (:id_livre, :id_categorie)");
            $stmt->bindValue(':id_livre', (int) $idLivre, PDO::PARAM_INT);
            $stmt->bindValue(':id_categorie', (int) $idCategorie, PDO::PARAM_INT);
            $stmt->execute();
        }
    }
}
