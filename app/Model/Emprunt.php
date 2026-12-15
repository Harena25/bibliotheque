<?php

declare(strict_types=1);

namespace App\Model;

use DomainException;
use flight\ActiveRecord;
use flight\database\SimplePdo;
use PDO;
use PDOStatement;
use Throwable;

class Emprunt extends ActiveRecord
{
    public const MAX_LIVRES = 5;

    private SimplePdo $pdo;

    public function __construct(SimplePdo $databaseConnection)
    {
        parent::__construct($databaseConnection, 'emprunt');
        $this->pdo = $databaseConnection;
    }

    /**
     * @return list<array{id: int, nom: string, prenom: string, emprunts: int}>
     */
    public function clients(): array
    {
        $stmt = $this->pdo->prepare("SELECT c.id, p.nom, p.prenom,
                (SELECT COUNT(*) FROM emprunt e
                  WHERE e.id_client = c.id AND e.date_retour IS NULL) AS emprunts
            FROM client c
            JOIN personne p ON p.id = c.id_personne
            ORDER BY p.nom ASC, p.prenom ASC
        ");
        $stmt->execute();

        $clients = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $client) {
            $clients[] = [
                'id' => (int) $client['id'],
                'nom' => (string) $client['nom'],
                'prenom' => (string) $client['prenom'],
                'emprunts' => (int) $client['emprunts'],
            ];
        }

        return $clients;
    }

    /**
     * @return list<array{id: int, titre: string, auteur: string, disponible: int}>
     */
    public function livresDisponibles(?int $excludeEmprunt = null): array
    {
        return $this->livresDisponiblesPour($excludeEmprunt);
    }

    public function countListing(string $search, string $status, string $dateFrom): int
    {
        $sql = 'SELECT COUNT(DISTINCT e.id)' . $this->tablesListing() . $this->whereListing($search, $status, $dateFrom);
        $stmt = $this->pdo->prepare($sql);
        $this->lierFiltresListing($stmt, $search, $dateFrom);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listing(string $search, string $status, string $dateFrom, int $limit, int $offset): array
    {
        $sql = "SELECT e.id, e.id_client, e.date_creation, e.date_retour_max, e.date_retour,
                p.nom, p.prenom, GROUP_CONCAT(l.titre) AS titres"
            . $this->tablesListing()
            . $this->whereListing($search, $status, $dateFrom)
            . " GROUP BY e.id, e.id_client, e.date_creation, e.date_retour_max, e.date_retour, p.nom, p.prenom
                ORDER BY e.date_creation DESC, e.id DESC
                LIMIT :limite OFFSET :debut";
        $stmt = $this->pdo->prepare($sql);
        $this->lierFiltresListing($stmt, $search, $dateFrom);
        $stmt->bindValue(':limite', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':debut', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function clientExiste(int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM client WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findDetail(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT e.id, e.id_client, e.date_creation, e.date_modification,
                e.date_retour_max, e.date_retour, p.nom, p.prenom
            FROM emprunt e
            LEFT JOIN client c ON c.id = e.id_client
            LEFT JOIN personne p ON p.id = c.id_personne
            WHERE e.id = :id
        ");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $emprunt = $stmt->fetch(PDO::FETCH_ASSOC);

        return $emprunt === false ? null : $emprunt;
    }

    /**
     * @return list<array{id: int, titre: string, auteur: string}>
     */
    public function livresPourEmprunt(int $id): array
    {
        $stmt = $this->pdo->prepare("SELECT l.id, l.titre, l.auteur
            FROM emprunt_details d
            JOIN livre l ON l.id = d.id_livre
            WHERE d.id_emprunt = :id
            ORDER BY l.titre ASC, l.id ASC
        ");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $livres = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $livre) {
            $livres[] = [
                'id' => (int) $livre['id'],
                'titre' => (string) $livre['titre'],
                'auteur' => (string) $livre['auteur'],
            ];
        }

        return $livres;
    }

    /**
     * @return array{running: int, late: int}
     */
    public function statistiques(): array
    {
        $stmt = $this->pdo->prepare("SELECT
                SUM(CASE WHEN date_retour IS NULL AND date_retour_max >= CURRENT_DATE THEN 1 ELSE 0 END) AS running,
                SUM(CASE WHEN date_retour IS NULL AND date_retour_max < CURRENT_DATE THEN 1 ELSE 0 END) AS late
            FROM emprunt
        ");
        $stmt->execute();
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'running' => (int) ($stats['running'] ?? 0),
            'late' => (int) ($stats['late'] ?? 0),
        ];
    }

    /**
     * @param list<int> $idsLivres
     */
    public function creer(int $idClient, array $idsLivres, string $dateEmprunt, string $dateRetourMax): int
    {
        $idsLivres = array_values(array_unique($idsLivres));
        $this->validerSelection($idClient, $idsLivres);

        $this->pdo->beginTransaction();
        try {
            if (!$this->clientExiste($idClient)) {
                throw new DomainException("L'adhérent sélectionné n'existe plus.");
            }

            $this->verifierDisponibilite($idsLivres, null);

            $maintenant = date('Y-m-d H:i:s');
            $idEmprunt = $this->insererEmprunt($idClient, $dateEmprunt, $dateRetourMax, $maintenant);
            $this->insererLivres($idEmprunt, $idsLivres);

            $this->pdo->commit();
        } catch (Throwable $erreur) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $erreur;
        }

        return $idEmprunt;
    }

    /**
     * @param list<int> $idsLivres
     */
    public function modifier(int $id, int $idClient, array $idsLivres, string $dateEmprunt, string $dateRetourMax): void
    {
        $idsLivres = array_values(array_unique($idsLivres));
        $this->validerSelection($idClient, $idsLivres);

        $this->pdo->beginTransaction();
        try {
            $emprunt = $this->findDetail($id);
            if ($emprunt === null) {
                throw new DomainException("Cet emprunt n'existe plus.");
            }
            if ($emprunt['date_retour'] !== null) {
                throw new DomainException('Un emprunt déjà retourné ne peut plus être modifié.');
            }
            if (!$this->clientExiste($idClient)) {
                throw new DomainException("L'adhérent sélectionné n'existe plus.");
            }

            $this->verifierDisponibilite($idsLivres, $id);
            $maintenant = date('Y-m-d H:i:s');
            $stmt = $this->pdo->prepare("UPDATE emprunt
                SET id_client = :id_client, date_creation = :date_creation,
                    date_retour_max = :date_retour_max, date_modification = :date_modification
                WHERE id = :id
            ");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':id_client', $idClient, PDO::PARAM_INT);
            $stmt->bindValue(':date_creation', $dateEmprunt, PDO::PARAM_STR);
            $stmt->bindValue(':date_retour_max', $dateRetourMax, PDO::PARAM_STR);
            $stmt->bindValue(':date_modification', $maintenant, PDO::PARAM_STR);
            $stmt->execute();

            $stmt = $this->pdo->prepare('DELETE FROM emprunt_details WHERE id_emprunt = :id');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $this->insererLivres($id, $idsLivres);
            $this->pdo->commit();
        } catch (Throwable $erreur) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $erreur;
        }
    }

    public function retourner(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE emprunt
            SET date_retour = :date_retour, date_modification = :date_modification
            WHERE id = :id AND date_retour IS NULL
        ");
        $maintenant = date('Y-m-d H:i:s');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':date_retour', $maintenant, PDO::PARAM_STR);
        $stmt->bindValue(':date_modification', $maintenant, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function supprimer(int $id): bool
    {
        if ($this->findDetail($id) === null) {
            return false;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('DELETE FROM emprunt_details WHERE id_emprunt = :id');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $stmt = $this->pdo->prepare('DELETE FROM emprunt WHERE id = :id');
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $this->pdo->commit();
        } catch (Throwable $erreur) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $erreur;
        }

        return true;
    }

    private function tablesListing(): string
    {
        return ' FROM emprunt e
            LEFT JOIN client c ON c.id = e.id_client
            LEFT JOIN personne p ON p.id = c.id_personne
            LEFT JOIN emprunt_details d ON d.id_emprunt = e.id
            LEFT JOIN livre l ON l.id = d.id_livre';
    }

    private function whereListing(string $search, string $status, string $dateFrom): string
    {
        $where = ' WHERE 1 = 1';
        if ($search !== '') {
            $where .= " AND (p.nom LIKE :search_nom OR p.prenom LIKE :search_prenom OR l.titre LIKE :search_title)";
        }
        if ($status === 'running') {
            $where .= ' AND e.date_retour IS NULL AND e.date_retour_max >= CURRENT_DATE';
        } elseif ($status === 'late') {
            $where .= ' AND e.date_retour IS NULL AND e.date_retour_max < CURRENT_DATE';
        } elseif ($status === 'returned') {
            $where .= ' AND e.date_retour IS NOT NULL';
        }
        if ($dateFrom !== '' && $dateFrom != 'all') {
            $where .= ' AND e.date_creation >= :date_from';
        }

        return $where;
    }

    private function lierFiltresListing(PDOStatement $stmt, string $search, string $dateFrom): void
    {
        if ($search !== '') {
            $pattern = '%' . $search . '%';
            $stmt->bindValue(':search_nom', $pattern, PDO::PARAM_STR);
            $stmt->bindValue(':search_prenom', $pattern, PDO::PARAM_STR);
            $stmt->bindValue(':search_title', $pattern, PDO::PARAM_STR);
        }
        if ($dateFrom !== '' && $dateFrom != 'all') {
            $stmt->bindValue(':date_from', $dateFrom, PDO::PARAM_STR);
        }
    }

    /**
     * @return list<array{id: int, titre: string, auteur: string, disponible: int}>
     */
    private function livresDisponiblesPour(?int $excludeEmprunt): array
    {
        $excludeLoanFilter = $excludeEmprunt === null ? '' : ' AND e.id <> :exclude_id';
        $sql = "SELECT *
            FROM (
                SELECT l.id, l.titre, l.auteur,
                    l.quantite - (
                        SELECT COUNT(*)
                        FROM emprunt_details d
                        JOIN emprunt e ON e.id = d.id_emprunt
                        WHERE d.id_livre = l.id AND e.date_retour IS NULL" . $excludeLoanFilter . "
                    ) AS disponible
                FROM livre l
            ) livres
            WHERE disponible > 0
            ORDER BY titre ASC, id ASC
        ";
        $stmt = $this->pdo->prepare($sql);
        if ($excludeEmprunt !== null) {
            $stmt->bindValue(':exclude_id', $excludeEmprunt, PDO::PARAM_INT);
        }
        $stmt->execute();

        $livres = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $livre) {
            $livres[] = [
                'id' => (int) $livre['id'],
                'titre' => (string) $livre['titre'],
                'auteur' => (string) $livre['auteur'],
                'disponible' => (int) $livre['disponible'],
            ];
        }

        return $livres;
    }

    /**
     * @param list<int> $idsLivres
     */
    private function validerSelection(int $idClient, array $idsLivres): void
    {
        if ($idClient < 1 || !$idsLivres || count($idsLivres) > self::MAX_LIVRES || min($idsLivres) < 1) {
            throw new DomainException('Sélectionnez un adhérent et de 1 à ' . self::MAX_LIVRES . ' livres valides.');
        }
    }

    /**
     * @param list<int> $idsLivres
     */
    private function verifierDisponibilite(array $idsLivres, ?int $excludeEmprunt): void
    {
        $excludeLoanFilter = $excludeEmprunt === null ? '' : ' AND e.id <> :exclude_id';
        $sql = "SELECT l.quantite - (
                SELECT COUNT(*)
                FROM emprunt_details d
                JOIN emprunt e ON e.id = d.id_emprunt
                WHERE d.id_livre = l.id AND e.date_retour IS NULL" . $excludeLoanFilter . "
            ) AS disponible
            FROM livre l
            WHERE l.id = :id
        ";
        $stmt = $this->pdo->prepare($sql);
        foreach ($idsLivres as $idLivre) {
            $stmt->bindValue(':id', $idLivre, PDO::PARAM_INT);
            if ($excludeEmprunt !== null) {
                $stmt->bindValue(':exclude_id', $excludeEmprunt, PDO::PARAM_INT);
            }
            $stmt->execute();
            $disponible = $stmt->fetchColumn();
            if ($disponible === false || (int) $disponible < 1) {
                throw new DomainException('Un ou plusieurs livres ne sont plus disponibles.');
            }
        }
    }

    private function insererEmprunt(int $idClient, string $dateEmprunt, string $dateRetourMax, string $maintenant): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO emprunt
            (id_client, date_creation, date_modification, date_retour_max)
            VALUES (:id_client, :date_creation, :date_modification, :date_retour_max)
        ");
        $stmt->bindValue(':id_client', $idClient, PDO::PARAM_INT);
        $stmt->bindValue(':date_creation', $dateEmprunt, PDO::PARAM_STR);
        $stmt->bindValue(':date_modification', $maintenant, PDO::PARAM_STR);
        $stmt->bindValue(':date_retour_max', $dateRetourMax, PDO::PARAM_STR);
        $stmt->execute();

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * @param list<int> $idsLivres
     */
    private function insererLivres(int $idEmprunt, array $idsLivres): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO emprunt_details (id_emprunt, id_livre)
            VALUES (:id_emprunt, :id_livre)');
        foreach ($idsLivres as $idLivre) {
            $stmt->bindValue(':id_emprunt', $idEmprunt, PDO::PARAM_INT);
            $stmt->bindValue(':id_livre', $idLivre, PDO::PARAM_INT);
            $stmt->execute();
        }
    }
}
