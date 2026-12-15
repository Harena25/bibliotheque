<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Model\Emprunt;
use DomainException;
use flight\database\SimplePdo;
use PDO;
use PHPUnit\Framework\TestCase;

class EmpruntModelTest extends TestCase
{
    /** @var SimplePdo */
    private $db;

    /** @var int */
    private $clientId;

    /** @var int */
    private $livreId;

    protected function setUp(): void
    {
        $this->db = new SimplePdo('sqlite::memory:');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->exec((string) file_get_contents(__DIR__ . '/../../migrations/20261207220000_tables.sql'));
        $this->db->exec((string) file_get_contents(__DIR__ . '/../../migrations/20261209090000_client_emprunt_telephone.sql'));
        $this->db->exec("INSERT INTO personne (nom, prenom, email) VALUES ('Rakoto', 'Jean', 'jean@example.test')");
        $this->db->exec("INSERT INTO client (id_personne) VALUES (1)");
        $this->db->exec("INSERT INTO livre (titre, auteur, quantite) VALUES ('Dune', 'Frank Herbert', 1), ('Sapiens', 'Yuval Noah Harari', 2)");

        $this->clientId = 1;
        $this->livreId = 1;
    }

    public function testCreerEnregistreLePretEtRetireLeLivreDesDisponibles(): void
    {
        $emprunts = new Emprunt($this->db);

        $id = $emprunts->creer($this->clientId, [$this->livreId], '2026-12-15', '2026-12-29');

        self::assertSame(1, $id);
        self::assertSame([2], array_column($emprunts->livresDisponibles(), 'id'));
        $stmt = $this->db->prepare('SELECT id_client, date_creation, date_retour_max FROM emprunt WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $emprunt = $stmt->fetch(PDO::FETCH_ASSOC);
        self::assertSame('1', (string) $emprunt['id_client']);
        self::assertSame('2026-12-15', $emprunt['date_creation']);
        self::assertSame('2026-12-29', $emprunt['date_retour_max']);

        $stmt = $this->db->prepare('SELECT id_livre FROM emprunt_details WHERE id_emprunt = :id');
        $stmt->execute([':id' => $id]);
        self::assertSame('1', (string) $stmt->fetchColumn());
    }

    public function testCreerAnnuleTouteLaTransactionSiUnLivreNestPlusDisponible(): void
    {
        $emprunts = new Emprunt($this->db);
        $emprunts->creer($this->clientId, [$this->livreId], '2026-12-15', '2026-12-29');

        try {
            $emprunts->creer($this->clientId, [2, $this->livreId], '2026-12-15', '2026-12-29');
            self::fail('Un livre indisponible doit empêcher la création du prêt.');
        } catch (DomainException $erreur) {
            self::assertSame('Un ou plusieurs livres ne sont plus disponibles.', $erreur->getMessage());
        }

        $stmt = $this->db->query('SELECT COUNT(*) FROM emprunt');
        self::assertNotFalse($stmt);
        self::assertSame(1, (int) $stmt->fetchColumn());
        $stmt = $this->db->query('SELECT COUNT(*) FROM emprunt_details');
        self::assertNotFalse($stmt);
        self::assertSame(1, (int) $stmt->fetchColumn());
    }
}
