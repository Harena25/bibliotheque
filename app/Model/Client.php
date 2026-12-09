<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;
use flight\database\SimplePdo;

/**
 * Client = adhérent de la bibliothèque (table client, lié à une personne).
 *
 * Écriture : ActiveRecord (find / insert / update / delete).
 * Lecture avec jointures et compteurs : listing() / countListing() (SQL préparé, via SimplePdo).
 *
 * @property int         $id
 * @property int         $id_personne
 * @property string|null $date_creation
 * @property string|null $date_modification
 */
class Client extends ActiveRecord
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_NONE = 'none';

    /** Tri autorisé (liste blanche) : clé d'URL → clause ORDER BY. */
    public const SORTS = [
        'name' => 'nom COLLATE NOCASE ASC, prenom COLLATE NOCASE ASC',
        '-name' => 'nom COLLATE NOCASE DESC, prenom COLLATE NOCASE DESC',
        '-joined' => 'date_creation DESC, id DESC',
    ];

    /** Un client + son nombre d'emprunts non rendus. */
    private const BASE_SELECT = 'SELECT c.id, p.nom, p.prenom, p.email, p.telephone, c.date_creation,
                (SELECT COUNT(*) FROM emprunt e
                  WHERE e.id_client = c.id AND e.date_retour IS NULL) AS en_cours
           FROM client c
           JOIN personne p ON p.id = c.id_personne';

    /** @var SimplePdo */
    private $pdo;

    public function __construct(SimplePdo $databaseConnection)
    {
        parent::__construct($databaseConnection, 'client');
        $this->pdo = $databaseConnection;
    }

    /** Valeur de tri valide (sinon le tri par défaut). */
    public static function normalizeSort(string $sort): string
    {
        return isset(self::SORTS[$sort]) ? $sort : 'name';
    }

    /** Statut valide ('active', 'none') ou chaîne vide (= tous). */
    public static function normalizeStatus(string $status): string
    {
        return in_array($status, [self::STATUS_ACTIVE, self::STATUS_NONE], true) ? $status : '';
    }

    /**
     * Nombre de clients correspondant aux filtres.
     */
    public function countListing(string $search = '', string $status = ''): int
    {
        [$where, $params] = $this->filter($search, $status);
        $counts = $this->pdo->fetchColumn(
            'SELECT COUNT(*) FROM (' . self::BASE_SELECT . ') t' . $where,
            $params
        );

        return (int) ($counts[0] ?? 0);
    }

    /**
     * Une page de clients : id, nom, prenom, email, telephone, date_creation, en_cours.
     *
     * @return list<array<string, mixed>>
     */
    public function listing(string $search, string $status, string $sort, int $limit, int $offset): array
    {
        [$where, $params] = $this->filter($search, $status);
        $order = self::SORTS[self::normalizeSort($sort)];

        $rows = $this->pdo->fetchAll(
            'SELECT * FROM (' . self::BASE_SELECT . ') t' . $where
            . ' ORDER BY ' . $order . ' LIMIT ? OFFSET ?',
            array_merge($params, [$limit, $offset])
        );

        $out = [];
        foreach ($rows as $row) {
            $out[] = is_array($row) ? $row : $row->getData();
        }

        return $out;
    }

    /**
     * Clause WHERE + paramètres liés (aucune donnée utilisateur dans le SQL).
     *
     * @return array{0: string, 1: list<string>}
     */
    private function filter(string $search, string $status): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $like = '%' . $search . '%';
            $where[] = '(nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR COALESCE(telephone, \'\') LIKE ?)';
            array_push($params, $like, $like, $like, $like);
        }
        if ($status === self::STATUS_ACTIVE) {
            $where[] = 'en_cours > 0';
        } elseif ($status === self::STATUS_NONE) {
            $where[] = 'en_cours = 0';
        }

        return [$where === [] ? '' : ' WHERE ' . implode(' AND ', $where), $params];
    }
}
