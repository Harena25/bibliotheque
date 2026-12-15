<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Client;
use App\Utils\Paginator;
use DateTimeImmutable;
use flight\database\SimplePdo;
use flight\Engine;
use flight\Session;

class AdherentController
{
    private const PER_PAGE = 10;

    /** @var Engine */
    private $app;

    /** @var SimplePdo */
    private $db;

    /** @var Session */
    private $session;

    public function __construct(Engine $app, SimplePdo $db, Session $session)
    {
        $this->app = $app;
        $this->db = $db;
        $this->session = $session;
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
            'flash' => $this->lireMessage(),
        ]);
    }

    public function create(): void
    {
        $this->app->render('adherents/form', [
            'member' => null,
            'old' => [],
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        $saisie = $this->lireFormulaire();
        $errors = $this->valider($saisie, 0);

        if ($errors !== []) {
            $this->app->render('adherents/form', [
                'member' => null,
                'old' => $saisie,
                'errors' => $errors,
            ]);
            return;
        }

        $clients = new Client($this->db);
        $id = $clients->creer($saisie['last_name'], $saisie['first_name'], $saisie['email'], $saisie['phone']);

        $this->ecrireMessage('success', 'Adhérent créé.');
        $this->app->redirect('/adherents/' . $id);
    }

    public function show(string $id): void
    {
        $clients = new Client($this->db);
        $client = $clients->findDetail((int) $id);
        if ($client === null) {
            $this->introuvable();
            return;
        }

        $enCours = [];
        foreach ($clients->loans((int) $id, false) as $emprunt) {
            $enCours[] = [
                'book' => (string) $emprunt['titre'],
                'number' => $emprunt['id'],
                'date' => self::formatDate($emprunt['date_creation']),
                'due' => self::formatDate($emprunt['date_retour_max']),
            ];
        }

        $historique = [];
        foreach ($clients->loans((int) $id, true) as $emprunt) {
            $enRetard = $emprunt['date_retour_max'] !== null && $emprunt['date_retour'] > $emprunt['date_retour_max'];
            $historique[] = [
                'book' => (string) $emprunt['titre'],
                'number' => $emprunt['id'],
                'date' => self::formatDate($emprunt['date_creation']),
                'returned' => self::formatDate($emprunt['date_retour']),
                'late' => $enRetard,
            ];
        }

        $this->app->render('adherents/show', [
            'member' => [
                'id' => (int) $client['id'],
                'name' => trim($client['nom'] . ' ' . $client['prenom']),
                'number' => (int) $client['id'],
                'joined' => self::formatDate($client['date_creation']),
                'email' => (string) $client['email'],
                'phone' => (string) ($client['telephone'] ?? ''),
                'total' => (int) $client['total'],
                'late' => (int) $client['late'],
            ],
            'current_loans' => $enCours,
            'history' => $historique,
            'flash' => $this->lireMessage(),
        ]);
    }

    public function edit(string $id): void
    {
        $client = (new Client($this->db))->findDetail((int) $id);
        if ($client === null) {
            $this->introuvable();
            return;
        }

        $this->app->render('adherents/form', [
            'member' => ['id' => (int) $client['id']],
            'old' => [
                'last_name' => (string) $client['nom'],
                'first_name' => (string) $client['prenom'],
                'email' => (string) $client['email'],
                'phone' => (string) ($client['telephone'] ?? ''),
            ],
            'errors' => [],
        ]);
    }

    public function update(string $id): void
    {
        $clients = new Client($this->db);
        $client = $clients->findDetail((int) $id);
        if ($client === null) {
            $this->introuvable();
            return;
        }

        $saisie = $this->lireFormulaire();
        $errors = $this->valider($saisie, (int) $client['id_personne']);

        if ($errors !== []) {
            $this->app->render('adherents/form', [
                'member' => ['id' => (int) $client['id']],
                'old' => $saisie,
                'errors' => $errors,
            ]);
            return;
        }

        $clients->modifier((int) $id, $saisie['last_name'], $saisie['first_name'], $saisie['email'], $saisie['phone']);

        $this->ecrireMessage('success', 'Adhérent modifié.');
        $this->app->redirect('/adherents/' . (int) $id);
    }

    public function delete(string $id): void
    {
        $clients = new Client($this->db);
        $client = $clients->findDetail((int) $id);
        if ($client === null) {
            $this->introuvable();
            return;
        }

        if (!$clients->supprimer((int) $id)) {
            $this->ecrireMessage('error', "Suppression impossible : cet adhérent a un emprunt en cours.");
            $this->app->redirect('/adherents/' . (int) $id);
            return;
        }

        $this->ecrireMessage('success', 'Adhérent supprimé.');
        $this->app->redirect('/adherents');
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

    /**
     * @return array{last_name: string, first_name: string, email: string, phone: string}
     */
    private function lireFormulaire(): array
    {
        $data = $this->app->request()->data;

        return [
            'last_name' => trim((string) ($data['last_name'] ?? '')),
            'first_name' => trim((string) ($data['first_name'] ?? '')),
            'email' => trim((string) ($data['email'] ?? '')),
            'phone' => trim((string) ($data['phone'] ?? '')),
        ];
    }

    /**
     * @param array{last_name: string, first_name: string, email: string, phone: string} $saisie
     * @return array<string, string>
     */
    private function valider(array $saisie, int $idPersonne): array
    {
        $errors = [];

        if ($saisie['last_name'] === '') {
            $errors['last_name'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($saisie['last_name']) > 100) {
            $errors['last_name'] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

        if ($saisie['first_name'] === '') {
            $errors['first_name'] = 'Le prénom est obligatoire.';
        } elseif (mb_strlen($saisie['first_name']) > 100) {
            $errors['first_name'] = 'Le prénom ne doit pas dépasser 100 caractères.';
        }

        if ($saisie['email'] === '') {
            $errors['email'] = "L'adresse e-mail est obligatoire.";
        } elseif (filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) === false || mb_strlen($saisie['email']) > 190) {
            $errors['email'] = 'Adresse e-mail invalide.';
        } elseif ((new Client($this->db))->emailExiste($saisie['email'], $idPersonne)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if ($saisie['phone'] !== '' && preg_match('/^[0-9+().\s-]{6,20}$/', $saisie['phone']) !== 1) {
            $errors['phone'] = 'Numéro de téléphone invalide.';
        }

        return $errors;
    }

    private function introuvable(): void
    {
        $this->app->response()->status(404);
        $this->app->render('errors/404', [
            'message' => "Cet adhérent n'existe pas ou a été supprimé.",
            'active' => 'adherents',
        ]);
    }

    private function ecrireMessage(string $kind, string $text): void
    {
        $this->session->set('flash', ['kind' => $kind, 'text' => $text]);
    }

    /**
     * @return array{kind: string, text: string}|null
     */
    private function lireMessage(): ?array
    {
        $flash = $this->session->get('flash');
        if (!is_array($flash)) {
            return null;
        }
        $this->session->delete('flash');

        return ['kind' => (string) ($flash['kind'] ?? 'success'), 'text' => (string) ($flash['text'] ?? '')];
    }
}
