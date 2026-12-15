<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\AdherentController;
use App\Controller\EmpruntController;
use App\Controller\HomeController;
use App\Controller\HelloController;
use App\Controller\LivreController;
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
        $router->get('/nouveau', [UtilisateurController::class, 'getForm']);
        $router->post('/nouveau', [UtilisateurController::class, 'create']);
        $router->get('/@id', [UtilisateurController::class, 'getDetails']);
        $router->get('/@id/modifier', [UtilisateurController::class, 'getEditForm']);
        $router->post('/@id/modifier', [UtilisateurController::class, 'update']);
        $router->post('/@id/supprimer', [UtilisateurController::class, 'delete']);
    });

    $router->get('/test', function () use ($app) {
        $app->render('utilisateurs/edit', [
            'message' => 'You are gonna do great things!',
        ]);
    });
    $router->group('/adherents', function (Router $router) {
        $router->get('', [AdherentController::class, 'index']);
        $router->get('/nouveau', [AdherentController::class, 'create']);
        $router->post('/nouveau', [AdherentController::class, 'store']);
        $router->get('/@id:[0-9]+', [AdherentController::class, 'show']);
        $router->get('/@id:[0-9]+/modifier', [AdherentController::class, 'edit']);
        $router->post('/@id:[0-9]+/modifier', [AdherentController::class, 'update']);
        $router->post('/@id:[0-9]+/supprimer', [AdherentController::class, 'delete']);
    });

    $router->group('/emprunts', function (Router $router) {
        $router->get('', [EmpruntController::class, 'index']);
        $router->get('/nouveau', [EmpruntController::class, 'create']);
        $router->post('/nouveau', [EmpruntController::class, 'store']);
        $router->get('/@id:[0-9]+', [EmpruntController::class, 'show']);
        $router->get('/@id:[0-9]+/modifier', [EmpruntController::class, 'edit']);
        $router->post('/@id:[0-9]+/modifier', [EmpruntController::class, 'update']);
        $router->post('/@id:[0-9]+/supprimer', [EmpruntController::class, 'delete']);
        $router->post('/@id:[0-9]+/retour', [EmpruntController::class, 'retourner']);
    });

    $router->group('/livres', function (Router $router) {
        $router->get('', [LivreController::class, 'index']);
        $router->get('/nouveau', [LivreController::class, 'create']);
        $router->post('/nouveau', [LivreController::class, 'store']);
        $router->get('/@id:[0-9]+', [LivreController::class, 'show']);
        $router->get('/@id:[0-9]+/modifier', [LivreController::class, 'edit']);
        $router->post('/@id:[0-9]+/modifier', [LivreController::class, 'update']);
        $router->post('/@id:[0-9]+/supprimer', [LivreController::class, 'delete']);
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
