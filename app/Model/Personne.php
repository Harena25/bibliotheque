<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;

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
    /**
     * @param mixed $databaseConnection PDO / SimplePdo connection
     */
    public function __construct($databaseConnection)
    {
        parent::__construct($databaseConnection, 'personne');
    }
}
