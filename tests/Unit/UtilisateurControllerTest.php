<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\UtilisateurController;
use App\Utils\Config;
use flight\Engine;
use flight\Session;
use PHPUnit\Framework\TestCase;

class UtilisateurControllerTest extends TestCase
{
    public function testDeleteRejectsInvalidCsrfToken(): void
    {
        $request = (object) [
            'data' => (object) [
                'csrf_token' => 'invalid-token',
            ],
        ];

        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['request', 'halt'])
            ->getMock();
        $app->expects($this->once())
            ->method('request')
            ->willReturn($request);
        $app->expects($this->once())
            ->method('halt')
            ->with(403, 'Jeton CSRF invalide.');

        $session = $this->getMockBuilder(Session::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['get'])
            ->getMock();
        $session->expects($this->once())
            ->method('get')
            ->with('csrf_token')
            ->willReturn('expected-token');

        $controller = new UtilisateurController($app, new Config([]), $session);
        $controller->delete('7');
    }
}
