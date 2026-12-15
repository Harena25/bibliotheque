<?php
namespace App\Model;

use Flight;
use Override;
use PDO;

class UtilisateurModel
{
    private $db;
    public $limiteListeParPage = 2;

    public function __construct($db)
{
    $this->db = $db;
}

    public function create($data)
    {
        $stmt = $this->db->prepare("INSERT INTO utilisateur (id_personne, id_role, mot_de_passe) VALUES (:id_personne, :id_role, :mot_de_passe)");
        $stmt->bindValue(':id_personne', $data['id_personne'], PDO::PARAM_STR);
        $stmt->bindValue(':id_role', $data['id_role'], PDO::PARAM_STR);
        $stmt->bindValue(':mot_de_passe', $data['mot_de_passe'], PDO::PARAM_STR);
        $stmt->execute();

        return $this->db->lastInsertId();
    }

    public function update($data) {
        // date aujourd'hui pour la modification
        $data['date_modification'] = date('Y-m-d H:i:s');

        $stmt = $this->db->prepare("UPDATE utilisateur SET id_role = :id_role, mot_de_passe = :mot_de_passe, date_modification = :date_modification WHERE id = :id_utilisateur");
        $stmt->bindValue(':id_utilisateur', $data['id_utilisateur'], PDO::PARAM_STR);
        $stmt->bindValue(':id_role', $data['id_role'], PDO::PARAM_STR);
        $stmt->bindValue(':mot_de_passe', $data['mot_de_passe'], PDO::PARAM_STR);
        $stmt->bindValue(':date_modification', $data['date_modification'], PDO::PARAM_STR);
        $stmt->execute();

        $stmt = $this->db->prepare("UPDATE personne SET date_modification = :date_modification, nom = :nom, prenom = :prenom, email = :email WHERE id = :id_personne");
        $stmt->bindValue(':id_personne', $data['id_personne'], PDO::PARAM_STR);
        $stmt->bindValue(':nom', $data['nom'], PDO::PARAM_STR);
        $stmt->bindValue(':prenom', $data['prenom'], PDO::PARAM_STR);
        $stmt->bindValue(':email', $data['email'], PDO::PARAM_STR);
        $stmt->bindValue(':date_modification', $data['date_modification'], PDO::PARAM_STR);
        $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM utilisateur WHERE id = :id");
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT utilisateur.*, role.nom AS nom_role, personne.nom, personne.prenom, personne.email, personne.date_creation, personne.date_modification

            FROM utilisateur
            JOIN role ON utilisateur.id_role = role.id
            JOIN personne ON utilisateur.id_personne = personne.id
            WHERE utilisateur.id = :id
        ");
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
;
    }

    public function findAll(): array
    {
        $stmt = $this->db->prepare("SELECT utilisateur.*, role.nom AS nom_role, personne.nom, personne.prenom, personne.email, personne.date_creation, personne.date_modification
            FROM utilisateur
            JOIN role ON utilisateur.id_role = role.id
            JOIN personne ON utilisateur.id_personne = personne.id
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllFiltree($recherche, $role, $trieAlphabetique): array
    {
        $query = "SELECT utilisateur.*, role.nom AS nom_role, personne.nom, personne.prenom, personne.email, personne.date_creation, personne.date_modification
            FROM utilisateur
            JOIN role ON utilisateur.id_role = role.id
            JOIN personne ON utilisateur.id_personne = personne.id
            WHERE 1=1"; // Condition toujours vraie pour faciliter l'ajout de filtres

        if (!empty($recherche)) {
            $query .= " AND (personne.nom LIKE :recherche OR personne.prenom LIKE :recherche OR personne.email LIKE :recherche)";
        }
        if (!empty($role) && $role !== 'TOUS') {
            $query .= " AND role.nom = :role";
        }
        if (!empty($trieAlphabetique)) {
            $query .= " ORDER BY personne.nom " . ($trieAlphabetique === 'A-Z' ? 'ASC' : 'DESC');
        }

        $stmt = $this->db->prepare($query);

        // $stmt->bindValue(':query', $query, PDO::PARAM_STR);
        !empty($recherche) ? $stmt->bindValue(':recherche', '%' . $recherche . '%', PDO::PARAM_STR) : null;
        !empty($role) && $role !== 'TOUS' ? $stmt->bindValue(':role', $role, PDO::PARAM_STR) : null;
        // $trieAlphabetique != '' ? $stmt->bindValue(':trieAlphabetique', $trieAlphabetique, PDO::PARAM_STR) : null;
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllPagination($page): array
    {
        $debut = 2;
        $debutDonnee = (int)($page - 1) * $debut;

        $stmt = $this->db->prepare("SELECT utilisateur.*, role.nom AS nom_role, personne.nom, personne.prenom, personne.email, personne.date_creation, personne.date_modification
            FROM utilisateur
            JOIN role ON utilisateur.id_role = role.id
            JOIN personne ON utilisateur.id_personne = personne.id
            LIMIT :limite OFFSET :debutDonnee;
        ");
        print("Page : " . $page . " | Début Donnée : " . ($debutDonnee * $page) . "\n");
        $stmt->bindValue(':limite', (int) $this->limiteListeParPage, PDO::PARAM_INT);
        $stmt->bindValue(':debutDonnee', (int)($debutDonnee), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function findAllPaginationFiltree($page, $recherche, $role, $trieAlphabetique): array
    {
        $debut = 2;
        $debutDonnee = (int)($page - 1) * $debut;
        
        // contruire la requete sans filtre
        $query = "SELECT utilisateur.*, role.nom AS nom_role, personne.nom, personne.prenom, personne.email, personne.date_creation, personne.date_modification
            FROM utilisateur
            JOIN role ON utilisateur.id_role = role.id
            JOIN personne ON utilisateur.id_personne = personne.id
            WHERE 1=1"; // Condition toujours vraie pour faciliter l'ajout de filtres

        // ajouter les filtres
        if (!empty($recherche)) {
            $query .= " AND (personne.nom LIKE :recherche OR personne.prenom LIKE :recherche OR personne.email LIKE :recherche)";
        }
        if (!empty($role) && $role !== 'TOUS') {
            $query .= " AND role.nom = :role";
        }
        if (!empty($trieAlphabetique)) {
            $query .= " ORDER BY personne.nom " . ($trieAlphabetique === 'A-Z' ? 'ASC' : 'DESC');
        }

        $stmt = $this->db->prepare($query . "
            LIMIT :limite OFFSET :debutDonnee;
        ");

        !empty($recherche) ? $stmt->bindValue(':recherche', '%' . $recherche . '%', PDO::PARAM_STR) : null;
        !empty($role) && $role !== 'TOUS' ? $stmt->bindValue(':role', $role, PDO::PARAM_STR) : null;
        $stmt->bindValue(':limite', (int) $this->limiteListeParPage, PDO::PARAM_INT);
        $stmt->bindValue(':debutDonnee', (int)($debutDonnee), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getNombrePageMax(): int {
        $totalUtilisateurs = count($this->findAll());
        $val = (int) $totalUtilisateurs / $this->limiteListeParPage;
        if ($totalUtilisateurs % $this->limiteListeParPage !== 0) {
            $val++;
        }
        return (int) $val;
    }

    public function getNombrePageMaxFiltree($recherche, $role, $trieAlphabetique): int {
        $totalUtilisateurs = count($this->findAllFiltree($recherche, $role, $trieAlphabetique));
        $val = (int) $totalUtilisateurs / $this->limiteListeParPage;
        if ($totalUtilisateurs % $this->limiteListeParPage !== 0) {
            $val++;
        }
        return (int) $val;
    }
}