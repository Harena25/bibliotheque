<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;
use Override;
use PDO;

/**
 * Identité d'une personne (table personne). Partagée par un client et/ou un utilisateur.
 *
 * @property int         $id
 * @property string      $nom
 * @property string      $prenom
 * @property string      $email
 * @property string|null $telephone
 * @property string|null $date_creation
 * @property string|null $date_modification
 */
class Personne extends ActiveRecord
{
    private $db;
    public $limiteListeParPage = 2;

    /**
     * @param mixed $databaseConnection PDO / SimplePdo connection
     */
    public function __construct($db)
    {
        $this->db = $db;
        // parent::__construct($databaseConnection, 'personne');
    }

    #[Override]
    public function findAll(): array
    {
        $stmt = $this->db->prepare("SELECT *
            FROM personne
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
