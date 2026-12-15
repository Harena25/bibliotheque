<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Livre;
use App\Utils\Paginator;
use DateTimeImmutable;
use flight\database\SimplePdo;
use flight\Engine;
use flight\Session;

class LivreController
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
        $sort = Livre::normalizeSort((string) ($query['sort'] ?? ''));
        $availability = Livre::normalizeAvailability((string) ($query['availability'] ?? ''));
        $page = (int) ($query['page'] ?? 1);

        $livres = new Livre($this->db);

        $categories = ['' => 'Toutes'];
        $categorieValide = 0;
        $categorieDemandee = (int) ($query['category'] ?? 0);
        foreach ($livres->categories() as $categorie) {
            $categories[(int) $categorie['id']] = (string) $categorie['nom'];
            if ((int) $categorie['id'] === $categorieDemandee) {
                $categorieValide = $categorieDemandee;
            }
        }

        $total = $livres->countListing($search, $categorieValide, $availability);
        $pager = new Paginator($total, $page, self::PER_PAGE);
        $rows = $livres->listing($search, $categorieValide, $availability, $sort, $pager->limit(), $pager->offset());

        $books = [];
        foreach ($rows as $row) {
            $copies = (int) $row['quantite'];
            $books[] = [
                'id' => (int) $row['id'],
                'title' => (string) $row['titre'],
                'author' => (string) $row['auteur'],
                'category' => (string) ($row['categories'] ?? ''),
                'available' => max(0, $copies - (int) $row['sortis']),
                'copies' => $copies,
            ];
        }

        $keep = [];
        if ($search !== '') {
            $keep['q'] = $search;
        }
        if ($categorieValide > 0) {
            $keep['category'] = (string) $categorieValide;
        }
        if ($availability !== '') {
            $keep['availability'] = $availability;
        }
        if ($sort !== 'title') {
            $keep['sort'] = $sort;
        }

        $totaux = $livres->totaux();

        $this->app->render('livres/index', [
            'books' => $books,
            'total' => $total,
            'total_titles' => (int) $totaux['titres'],
            'total_copies' => (int) $totaux['exemplaires'],
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'category' => $categorieValide > 0 ? (string) $categorieValide : '',
                'availability' => $availability,
                'sort' => $sort,
            ],
            'pagination' => $pager->toArray('livres', $keep),
            'flash' => $this->lireMessage(),
        ]);
    }

    public function create(): void
    {
        $this->afficherFormulaire(null, [], [], (new Livre($this->db))->categories());
    }

    public function store(): void
    {
        $livres = new Livre($this->db);
        $categories = $livres->categories();
        $saisie = $this->lireFormulaire();
        $errors = $this->valider($saisie, $categories, 0);

        if ($errors !== []) {
            $this->afficherFormulaire(null, $saisie, $errors, $categories);
            return;
        }

        $id = $livres->creer(
            $saisie['title'],
            $saisie['author'],
            (int) $saisie['quantity'],
            $saisie['published'],
            $this->idsChoisis($saisie['categories'])
        );

        $this->ecrireMessage('success', 'Livre créé.');
        $this->app->redirect('/livres/' . $id);
    }

    public function show(string $id): void
    {
        $livres = new Livre($this->db);
        $livre = $livres->findDetail((int) $id);
        if ($livre === null) {
            $this->introuvable();
            return;
        }

        $emprunts = [];
        foreach ($livres->emprunts((int) $id) as $emprunt) {
            $nom = trim((string) $emprunt['nom'] . ' ' . (string) $emprunt['prenom']);
            $emprunts[] = [
                'number' => (int) $emprunt['id'],
                'client_id' => $emprunt['id_client'] === null ? null : (int) $emprunt['id_client'],
                'client' => $nom === '' ? 'Adhérent supprimé' : $nom,
                'date' => self::formatDate($emprunt['date_creation']),
                'due' => self::formatDate($emprunt['date_retour_max']),
            ];
        }

        $copies = (int) $livre['quantite'];
        $this->app->render('livres/show', [
            'book' => [
                'id' => (int) $livre['id'],
                'title' => (string) $livre['titre'],
                'author' => (string) $livre['auteur'],
                'category' => (string) ($livre['categories'] ?? ''),
                'published' => self::formatDate($livre['date_publication']),
                'copies' => $copies,
                'out' => (int) $livre['sortis'],
                'available' => max(0, $copies - (int) $livre['sortis']),
                'added' => self::formatDate($livre['date_creation']),
            ],
            'loans' => $emprunts,
            'flash' => $this->lireMessage(),
        ]);
    }

    public function edit(string $id): void
    {
        $livres = new Livre($this->db);
        $livre = $livres->findDetail((int) $id);
        if ($livre === null) {
            $this->introuvable();
            return;
        }

        $saisie = [
            'title' => (string) $livre['titre'],
            'author' => (string) $livre['auteur'],
            'quantity' => (string) $livre['quantite'],
            'published' => (string) ($livre['date_publication'] ?? ''),
            'categories' => array_map('strval', $livres->idsCategories((int) $id)),
        ];

        $this->afficherFormulaire((int) $livre['id'], $saisie, [], $livres->categories());
    }

    public function update(string $id): void
    {
        $livres = new Livre($this->db);
        $livre = $livres->findDetail((int) $id);
        if ($livre === null) {
            $this->introuvable();
            return;
        }

        $categories = $livres->categories();
        $saisie = $this->lireFormulaire();
        $errors = $this->valider($saisie, $categories, (int) $livre['sortis']);

        if ($errors !== []) {
            $this->afficherFormulaire((int) $livre['id'], $saisie, $errors, $categories);
            return;
        }

        $livres->modifier(
            (int) $id,
            $saisie['title'],
            $saisie['author'],
            (int) $saisie['quantity'],
            $saisie['published'],
            $this->idsChoisis($saisie['categories'])
        );

        $this->ecrireMessage('success', 'Livre modifié.');
        $this->app->redirect('/livres/' . (int) $id);
    }

    public function delete(string $id): void
    {
        $livres = new Livre($this->db);
        if ($livres->findDetail((int) $id) === null) {
            $this->introuvable();
            return;
        }

        if (!$livres->supprimer((int) $id)) {
            $this->ecrireMessage('error', 'Suppression impossible : ce livre apparaît dans des emprunts.');
            $this->app->redirect('/livres/' . (int) $id);
            return;
        }

        $this->ecrireMessage('success', 'Livre supprimé.');
        $this->app->redirect('/livres');
    }

    /**
     * @param array<string, mixed>              $saisie
     * @param array<string, string>             $errors
     * @param list<array<string, mixed>>        $categories
     */
    private function afficherFormulaire(?int $id, array $saisie, array $errors, array $categories): void
    {
        $this->app->render('livres/form', [
            'book' => $id === null ? null : ['id' => $id],
            'old' => $saisie,
            'errors' => $errors,
            'categories' => $categories,
        ]);
    }

    /**
     * @return array{title: string, author: string, quantity: string, published: string, categories: list<string>}
     */
    private function lireFormulaire(): array
    {
        $data = $this->app->request()->data;

        $choisies = [];
        $brut = $data['categories'] ?? [];
        if (is_array($brut)) {
            foreach ($brut as $valeur) {
                $choisies[] = trim((string) $valeur);
            }
        }

        return [
            'title' => trim((string) ($data['title'] ?? '')),
            'author' => trim((string) ($data['author'] ?? '')),
            'quantity' => trim((string) ($data['quantity'] ?? '')),
            'published' => trim((string) ($data['published'] ?? '')),
            'categories' => $choisies,
        ];
    }

    /**
     * @param array{title: string, author: string, quantity: string, published: string, categories: list<string>} $saisie
     * @param list<array<string, mixed>> $categories
     * @return array<string, string>
     */
    private function valider(array $saisie, array $categories, int $sortis): array
    {
        $errors = [];

        if ($saisie['title'] === '') {
            $errors['title'] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($saisie['title']) > 200) {
            $errors['title'] = 'Le titre ne doit pas dépasser 200 caractères.';
        }

        if ($saisie['author'] === '') {
            $errors['author'] = "L'auteur est obligatoire.";
        } elseif (mb_strlen($saisie['author']) > 150) {
            $errors['author'] = "L'auteur ne doit pas dépasser 150 caractères.";
        }

        if ($saisie['quantity'] === '') {
            $errors['quantity'] = 'Le nombre d\'exemplaires est obligatoire.';
        } elseif (!ctype_digit($saisie['quantity']) || strlen($saisie['quantity']) > 4) {
            $errors['quantity'] = 'Saisissez un nombre entier entre 0 et 9999.';
        } elseif ((int) $saisie['quantity'] < $sortis) {
            $errors['quantity'] = 'Il ne peut pas y avoir moins d\'exemplaires que ceux actuellement sortis (' . $sortis . ').';
        }

        if ($saisie['published'] !== '') {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $saisie['published']);
            if ($date === false || $date->format('Y-m-d') !== $saisie['published']) {
                $errors['published'] = 'Date de publication invalide.';
            }
        }

        $connues = [];
        foreach ($categories as $categorie) {
            $connues[] = (string) $categorie['id'];
        }
        foreach ($saisie['categories'] as $choisie) {
            if (!in_array($choisie, $connues, true)) {
                $errors['categories'] = 'Catégorie invalide.';
                break;
            }
        }

        return $errors;
    }

    /**
     * @param list<string> $choisies
     * @return list<int>
     */
    private function idsChoisis(array $choisies): array
    {
        $ids = [];
        foreach ($choisies as $choisie) {
            $id = (int) $choisie;
            if (!in_array($id, $ids, true)) {
                $ids[] = $id;
            }
        }

        return $ids;
    }

    private function introuvable(): void
    {
        $this->app->response()->status(404);
        $this->app->render('errors/404', [
            'message' => "Ce livre n'existe pas ou a été supprimé.",
            'active' => 'livres',
            'back_label' => 'Retour à la liste des livres',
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
