<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\AdherentController;
use App\Model\Client;
use flight\database\SimplePdo;
use flight\Engine;
use flight\net\Request;
use flight\net\Response;
use flight\Session;
use PDO;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class AdherentControllerTest extends TestCase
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

        $this->sessionData = [];
        $this->rendered = [];
        $this->redirects = [];
        $this->request = new Request();
        $this->response = new Response();
    }

    /**
     * @param array<string, string> $post
     */
    private function controller(array $post = []): AdherentController
    {
        $this->request->data->setData($post);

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

        return new AdherentController($app, $this->db, $session);
    }

    private function createClient(string $nom = 'Rakoto', string $prenom = 'Jean', string $email = 'jean@mail.mg'): int
    {
        return (new Client($this->db))->creer($nom, $prenom, $email, '034 12 345 67');
    }

    public function testCreateRendersEmptyForm(): void
    {
        $this->controller()->create();

        self::assertSame('adherents/form', $this->rendered[0][0]);
        self::assertNull($this->rendered[0][1]['member']);
        self::assertSame([], $this->rendered[0][1]['errors']);
    }

    public function testStoreCreatesClientAndRedirectsToDetail(): void
    {
        $this->controller([
            'last_name' => ' Rakoto ',
            'first_name' => 'Jean',
            'email' => 'jean@mail.mg',
            'phone' => '034 12 345 67',
        ])->store();

        $client = (new Client($this->db))->findDetail(1);
        self::assertNotNull($client);
        self::assertSame('Rakoto', $client['nom']);
        self::assertSame('jean@mail.mg', $client['email']);
        self::assertSame(['/adherents/1'], $this->redirects);
        self::assertSame('success', $this->sessionData['flash']['kind']);
    }

    public function testStoreShowsErrorsAndKeepsInput(): void
    {
        $this->controller([
            'last_name' => '',
            'first_name' => 'Jean',
            'email' => 'pas-un-email',
            'phone' => 'abc',
        ])->store();

        self::assertSame([], $this->redirects);
        self::assertSame('adherents/form', $this->rendered[0][0]);
        $errors = $this->rendered[0][1]['errors'];
        self::assertArrayHasKey('last_name', $errors);
        self::assertArrayHasKey('email', $errors);
        self::assertArrayHasKey('phone', $errors);
        self::assertArrayNotHasKey('first_name', $errors);
        self::assertSame('Jean', $this->rendered[0][1]['old']['first_name']);
        self::assertSame(0, (new Client($this->db))->countListing());
    }

    public function testStoreRejectsDuplicateEmail(): void
    {
        $this->createClient();

        $this->controller([
            'last_name' => 'Autre',
            'first_name' => 'Personne',
            'email' => 'JEAN@mail.mg',
            'phone' => '',
        ])->store();

        self::assertArrayHasKey('email', $this->rendered[0][1]['errors']);
        self::assertSame(1, (new Client($this->db))->countListing());
    }

    public function testShowUnknownClientRenders404(): void
    {
        $this->controller()->show('999');

        self::assertSame(404, $this->response->status());
        self::assertSame('errors/404', $this->rendered[0][0]);
    }

    public function testShowRendersClientAndFlashIsConsumed(): void
    {
        $id = $this->createClient();
        $this->sessionData['flash'] = ['kind' => 'success', 'text' => 'Adhérent créé.'];

        $this->controller()->show((string) $id);

        self::assertSame('adherents/show', $this->rendered[0][0]);
        $data = $this->rendered[0][1];
        self::assertSame('Rakoto Jean', $data['member']['name']);
        self::assertSame('Adhérent créé.', $data['flash']['text']);
        self::assertArrayNotHasKey('flash', $this->sessionData);
    }

    public function testEditPrefillsForm(): void
    {
        $id = $this->createClient();

        $this->controller()->edit((string) $id);

        $data = $this->rendered[0][1];
        self::assertSame($id, $data['member']['id']);
        self::assertSame('Rakoto', $data['old']['last_name']);
        self::assertSame('034 12 345 67', $data['old']['phone']);
    }

    public function testEditUnknownClientRenders404(): void
    {
        $this->controller()->edit('42');

        self::assertSame(404, $this->response->status());
    }

    public function testUpdateChangesClient(): void
    {
        $id = $this->createClient();

        $this->controller([
            'last_name' => 'Randria',
            'first_name' => 'Paul',
            'email' => 'jean@mail.mg',
            'phone' => '',
        ])->update((string) $id);

        $client = (new Client($this->db))->findDetail($id);
        self::assertNotNull($client);
        self::assertSame('Randria', $client['nom']);
        self::assertSame('Paul', $client['prenom']);
        self::assertNull($client['telephone']);
        self::assertSame(['/adherents/' . $id], $this->redirects);
    }

    public function testUpdateKeepsOwnEmailButRejectsAnotherClientsEmail(): void
    {
        $first = $this->createClient();
        $this->createClient('Autre', 'Nom', 'autre@mail.mg');

        $this->controller([
            'last_name' => 'Rakoto',
            'first_name' => 'Jean',
            'email' => 'autre@mail.mg',
            'phone' => '',
        ])->update((string) $first);

        self::assertArrayHasKey('email', $this->rendered[0][1]['errors']);
        self::assertSame([], $this->redirects);
    }

    public function testDeleteRemovesClient(): void
    {
        $id = $this->createClient();

        $this->controller()->delete((string) $id);

        self::assertNull((new Client($this->db))->findDetail($id));
        self::assertSame(['/adherents'], $this->redirects);
        self::assertSame('success', $this->sessionData['flash']['kind']);
    }

    public function testDeleteIsBlockedWhenLoanInProgress(): void
    {
        $id = $this->createClient();
        $this->db->exec("INSERT INTO emprunt (id_client, date_creation, date_retour_max) VALUES ($id, '2026-12-01', '2026-12-15')");

        $this->controller()->delete((string) $id);

        self::assertNotNull((new Client($this->db))->findDetail($id));
        self::assertSame(['/adherents/' . $id], $this->redirects);
        self::assertSame('error', $this->sessionData['flash']['kind']);
    }

    public function testDeleteKeepsReturnedLoansWithoutClient(): void
    {
        $id = $this->createClient();
        $this->db->exec("INSERT INTO emprunt (id, id_client, date_creation, date_retour_max, date_retour) VALUES (7, $id, '2026-11-01', '2026-11-15', '2026-11-10')");

        $this->controller()->delete((string) $id);

        self::assertNull((new Client($this->db))->findDetail($id));
        $orphans = $this->db->fetchColumn('SELECT COUNT(*) FROM emprunt WHERE id = 7 AND id_client IS NULL');
        self::assertSame(1, (int) $orphans[0]);
    }

    public function testDeleteUnknownClientRenders404(): void
    {
        $this->controller()->delete('5');

        self::assertSame(404, $this->response->status());
        self::assertSame([], $this->redirects);
    }

    public function testListingSearchAndStatusFilters(): void
    {
        $this->createClient('Rakoto', 'Jean', 'jean@mail.mg');
        $this->createClient('Randria', 'Paul', 'paul@mail.mg');
        $this->db->exec("INSERT INTO emprunt (id_client, date_creation, date_retour_max) VALUES (2, '2026-12-01', '2026-12-15')");
        $clients = new Client($this->db);

        self::assertSame(2, $clients->countListing());
        self::assertSame(1, $clients->countListing('rand'));
        self::assertSame(1, $clients->countListing('', 'active'));
        self::assertSame('Rakoto', $clients->listing('', 'none', 'name', 10, 0)[0]['nom']);
        self::assertSame('Randria', $clients->listing('', '', '-name', 10, 0)[0]['nom']);
        self::assertSame('name', Client::normalizeSort('nom; DROP TABLE client'));
        self::assertSame('', Client::normalizeStatus('bidule'));
    }
}
