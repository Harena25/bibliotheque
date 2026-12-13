<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Client;
use App\Utils\Paginator;
use DateTimeImmutable;
use flight\database\SimplePdo;
use flight\Engine;

class AdherentController
{
    private const PER_PAGE = 10;

    /** @var Engine */
    private $app;

    /** @var SimplePdo */
    private $db;

    /**
     * @param Engine $app
     */
    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    /**
     * GET /adherents?q=&status=&sort=&page=
     *
     * Le contrôleur lit la requête, appelle le modèle (App\Model\Client) et
     * prépare les données pour la vue. Aucun SQL ici.
     */
    public function index(): void
    {
        $query = $this->app->request()->query;
        $search = trim((string) ($query['q'] ?? ''));
        $status = Client::normalizeStatus((string) ($query['status'] ?? ''));
        $sort = Client::normalizeSort((string) ($query['sort'] ?? ''));
        $page = (int) ($query['page'] ?? 1);

        $clients = new Client($this->db);
        $total = $clients->countListing($search, $status);
        $pager = new Paginator($total, $page, self::PER_PAGE);
        $rows = $clients->listing($search, $status, $sort, $pager->limit(), $pager->offset());

        // Les vues attendent {id, name, email, phone, loans, joined}
        $members = [];
        foreach ($rows as $row) {
            $members[] = [
                'id' => (int) $row['id'],
                'name' => trim($row['nom'] . ' ' . $row['prenom']),
                'email' => (string) $row['email'],
                'phone' => (string) ($row['telephone'] ?? ''),
                'loans' => (int) $row['en_cours'],
                'joined' => self::formatDate($row['date_creation']),
            ];
        }

        // Paramètres conservés dans les liens de pagination
        $keep = array_filter(
            ['q' => $search, 'status' => $status, 'sort' => $sort === 'name' ? '' : $sort],
            static function (string $v): bool {
                return $v !== '';
            }
        );

        $this->app->render('adherents/index', [
            'members' => $members,
            'total' => $total,
            'filters' => ['q' => $search, 'status' => $status, 'sort' => $sort],
            'pagination' => $pager->toArray('adhérents', $keep),
        ]);
    }

    /**
     * "2026-02-01 10:35:00" → "01/02/2026" (chaîne vide si absente ou invalide).
     *
     * @param mixed $value
     */
    private static function formatDate($value): string
    {
        if (!is_string($value) || $value === '') {
            return '';
        }
        try {
            return (new DateTimeImmutable($value))->format('d/m/Y');
        } catch (\Exception $e) {
            return '';
        }
    }
}
