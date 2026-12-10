<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\HomeController;
use App\Controller\HelloController;
use App\Controller\PostController;
use App\Controller\UtilisateurController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;

$router->group('', function (Router $router) use ($config, $app) {
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/hello', [HelloController::class, 'index']);

    $router->group('/utilisateurs', function (Router $router) {
        $router->get('/', [UtilisateurController::class, 'lister']);
        $router->get('/@id', [UtilisateurController::class, 'getDetails']);
    });

    $router->get('/test', function () use ($app) {
        $app->render('utilisateurs/show', [
            'message' => 'You are gonna do great things!',
        ]);
    });

    // Posts demo requires SimplePdo (PostController). Skip when DB is disabled.
    if (DatabaseFactory::isEnabled($config)) {
        $router->get('/posts', [PostController::class, 'index']);
        $router->get('/posts/@id:[0-9]+', [PostController::class, 'show']);

        $router->group('/api', function (Router $router) {
            $router->get('/posts', [PostController::class, 'apiIndex']);
            $router->get('/posts/@id:[0-9]+', [PostController::class, 'apiShow']);
        });
    }
}, [SecurityHeadersMiddleware::class]);
