<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\UtilisateurModel;
use App\Utils\Config;
use Flight;
use flight\Engine;

/**
 * Welcome page controller — canonical controller example for the skeleton.
 *
 * No Flight:: facade. No $_ENV. Inject what you need.
 */
class UtilisateurController
{
    /** @var Engine<object> */
    private $app;

    /** @var Config */
    private $config;

    /**
     * @param Engine<object> $app
     */
    public function __construct(Engine $app, Config $config)
    {
        $this->app = $app;
        $this->config = $config;
    }


    public function lister(): void
    {
        // get les parametre GET
        $page = $_GET['page'] ?? 1;
        $utilisateurModel = new UtilisateurModel(Flight::db());
        $liste = $utilisateurModel->findAllPagination($page);
        $totalListe = count($utilisateurModel->findAll());

        $this->app->render('utilisateurs/index', [
            'message' => 'You are gonna do great things!',
            'env' => $this->config->env(),
            'debug' => $this->config->isDebug(),
            'liste' => $liste,
            'totalListe' => $totalListe,
            'nombrePageMax' => $utilisateurModel->getNombrePageMax(),
        ]);
        // print("Hello World !");
    }
}
