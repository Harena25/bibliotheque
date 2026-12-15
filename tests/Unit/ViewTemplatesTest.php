<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Utils\View;
use PHPUnit\Framework\TestCase;

/**
 * Smoke test: every page template renders (with its mock defaults) without
 * warnings/notices and produces a full HTML document.
 */
class ViewTemplatesTest extends TestCase
{
    /**
     * @return array<string, array{string, array<string, mixed>}>
     */
    public static function pages(): array
    {
        $post = new \stdClass();
        $post->id = 3;
        $post->title = 'Hello <b>';
        $post->content = 'Body';
        $post->created_at = '2026-12-08';

        return [
            'welcome' => ['welcome', ['message' => 'Hi', 'env' => 'testing', 'debug' => true]],
            'posts/index' => ['posts/index', ['posts' => [$post]]],
            'posts/index empty' => ['posts/index', ['posts' => []]],
            'posts/show' => ['posts/show', ['post' => $post]],
            'auth/login' => ['auth/login', ['error' => 'Identifiants invalides']],
            'auth/forgot' => ['auth/forgot', ['success' => 'Envoyé']],
            'auth/register' => ['auth/register', ['errors' => ['email' => 'Invalide']]],
            'home/index' => ['home/index', []],
            'dashboard/index' => ['dashboard/index', []],
            'adherents/index' => ['adherents/index', []],
            'adherents/show' => ['adherents/show', []],
            'adherents/form' => ['adherents/form', []],
            'adherents/form edit' => ['adherents/form', ['member' => ['id' => 1], 'old' => ['last_name' => 'Rakoto']]],
            'utilisateurs/index' => ['utilisateurs/index', ['liste' => []]],
            'utilisateurs/show' => ['utilisateurs/show', ['utilisateur' => ['id' => 1, 'id_personne' => 2, 'id_role' => 1]]],
            'utilisateurs/404' => ['utilisateurs/404', []],
            'utilisateurs/form' => ['utilisateurs/form', []],
            'utilisateurs/edit' => ['utilisateurs/edit', ['utilisateur' => ['id' => 1, 'id_personne' => 2, 'id_role' => 1]]],
            'utilisateurs/delete' => ['utilisateurs/delete', ['utilisateur' => ['id' => 1]]],
            'livres/index' => ['livres/index', []],
            'livres/show' => ['livres/show', []],
            'livres/form' => ['livres/form', []],
            'livres/form edit' => ['livres/form', ['book' => ['id' => 1], 'old' => ['title' => 'Dune', 'categories' => ['2']], 'categories' => [['id' => 2, 'nom' => 'Science-Fiction']], 'errors' => ['title' => 'Obligatoire']]],
            'livres/index empty' => ['livres/index', ['books' => [], 'filters' => ['q' => 'zzz']]],
            'categories/index' => ['categories/index', []],
            'emprunts/index' => ['emprunts/index', []],
            'emprunts/new' => ['emprunts/new', []],
            'emprunts/show' => ['emprunts/show', []],
            'emprunts/404' => ['emprunts/404', []],
            'catalogue/index' => ['catalogue/index', []],
            'profil/index' => ['profil/index', []],
            'admin/comptes' => ['admin/comptes', []],
            'admin/corbeille' => ['admin/corbeille', []],
            'admin/journal' => ['admin/journal', []],
            'errors/403' => ['errors/403', []],
            'errors/404' => ['errors/404', []],
        ];
    }

    /**
     * @dataProvider pages
     * @param array<string, mixed> $data
     */
    public function testPageRenders(string $template, array $data): void
    {
        $warnings = [];
        set_error_handler(static function (int $no, string $str) use (&$warnings): bool {
            $warnings[] = $str;
            return true;
        });

        try {
            $view = new View(__DIR__ . '/../../app/views', [
                'csp_nonce' => 'nonce123',
                'app_env' => 'testing',
                'base_url' => '/',
            ]);
            $html = $view->render($template, $data);
        } finally {
            restore_error_handler();
        }

        $this->assertSame([], $warnings);
        $this->assertStringContainsString('<!DOCTYPE html>', $html);
        $this->assertStringContainsString('</html>', $html);
        $this->assertStringNotContainsString('<?', $html);
    }

    public function testEscapesUserData(): void
    {
        $view = new View(__DIR__ . '/../../app/views', ['csp_nonce' => 'n', 'app_env' => 'testing', 'base_url' => '/']);
        $html = $view->render('adherents/index', [
            'members' => [['id' => 1, 'name' => '<img src=x onerror=alert(1)>', 'email' => 'a@b.c', 'phone' => '1', 'loans' => 0, 'joined' => '01/01/2025']],
        ]);

        $this->assertStringNotContainsString('<img src=x', $html);
        $this->assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;', $html);

        $html = $view->render('utilisateurs/index', [
            'liste' => [['id' => 1, 'nom' => '<img src=x>', 'date_modification' => '']],
        ]);
        $this->assertStringNotContainsString('<img src=x>', $html);
        $this->assertStringContainsString('&lt;img src=x&gt;', $html);
    }

    public function testUtilisateurFormsRenderTheirFieldsAndEscapeValues(): void
    {
        $view = new View(__DIR__ . '/../../app/views', ['csp_nonce' => 'n', 'app_env' => 'testing', 'base_url' => '/']);

        $form = $view->render('utilisateurs/form', [
            'listePersonne' => [['id' => 2, 'prenom' => '<img>', 'nom' => 'Nom']],
            'listeRole' => [['id' => 1, 'nom' => 'Gestionnaire']],
            'old' => ['id_personne' => 2, 'id_role' => 1],
            'errors' => ['id_personne' => 'Sélection invalide'],
        ]);
        $this->assertStringContainsString('name="id_personne"', $form);
        $this->assertStringContainsString('value="2" selected', $form);
        $this->assertStringContainsString('&lt;img&gt; Nom', $form);
        $this->assertStringContainsString('Sélection invalide', $form);
        $this->assertStringNotContainsString('utilisateurs/_form', $form);

        $edit = $view->render('utilisateurs/edit', [
            'utilisateur' => ['id' => 7, 'id_personne' => 2, 'id_role' => 1],
            'personnes' => [['id' => 2, 'prenom' => 'Jean', 'nom' => 'Rakoto']],
            'roles' => [['id' => 1, 'nom' => 'Gestionnaire']],
        ]);
        $this->assertStringContainsString('action="/utilisateurs/7/modifier"', $edit);
        $this->assertStringContainsString('Laissez vide pour conserver le mot de passe actuel.', $edit);
        $this->assertStringNotContainsString('required autocomplete="new-password"', $edit);
    }

    public function testUtilisateurDeleteActionsUsePostAndHaveCsrfToken(): void
    {
        $view = new View(__DIR__ . '/../../app/views', ['csp_nonce' => 'n', 'app_env' => 'testing', 'base_url' => '/']);
        $show = $view->render('utilisateurs/show', [
            'utilisateur' => ['id' => 7],
            'csrf_token' => 'test-token',
        ]);

        $this->assertStringContainsString('method="post" action="/utilisateurs/7/supprimer"', $show);
        $this->assertStringContainsString('data-confirm="Êtes-vous sûr de vouloir supprimer cet utilisateur ?"', $show);
        $this->assertStringContainsString('name="csrf_token" value="test-token"', $show);
        $this->assertStringNotContainsString('onclick=', $show);

        $index = $view->render('utilisateurs/index', [
            'liste' => [['id' => 7, 'date_modification' => '']],
            'csrf_token' => 'test-token',
        ]);

        $this->assertStringContainsString('method="post" action="/utilisateurs/7/supprimer"', $index);
        $this->assertStringContainsString('name="csrf_token" value="test-token"', $index);
    }

    public function testEmpruntFormUsesAvailableClientsAndBooksSafely(): void
    {
        $view = new View(__DIR__ . '/../../app/views', ['csp_nonce' => 'n', 'app_env' => 'testing', 'base_url' => '/']);
        $html = $view->render('emprunts/new', [
            'clients' => [['id' => 3, 'nom' => '<img>', 'prenom' => 'Jean', 'emprunts' => 1]],
            'books' => [['id' => 7, 'titre' => '<script>', 'auteur' => 'Auteur', 'disponible' => 2]],
            'old' => ['client_id' => '3', 'loan_date' => '2026-12-15', 'due_date' => '2026-12-29', 'books' => [7]],
            'csrf_token' => 'test-token',
        ]);

        $this->assertStringContainsString('name="client_id"', $html);
        $this->assertStringContainsString('name="books[]" value="7" checked', $html);
        $this->assertStringContainsString('name="csrf_token" value="test-token"', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function testEmpruntDetailHasReturnAndConfirmedDeleteActions(): void
    {
        $view = new View(__DIR__ . '/../../app/views', ['csp_nonce' => 'n', 'app_env' => 'testing', 'base_url' => '/']);
        $html = $view->render('emprunts/show', [
            'loan' => ['id' => 7, 'client_id' => 3, 'member' => 'Jean Rakoto', 'date' => '15/12/2026', 'due' => '29/12/2026', 'returned' => false, 'returned_at' => '', 'late' => false],
            'books' => [['id' => 2, 'titre' => 'Dune', 'auteur' => 'Frank Herbert']],
            'csrf_token' => 'test-token',
        ]);

        $this->assertStringContainsString('href="/emprunts/7/modifier"', $html);
        $this->assertStringContainsString('method="post" action="/emprunts/7/retour"', $html);
        $this->assertStringContainsString('method="post" action="/emprunts/7/supprimer"', $html);
        $this->assertStringContainsString('name="csrf_token" value="test-token"', $html);
        $this->assertStringContainsString('href="/livres/2"', $html);
    }

    public function testBackOfficeLayoutDependsOnRoleAndActiveMenu(): void
    {
        $view = new View(__DIR__ . '/../../app/views', ['csp_nonce' => 'n', 'app_env' => 'testing', 'base_url' => '/']);

        $staff = $view->render('livres/index', ['current_user' => ['name' => 'A', 'initials' => 'A', 'role' => 'gestionnaire']]);
        $this->assertStringContainsString('Tableau de bord', $staff);
        $this->assertStringContainsString('href="/livres" class="active"', $staff);
        $this->assertStringNotContainsString('admin/comptes', $staff);

        $user = $view->render('livres/index', ['current_user' => ['name' => 'U', 'initials' => 'U', 'role' => 'utilisateur']]);
        $this->assertStringNotContainsString('Tableau de bord', $user);
        $this->assertStringNotContainsString('Nouveau livre', $user);

        $admin = $view->render('admin/comptes', []);
        $this->assertStringContainsString('admin/comptes" class="active"', $admin);
    }

    public function testNonceIsAppliedToScript(): void
    {
        $view = new View(__DIR__ . '/../../app/views', ['csp_nonce' => 'abc', 'app_env' => 'testing', 'base_url' => '/']);
        $this->assertStringContainsString('<script nonce="abc"', $view->render('auth/login'));
    }
}
