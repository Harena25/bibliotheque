<?php
namespace App\Model;

use Flight;
use Override;
use PDO;

class RoleModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll(): array
    {
        $stmt = $this->db->prepare("SELECT *
            FROM role;
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }    
}