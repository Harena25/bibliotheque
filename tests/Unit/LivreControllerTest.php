<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\LivreController;
use App\Model\Livre;
use flight\database\SimplePdo;
use flight\Engine;
use flight\net\Request;
use flight\net\Response;
use flight\Session;
use PDO;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class LivreControllerTest extends TestCase
{
    /** @var SimplePdo */
    private $db;

    /** @var array<string, mixed> */
    private $sessionData = [];

    /** @var Request */
    private $request;

    /** @var Response */
    private $response;

    /** @var list<array{0: string, 1: array<string, mixed>}> */
    private $rendered = [];

    /** @var list<string> */
    private $redirects = [];

    protected function setUp(): void
    {
        $this->db = new SimplePdo('sqlite::memory:');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->exec((string) file_get_contents(__DIR__ . '/../../migrations/20261207220000_tables.sql'));
        $this->db->exec((string) file_get_contents(__DIR__ . '/../../migrations/20261209090000_client_emprunt_telephone.sql'));
        $this->db->exec("INSERT INTO categorie (id, nom) VALUES (1, 'Informatique'), (2, 'Roman')");

        $this->sessionData = [];
        $this->rendered = [];
        $this->redirects = [];
        $this->request = new Request();
        $this->response = new Response();
    }

    /**
     * @param array<string, mixed> $post
     * @param array<string, mixed> $get
     */
    private function controller(array $post = [], array $get = []): LivreController
    {
        $this->request->data->setData($post);
        $this->request->query->setData($get);

        /** @var Engine&MockObject $app */
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['render', 'redirect', 'request', 'response'])
            ->getMock();
        $app->method('request')->willReturn($this->request);
        $app->method('response')->willReturn($this->response);
        $app->method('render')->willReturnCallback(function (string $template, array $data = []): void {
            $this->rendered[] = [$template, $data];
        });
        $app->method('redirect')->willReturnCallback(function (string $url): void {
            $this->redirects[] = $url;
        });

        /** @var Session&MockObject $session */
        $session = $this->getMockBuilder(Session::class)->disableOriginalConstructor()->getMock();
        $session->method('set')->willReturnCallback(function (string $key, $value) use ($session) {
            $this->sessionData[$key] = $value;
            return $session;
        });
        $session->method('get')->willReturnCallback(function (string $key, $default = null) {
            return $this->sessionData[$key] ?? $default;
        });
        $session->method('delete')->willReturnCallback(function (string $key) use ($session) {
            unset($this->sessionData[$key]);
            return $session;
        });

        return new LivreController($app, $this->db, $session);
    }

    private function createBook(string $titre = 'Clean Code', string $auteur = 'Robert Martin', int $quantite = 3): int
    {
        return (new Livre($this->db))->creer($titre, $auteur, $quantite, '2008-08-01', [1]);
    }

    private function borrow(int $livre, bool $rendu): void
    {
        $this->db->exec("INSERT INTO emprunt (date_creation, date_retour_max, date_retour) VALUES ('2026-12-01', '2026-12-15', " . ($rendu ? "'2026-12-05'" : 'NULL') . ')');
        $emprunt = (int) $this->db->lastInsertId();
        $this->db->exec("INSERT INTO emprunt_details (id_emprunt, id_livre) VALUES ($emprunt, $livre)");
    }

    public function testCreateRendersEmptyForm(): void
    {
        $this->controller()->create();

        self::assertSame('livres/form', $this->rendered[0][0]);
        self::assertNull($this->rendered[0][1]['book']);
        self::assertCount(2, $this->rendered[0][1]['categories']);
    }

    public function testStoreCreatesBookWithCategories(): void
    {
        $this->controller([
            'title' => ' Dune ',
            'author' => 'Frank Herbert',
            'quantity' => '4',
            'published' => '1965-08-01',
            'categories' => ['1', '2', '2'],
        ])->store();

        $livres = new Livre($this->db);
        $livre = $livres->findDetail(1);
        self::assertNotNull($livre);
        self::assertSame('Dune', $livre['titre']);
        self::assertSame(4, (int) $livre['quantite']);
        self::assertSame([1, 2], $livres->idsCategories(1));
        self::assertSame(['/livres/1'], $this->redirects);
        self::assertSame('success', $this->sessionData['flash']['kind']);
    }

    public function testStoreShowsErrorsAndKeepsInput(): void
    {
        $this->controller([
            'title' => '',
            'author' => 'Quelqu\'un',
            'quantity' => '-2',
            'published' => '2026-13-45',
            'categories' => ['99'],
        ])->store();

        self::assertSame([], $this->redirects);
        $errors = $this->rendered[0][1]['errors'];
        self::assertArrayHasKey('title', $errors);
        self::assertArrayHasKey('quantity', $errors);
        self::assertArrayHasKey('published', $errors);
        self::assertArrayHasKey('categories', $errors);
        self::assertArrayNotHasKey('author', $errors);
        self::assertSame("Quelqu'un", $this->rendered[0][1]['old']['author']);
        self::assertSame(0, (new Livre($this->db))->countListing());
    }

    public function testShowUnknownBookRenders404(): void
    {
        $this->controller()->show('999');

        self::assertSame(404, $this->response->status());
        self::assertSame('errors/404', $this->rendered[0][0]);
        self::assertSame('livres', $this->rendered[0][1]['active']);
    }

    public function testShowComputesAvailabilityAndLoans(): void
    {
        $id = $this->createBook('Clean Code', 'Robert Martin', 3);
        $this->borrow($id, false);
        $this->borrow($id, true);
        $this->sessionData['flash'] = ['kind' => 'success', 'text' => 'Livre créé.'];

        $this->controller()->show((string) $id);

        $data = $this->rendered[0][1];
        self::assertSame('livres/show', $this->rendered[0][0]);
        self::assertSame(3, $data['book']['copies']);
        self::assertSame(1, $data['book']['out']);
        self::assertSame(2, $data['book']['available']);
        self::assertSame('Informatique', $data['book']['category']);
        self::assertCount(1, $data['loans']);
        self::assertSame('Adhérent supprimé', $data['loans'][0]['client']);
        self::assertSame('Livre créé.', $data['flash']['text']);
        self::assertArrayNotHasKey('flash', $this->sessionData);
    }

    public function testEditPrefillsForm(): void
    {
        $id = $this->createBook();

        $this->controller()->edit((string) $id);

        $data = $this->rendered[0][1];
        self::assertSame($id, $data['book']['id']);
        self::assertSame('Clean Code', $data['old']['title']);
        self::assertSame('3', $data['old']['quantity']);
        self::assertSame('2008-08-01', $data['old']['published']);
        self::assertSame(['1'], $data['old']['categories']);
    }

    public function testUpdateChangesBookAndCategories(): void
    {
        $id = $this->createBook();

        $this->controller([
            'title' => 'Clean Architecture',
            'author' => 'Robert Martin',
            'quantity' => '6',
            'published' => '',
            'categories' => ['2'],
        ])->update((string) $id);

        $livres = new Livre($this->db);
        $livre = $livres->findDetail($id);
        self::assertNotNull($livre);
        self::assertSame('Clean Architecture', $livre['titre']);
        self::assertSame(6, (int) $livre['quantite']);
        self::assertNull($livre['date_publication']);
        self::assertSame([2], $livres->idsCategories($id));
        self::assertSame(['/livres/' . $id], $this->redirects);
    }

    public function testUpdateRejectsQuantityBelowBooksOut(): void
    {
        $id = $this->createBook('Clean Code', 'Robert Martin', 3);
        $this->borrow($id, false);
        $this->borrow($id, false);

        $this->controller([
            'title' => 'Clean Code',
            'author' => 'Robert Martin',
            'quantity' => '1',
            'published' => '',
            'categories' => [],
        ])->update((string) $id);

        self::assertArrayHasKey('quantity', $this->rendered[0][1]['errors']);
        self::assertSame([], $this->redirects);
        $livre = (new Livre($this->db))->findDetail($id);
        self::assertNotNull($livre);
        self::assertSame(3, (int) $livre['quantite']);
    }

    public function testDeleteRemovesBookAndItsCategories(): void
    {
        $id = $this->createBook();

        $this->controller()->delete((string) $id);

        $livres = new Livre($this->db);
        self::assertNull($livres->findDetail($id));
        self::assertSame([], $livres->idsCategories($id));
        self::assertSame(['/livres'], $this->redirects);
    }

    public function testDeleteIsBlockedWhenBookHasLoans(): void
    {
        $id = $this->createBook();
        $this->borrow($id, true);

        $this->controller()->delete((string) $id);

        self::assertNotNull((new Livre($this->db))->findDetail($id));
        self::assertSame(['/livres/' . $id], $this->redirects);
        self::assertSame('error', $this->sessionData['flash']['kind']);
    }

    public function testDeleteUnknownBookRenders404(): void
    {
        $this->controller()->delete('5');

        self::assertSame(404, $this->response->status());
        self::assertSame([], $this->redirects);
    }

    public function testIndexFiltersSortsAndPaginates(): void
    {
        $dune = (new Livre($this->db))->creer('Dune', 'Frank Herbert', 2, '', [2]);
        $this->createBook('Clean Code', 'Robert Martin', 1);
        $this->borrow($dune, false);
        $this->borrow($dune, false);

        $this->controller([], ['availability' => 'out'])->index();
        $books = $this->rendered[0][1]['books'];
        self::assertCount(1, $books);
        self::assertSame('Dune', $books[0]['title']);
        self::assertSame(0, $books[0]['available']);

        $this->controller([], ['category' => '1'])->index();
        self::assertSame('Clean Code', $this->rendered[1][1]['books'][0]['title']);
        self::assertSame(1, $this->rendered[1][1]['total']);

        $this->controller([], ['q' => 'herbert', 'sort' => '-title'])->index();
        self::assertSame('Dune', $this->rendered[2][1]['books'][0]['title']);

        $this->controller([], ['sort' => 'author'])->index();
        self::assertSame('Dune', $this->rendered[3][1]['books'][0]['title']);
        self::assertSame(2, $this->rendered[3][1]['total_titles']);
        self::assertSame(3, $this->rendered[3][1]['total_copies']);

        $this->controller([], ['category' => '999', 'availability' => 'nimporte', 'sort' => 'x; DROP'])->index();
        self::assertSame('', $this->rendered[4][1]['filters']['category']);
        self::assertSame('title', $this->rendered[4][1]['filters']['sort']);
        self::assertSame(2, $this->rendered[4][1]['total']);
    }
}
