<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Emprunt;
use DateTimeImmutable;
use DomainException;
use App\Utils\Paginator;
use flight\database\SimplePdo;
use flight\Engine;
use flight\Session;

class EmpruntController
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

    public function index(): void
    {
        $query = $this->app->request()->query;
        $search = trim((string) ($query['q'] ?? ''));
        $status = in_array($query['status'] ?? '', ['running', 'late', 'returned'], true)
            ? (string) $query['status']
            : '';
        $period = in_array($query['period'] ?? '30', ['7', '30', '365'], true)
            ? (string) ($query['period'] ?? 'all')
            : '30';
        $dateFrom = ($period != 'all') ? (new DateTimeImmutable('today'))->modify('-' . $period . ' days')->format('Y-m-d') : $period;
        $emprunts = new Emprunt($this->db);
        $total = $emprunts->countListing($search, $status, $dateFrom);
        $pager = new Paginator($total, (int) ($query['page'] ?? 1), self::PER_PAGE);

        $loans = [];
        foreach ($emprunts->listing($search, $status, $dateFrom, $pager->limit(), $pager->offset()) as $row) {
            $due = (string) ($row['date_retour_max'] ?? '');
            $returned = $row['date_retour'] !== null;
            $lateDays = !$returned && $due !== '' && substr($due, 0, 10) < date('Y-m-d')
                ? (int) ((new DateTimeImmutable('today'))->diff(new DateTimeImmutable(substr($due, 0, 10)))->format('%a'))
                : 0;
            $nom = trim((string) ($row['prenom'] ?? '') . ' ' . (string) ($row['nom'] ?? ''));
            $titres = (string) ($row['titres'] ?? '');
            $loans[] = [
                'number' => (int) $row['id'],
                'client_id' => $row['id_client'] === null ? null : (int) $row['id_client'],
                'member' => $nom === '' ? 'Adhérent supprimé' : $nom,
                'books' => str_replace(',', ', ', $titres),
                'date' => self::formatDate($row['date_creation']),
                'due' => self::formatDate($due),
                'late_days' => $lateDays,
                'returned' => $returned,
            ];
        }

        $filters = ['q' => $search, 'status' => $status, 'period' => $period];
        $stats = $emprunts->statistiques();
        $this->app->render('emprunts/index', [
            'loans' => $loans,
            'running_count' => $stats['running'],
            'late_count' => $stats['late'],
            'filters' => $filters,
            'pagination' => $pager->toArray('emprunts', array_filter($filters, static function ($value): bool {
                return $value !== '';
            })),
            'flash' => $this->lireMessage(),
            'csrf_token' => $this->csrfToken(),
        ]);
    }

    public function create(): void
    {
        $emprunts = new Emprunt($this->db);
        $clients = $emprunts->clients();
        $clientDemande = (string) ($this->app->request()->query['adherent'] ?? '');
        $clientId = ctype_digit($clientDemande) && $emprunts->clientExiste((int) $clientDemande)
            ? $clientDemande
            : '';

        $this->afficherFormulaire(null, [
            'client_id' => $clientId,
            'loan_date' => date('Y-m-d'),
            'due_date' => (new DateTimeImmutable('today'))->modify('+14 days')->format('Y-m-d'),
            'books' => [],
        ], [], $clients, $emprunts->livresDisponibles());
    }

    public function store(): void
    {
        if (!$this->hasValidCsrfToken()) {
            $this->app->halt(403, 'Jeton CSRF invalide.');
            return;
        }

        $data = $this->app->request()->data->getData();
        $saisie = $this->lireFormulaire($data);
        $emprunts = new Emprunt($this->db);
        $errors = $this->valider($saisie, $emprunts);

        if ($errors !== []) {
            $this->afficherFormulaire(null, $saisie, $errors, $emprunts->clients(), $emprunts->livresDisponibles());
            return;
        }

        $id = null;
        try {
            $id = $emprunts->creer(
                (int) $saisie['client_id'],
                $saisie['books'],
                $saisie['loan_date'],
                $saisie['due_date']
            );
        } catch (DomainException $erreur) {
            $this->afficherFormulaire(
                null,
                $saisie,
                ['form' => $erreur->getMessage()],
                $emprunts->clients(),
                $emprunts->livresDisponibles()
            );
            return;
        }

        $this->session->set('flash', ['kind' => 'success', 'text' => 'Emprunt enregistré.']);
        $this->app->redirect('/emprunts/' . $id);
    }

    public function show(string $id): void
    {
        $emprunts = new Emprunt($this->db);
        $emprunt = $emprunts->findDetail((int) $id);
        if ($emprunt === null) {
            $this->introuvable();
            return;
        }

        $nom = trim((string) ($emprunt['prenom'] ?? '') . ' ' . (string) ($emprunt['nom'] ?? ''));
        $retourne = $emprunt['date_retour'] !== null;
        $dateRetourMax = (string) ($emprunt['date_retour_max'] ?? '');
        $this->app->render('emprunts/show', [
            'loan' => [
                'id' => (int) $emprunt['id'],
                'client_id' => $emprunt['id_client'] === null ? null : (int) $emprunt['id_client'],
                'member' => $nom === '' ? 'Adhérent supprimé' : $nom,
                'date' => self::formatDate($emprunt['date_creation']),
                'due' => self::formatDate($dateRetourMax),
                'returned_at' => self::formatDate($emprunt['date_retour']),
                'returned' => $retourne,
                'late' => !$retourne && $dateRetourMax !== '' && substr($dateRetourMax, 0, 10) < date('Y-m-d'),
            ],
            'books' => $emprunts->livresPourEmprunt((int) $id),
            'flash' => $this->lireMessage(),
            'csrf_token' => $this->csrfToken(),
        ]);
    }

    public function edit(string $id): void
    {
        $emprunts = new Emprunt($this->db);
        $emprunt = $emprunts->findDetail((int) $id);
        if ($emprunt === null) {
            $this->introuvable();
            return;
        }
        if ($emprunt['date_retour'] !== null) {
            $this->ecrireMessage('error', 'Un emprunt déjà retourné ne peut plus être modifié.');
            $this->app->redirect('/emprunts/' . (int) $id);
            return;
        }

        $old = [
            'client_id' => (string) $emprunt['id_client'],
            'loan_date' => substr((string) $emprunt['date_creation'], 0, 10),
            'due_date' => substr((string) $emprunt['date_retour_max'], 0, 10),
            'books' => array_column($emprunts->livresPourEmprunt((int) $id), 'id'),
        ];
        $this->afficherFormulaire(
            ['id' => (int) $id],
            $old,
            [],
            $emprunts->clients(),
            $emprunts->livresDisponibles((int) $id)
        );
    }

    public function update(string $id): void
    {
        if (!$this->hasValidCsrfToken()) {
            $this->app->halt(403, 'Jeton CSRF invalide.');
            return;
        }

        $emprunts = new Emprunt($this->db);
        $emprunt = $emprunts->findDetail((int) $id);
        if ($emprunt === null) {
            $this->introuvable();
            return;
        }
        if ($emprunt['date_retour'] !== null) {
            $this->ecrireMessage('error', 'Un emprunt déjà retourné ne peut plus être modifié.');
            $this->app->redirect('/emprunts/' . (int) $id);
            return;
        }

        $saisie = $this->lireFormulaire($this->app->request()->data->getData());
        $errors = $this->valider($saisie, $emprunts);
        if ($errors !== []) {
            $this->afficherFormulaire(
                ['id' => (int) $id],
                $saisie,
                $errors,
                $emprunts->clients(),
                $emprunts->livresDisponibles((int) $id)
            );
            return;
        }

        try {
            $emprunts->modifier(
                (int) $id,
                (int) $saisie['client_id'],
                $saisie['books'],
                $saisie['loan_date'],
                $saisie['due_date']
            );
        } catch (DomainException $erreur) {
            $this->afficherFormulaire(
                ['id' => (int) $id],
                $saisie,
                ['form' => $erreur->getMessage()],
                $emprunts->clients(),
                $emprunts->livresDisponibles((int) $id)
            );
            return;
        }

        $this->ecrireMessage('success', 'Emprunt modifié.');
        $this->app->redirect('/emprunts/' . (int) $id);
    }

    public function delete(string $id): void
    {
        if (!$this->hasValidCsrfToken()) {
            $this->app->halt(403, 'Jeton CSRF invalide.');
            return;
        }

        $emprunts = new Emprunt($this->db);
        if (!$emprunts->supprimer((int) $id)) {
            $this->introuvable();
            return;
        }

        $this->ecrireMessage('success', 'Emprunt supprimé.');
        $this->app->redirect('/emprunts');
    }

    public function retourner(string $id): void
    {
        if (!$this->hasValidCsrfToken()) {
            $this->app->halt(403, 'Jeton CSRF invalide.');
            return;
        }

        $emprunts = new Emprunt($this->db);
        if ($emprunts->findDetail((int) $id) === null) {
            $this->introuvable();
            return;
        }

        if (!$emprunts->retourner((int) $id)) {
            $this->ecrireMessage('error', 'Cet emprunt a déjà été retourné.');
        } else {
            $this->ecrireMessage('success', 'Retour enregistré.');
        }
        $this->app->redirect('/emprunts/' . (int) $id);
    }

    /**
     * @param array<string, mixed> $data
     * @return array{client_id: string, loan_date: string, due_date: string, books: list<int>}
     */
    private function lireFormulaire(array $data): array
    {
        $books = [];
        $submittedBooks = $data['books'] ?? [];
        if (is_array($submittedBooks)) {
            foreach ($submittedBooks as $bookId) {
                $bookId = trim((string) $bookId);
                if (ctype_digit($bookId) && (int) $bookId > 0 && !in_array((int) $bookId, $books, true)) {
                    $books[] = (int) $bookId;
                }
            }
        }

        return [
            'client_id' => trim((string) ($data['client_id'] ?? '')),
            'loan_date' => trim((string) ($data['loan_date'] ?? '')),
            'due_date' => trim((string) ($data['due_date'] ?? '')),
            'books' => $books,
        ];
    }

    /**
     * @param array{client_id: string, loan_date: string, due_date: string, books: list<int>} $saisie
     * @return array<string, string>
     */
    private function valider(array $saisie, Emprunt $emprunts): array
    {
        $errors = [];

        if (!ctype_digit($saisie['client_id']) || (int) $saisie['client_id'] < 1) {
            $errors['client_id'] = 'Sélectionnez un adhérent.';
        } elseif (!$emprunts->clientExiste((int) $saisie['client_id'])) {
            $errors['client_id'] = "L'adhérent sélectionné n'existe pas.";
        }

        if (count($saisie['books']) < 1 || count($saisie['books']) > Emprunt::MAX_LIVRES) {
            $errors['books'] = 'Sélectionnez de 1 à ' . Emprunt::MAX_LIVRES . ' livres.';
        }

        $dateEmprunt = $this->dateValide($saisie['loan_date']);
        if ($dateEmprunt === null) {
            $errors['loan_date'] = "Date d'emprunt invalide.";
        }

        $dateRetour = $this->dateValide($saisie['due_date']);
        if ($dateRetour === null) {
            $errors['due_date'] = 'Date de retour invalide.';
        } elseif ($dateEmprunt !== null && $dateRetour <= $dateEmprunt) {
            $errors['due_date'] = 'La date de retour doit être postérieure à la date d’emprunt.';
        }

        return $errors;
    }

    private function dateValide(string $value): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value ? $date : null;
    }

    /**
     * @param array{id: int}|null $loan
     * @param array{client_id: string, loan_date: string, due_date: string, books: list<int>} $saisie
     * @param array<string, string> $errors
     * @param list<array{id: int, nom: string, prenom: string, emprunts: int}> $clients
     * @param list<array{id: int, titre: string, auteur: string, disponible: int}> $livres
     */
    private function afficherFormulaire(?array $loan, array $saisie, array $errors, array $clients, array $livres): void
    {
        $this->app->render('emprunts/new', [
            'loan' => $loan,
            'clients' => $clients,
            'books' => $livres,
            'old' => $saisie,
            'errors' => $errors,
            'csrf_token' => $this->csrfToken(),
            'max_books' => Emprunt::MAX_LIVRES,
            'flash' => $this->lireMessage(),
        ]);
    }

    private function introuvable(): void
    {
        $this->app->response()->status(404);
        $this->app->render('emprunts/404', [
            'message' => "Cet emprunt n'existe pas ou a été supprimé.",
            'active' => 'emprunts',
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

    /**
     * @param mixed $value
     */
    private static function formatDate($value): string
    {
        if (!is_string($value) || $value === '') {
            return '';
        }

        try {
            return (new DateTimeImmutable($value))->format('d/m/Y');
        } catch (\Exception $erreur) {
            return '';
        }
    }

    private function csrfToken(): string
    {
        $token = $this->session->get('csrf_token');
        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            $this->session->set('csrf_token', $token);
        }

        return $token;
    }

    private function hasValidCsrfToken(): bool
    {
        $submittedToken = $this->app->request()->data->csrf_token ?? '';
        $sessionToken = $this->session->get('csrf_token');

        return is_string($submittedToken)
            && is_string($sessionToken)
            && $sessionToken !== ''
            && hash_equals($sessionToken, $submittedToken);
    }
}
