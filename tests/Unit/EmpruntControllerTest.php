<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\EmpruntController;
use flight\database\SimplePdo;
use flight\Engine;
use flight\net\Request;
use flight\net\Response;
use flight\Session;
use PDO;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class EmpruntControllerTest extends TestCase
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

    /** @var list<array{0: int, 1: string}> */
    private $halts = [];

    protected function setUp(): void
    {
        $this->db = new SimplePdo('sqlite::memory:');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->exec((string) file_get_contents(__DIR__ . '/../../migrations/20261207220000_tables.sql'));
        $this->db->exec((string) file_get_contents(__DIR__ . '/../../migrations/20261209090000_client_emprunt_telephone.sql'));
        $this->db->exec("INSERT INTO personne (nom, prenom, email) VALUES ('Rakoto', 'Jean', 'jean@example.test')");
        $this->db->exec("INSERT INTO client (id_personne) VALUES (1)");
        $this->db->exec("INSERT INTO livre (titre, auteur, quantite) VALUES ('Dune', 'Frank Herbert', 2)");

        $this->sessionData = ['csrf_token' => 'valid-token'];
        $this->rendered = [];
        $this->redirects = [];
        $this->halts = [];
        $this->request = new Request();
        $this->response = new Response();
    }

    /**
     * @param array<string, mixed> $post
     * @param array<string, mixed> $get
     */
    private function controller(array $post = [], array $get = []): EmpruntController
    {
        $this->request->data->setData($post);
        $this->request->query->setData($get);

        /** @var Engine&MockObject $app */
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['render', 'redirect', 'request', 'halt', 'response'])
            ->getMock();
        $app->method('request')->willReturn($this->request);
        $app->method('response')->willReturn($this->response);
        $app->method('render')->willReturnCallback(function (string $template, array $data = []): void {
            $this->rendered[] = [$template, $data];
        });
        $app->method('redirect')->willReturnCallback(function (string $url): void {
            $this->redirects[] = $url;
        });
        $app->method('halt')->willReturnCallback(function (int $status, string $message): void {
            $this->halts[] = [$status, $message];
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

        return new EmpruntController($app, $this->db, $session);
    }

    public function testCreateLoadsRealClientAndAvailableBooks(): void
    {
        $this->controller([], ['adherent' => '1'])->create();

        self::assertSame('emprunts/new', $this->rendered[0][0]);
        self::assertSame('1', $this->rendered[0][1]['old']['client_id']);
        self::assertSame('Dune', $this->rendered[0][1]['books'][0]['titre']);
        self::assertSame('valid-token', $this->rendered[0][1]['csrf_token']);
    }

    public function testStoreCreatesLoanAndRedirectsToMember(): void
    {
        $this->controller([
            'csrf_token' => 'valid-token',
            'client_id' => '1',
            'loan_date' => '2026-12-15',
            'due_date' => '2026-12-29',
            'books' => ['1'],
        ])->store();

        self::assertSame(['/emprunts/1'], $this->redirects);
        self::assertSame('Emprunt enregistré.', $this->sessionData['flash']['text']);
        $stmt = $this->db->query('SELECT COUNT(*) FROM emprunt_details');
        self::assertNotFalse($stmt);
        self::assertSame(1, (int) $stmt->fetchColumn());
    }

    public function testStoreRejectsInvalidCsrfToken(): void
    {
        $this->controller(['csrf_token' => 'bad-token'])->store();

        self::assertSame([[403, 'Jeton CSRF invalide.']], $this->halts);
        $stmt = $this->db->query('SELECT COUNT(*) FROM emprunt');
        self::assertNotFalse($stmt);
        self::assertSame(0, (int) $stmt->fetchColumn());
    }

    public function testStoreShowsValidationErrorsWithoutCreatingLoan(): void
    {
        $this->controller([
            'csrf_token' => 'valid-token',
            'client_id' => '1',
            'loan_date' => '2026-12-15',
            'due_date' => '2026-12-15',
            'books' => [],
        ])->store();

        self::assertSame([], $this->redirects);
        self::assertSame('emprunts/new', $this->rendered[0][0]);
        self::assertArrayHasKey('books', $this->rendered[0][1]['errors']);
        self::assertArrayHasKey('due_date', $this->rendered[0][1]['errors']);
        $stmt = $this->db->query('SELECT COUNT(*) FROM emprunt');
        self::assertNotFalse($stmt);
        self::assertSame(0, (int) $stmt->fetchColumn());
    }

    public function testIndexListsDatabaseLoansAndUsesPagination(): void
    {
        $today = date('Y-m-d');
        $due = date('Y-m-d', strtotime('+14 days'));
        $stmt = $this->db->prepare('INSERT INTO emprunt (id_client, date_creation, date_retour_max) VALUES (1, :today, :due)');
        $stmt->execute([':today' => $today, ':due' => $due]);
        $id = (int) $this->db->lastInsertId();
        $this->db->exec("INSERT INTO emprunt_details (id_emprunt, id_livre) VALUES ($id, 1)");

        $this->controller([], ['q' => 'Dune', 'status' => 'running'])->index();

        self::assertSame('emprunts/index', $this->rendered[0][0]);
        self::assertSame('Dune', $this->rendered[0][1]['loans'][0]['books']);
        self::assertSame('Jean Rakoto', $this->rendered[0][1]['loans'][0]['member']);
        self::assertSame(1, $this->rendered[0][1]['pagination']['total']);
    }

    public function testIndexPaginatesLoansAndRetainsFilters(): void
    {
        $today = date('Y-m-d');
        $due = date('Y-m-d', strtotime('+14 days'));
        $stmt = $this->db->prepare('INSERT INTO emprunt (id_client, date_creation, date_retour_max) VALUES (1, :today, :due)');
        for ($i = 0; $i < 11; $i++) {
            $stmt->execute([':today' => $today, ':due' => $due]);
        }

        $this->controller([], ['page' => '2', 'status' => 'running'])->index();

        self::assertSame(11, $this->rendered[0][1]['pagination']['total']);
        self::assertSame(2, $this->rendered[0][1]['pagination']['current']);
        self::assertCount(1, $this->rendered[0][1]['loans']);
        self::assertSame('running', $this->rendered[0][1]['filters']['status']);
        self::assertSame('running', $this->rendered[0][1]['pagination']['query']['status']);
    }

    public function testShowUnknownLoanRenders404(): void
    {
        $this->controller()->show('999');

        self::assertSame(404, $this->response->status());
        self::assertSame('emprunts/404', $this->rendered[0][0]);
    }

    public function testShowRendersLoanDetailsAndBooks(): void
    {
        $this->db->exec("INSERT INTO emprunt (id_client, date_creation, date_retour_max) VALUES (1, '2026-12-01', '2026-12-29')");
        $id = (int) $this->db->lastInsertId();
        $this->db->exec("INSERT INTO emprunt_details (id_emprunt, id_livre) VALUES ($id, 1)");

        $this->controller()->show((string) $id);

        self::assertSame('emprunts/show', $this->rendered[0][0]);
        self::assertSame('Jean Rakoto', $this->rendered[0][1]['loan']['member']);
        self::assertSame('Dune', $this->rendered[0][1]['books'][0]['titre']);
    }

    public function testEditAndUpdateLoan(): void
    {
        $this->db->exec("INSERT INTO emprunt (id_client, date_creation, date_retour_max) VALUES (1, '2026-12-01', '2026-12-29')");
        $id = (int) $this->db->lastInsertId();
        $this->db->exec("INSERT INTO emprunt_details (id_emprunt, id_livre) VALUES ($id, 1)");

        $this->controller()->edit((string) $id);

        self::assertSame((string) $id, $this->rendered[0][1]['old']['client_id']);
        self::assertSame([1], $this->rendered[0][1]['old']['books']);

        $this->controller([
            'csrf_token' => 'valid-token',
            'client_id' => '1',
            'loan_date' => '2026-12-02',
            'due_date' => '2026-12-30',
            'books' => ['1'],
        ])->update((string) $id);

        self::assertSame(['/emprunts/' . $id], $this->redirects);
        $stmt = $this->db->prepare('SELECT date_creation, date_retour_max FROM emprunt WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        self::assertSame('2026-12-02', $row['date_creation']);
        self::assertSame('2026-12-30', $row['date_retour_max']);
    }

    public function testReturnAndDeleteLoan(): void
    {
        $this->db->exec("INSERT INTO emprunt (id_client, date_creation, date_retour_max) VALUES (1, '2026-12-01', '2026-12-29')");
        $id = (int) $this->db->lastInsertId();
        $this->db->exec("INSERT INTO emprunt_details (id_emprunt, id_livre) VALUES ($id, 1)");

        $this->controller(['csrf_token' => 'valid-token'])->retourner((string) $id);
        self::assertSame(['/emprunts/' . $id], $this->redirects);
        $stmt = $this->db->query('SELECT date_retour FROM emprunt WHERE id = ' . $id);
        self::assertNotFalse($stmt);
        self::assertNotFalse($stmt->fetchColumn());

        $this->controller(['csrf_token' => 'valid-token'])->delete((string) $id);
        self::assertSame(['/emprunts/' . $id, '/emprunts'], $this->redirects);
        $stmt = $this->db->query('SELECT COUNT(*) FROM emprunt_details');
        self::assertNotFalse($stmt);
        self::assertSame(0, (int) $stmt->fetchColumn());
        $stmt = $this->db->query('SELECT COUNT(*) FROM emprunt');
        self::assertNotFalse($stmt);
        self::assertSame(0, (int) $stmt->fetchColumn());
    }
}
