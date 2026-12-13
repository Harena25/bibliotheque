<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\RoleModel;
use App\Model\UtilisateurModel;
use App\Utils\Config;
use Flight;
use flight\Engine;

use function PHPUnit\Framework\isEmpty;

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
        $roleModel = new RoleModel(Flight::db());

        $recherche = $_GET['recherche'] ?? '';
        $role = $_GET['role'] ?? '';
        $trieAlphabetique = $_GET['trieAlphabetique'] ?? '';

        $liste = $utilisateurModel->findAllPaginationFiltree($page, $recherche, $role, $trieAlphabetique);
        $totalListe = count($utilisateurModel->findAllFiltree($recherche, $role, $trieAlphabetique));

        $listeRole = $roleModel->findAll();

        $this->app->render('utilisateurs/index', [
            'message' => 'You are gonna do great things!',
            'env' => $this->config->env(),
            'debug' => $this->config->isDebug(),
            'liste' => $liste,
            'totalListe' => $totalListe,
            'nombrePageMax' => $utilisateurModel->getNombrePageMaxFiltree($recherche, $role, $trieAlphabetique),
            'listeRole' => $listeRole,
        ]);
    }

    public function getDetails($id) {
        $utilisateurModel = new UtilisateurModel(Flight::db());
        $utilisateur = $utilisateurModel->findById($id);

        if (isEmpty($utilisateur)) {
            $this->app->render('utilisateurs/404', [
                'utilisateur' => $utilisateur,
                'message' => "Cet utilisateur n'existe pas ou a été supprimé.",
            ]);
        } else {
            $this->app->render('utilisateurs/show', [
            'utilisateur' => $utilisateur,
        ]);
        }

    }
}
