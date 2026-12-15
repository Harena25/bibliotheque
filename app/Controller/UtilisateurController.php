<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\RoleModel;
use App\Model\UtilisateurModel;
use App\Model\Personne;
use App\Utils\Config;
use Flight;
use flight\Engine;
use flight\Session;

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

    /** @var Session */
    private $session;

    /**
     * @param Engine<object> $app
     */
    public function __construct(Engine $app, Config $config, Session $session)
    {
        $this->app = $app;
        $this->config = $config;
        $this->session = $session;
    }

    public function create()
    {
        $data = [
            'id_personne' => $_POST['id_personne'] ?? '',
            'id_role' => $_POST['id_role'] ?? '',
            'mot_de_passe' => $_POST['mot_de_passe'] ?? '',
        ];

        $id = null;
        $errors = [];
        $isError = false;

        // verification cote serveur
        foreach ($data as $key => $value) {
            if ($key === 'mot_de_passe' && strlen($value) < 8) {
                $errors[$key] = 'Le mot de passe doit contenir au moins 8 caractères.';
                $isError = true;
            }
            if (empty($value)) {
                // comment compter les caracteres du mot de passe pour la validation
                // on utilise la fonction strlen() pour compter le nombre de caractères

                $errors[$key] = ucfirst(str_replace('_', ' ', $key)) . ' est requis.';
                $isError = true;
            }
        }

        if ($isError) {

            // redirige vers  le form avec erreur
            $this->app->render('utilisateurs/form', [
                'listePersonne' => (new Personne(Flight::db()))->findAll(),
                'listeRole' => (new RoleModel(Flight::db()))->findAll(),
                'old' => $data,
                'errors' => $errors,
            ]);
        } else {
            $utilisateurModel = new UtilisateurModel(Flight::db());
            $id = $utilisateurModel->create($data);
            // Rediriger vers la page de détails de l'utilisateur créé
            Flight::redirect('/utilisateurs/' . $id);
        }
    }

    public function update($id)
    {
        // get utilisateur existant
        $utilisateurModel = new UtilisateurModel(Flight::db());
        $utilisateur = $utilisateurModel->findById($id);

        $errors = [];

        // si existe, on update
        if (!$utilisateur) {
            $this->app->render('utilisateurs/404', [
                'message' => "Cet utilisateur n'existe pas ou a été supprimé.",
            ]);
        } else {
            // on prepare les data
            $data = [
                'id_utilisateur' => $_POST['id_utilisateur'] ?? '',
                'id_personne' => $_POST['id_personne'] ?? '',
                'id_role' => $_POST['id_role'] ?? '',
                'mot_de_passe' => $_POST['mot_de_passe'] === '' ? $utilisateur['mot_de_passe'] : $_POST['mot_de_passe'],
                'nom' => $_POST['nom'] ?? '',
                'prenom' => $_POST['prenom'] ?? '',
                'email' => $_POST['email'] ?? '',
            ];

            // on verifie les erreurs
            foreach ($data as $key => $value) {
                if ($key === 'mot_de_passe' && !empty($value) && strlen($value) < 8) {
                    $errors[$key] = 'Le mot de passe doit contenir au moins 8 caractères.';
                }
                if (empty($value) && $key !== 'mot_de_passe') {
                    $errors[$key] = ucfirst(str_replace('_', ' ', $key)) . ' est requis.';
                }
            }

            // si y a erreur, on redirige vers le form avec les erreurs
            if (!empty($errors)) {
                // on redirige
                $this->app->render('utilisateurs/edit', [
                    'utilisateur' => $utilisateur,
                    'listeRole' => (new RoleModel(Flight::db()))->findAll(),
                    'old' => $data,
                    'errors' => $errors,
                ]);
            } else {
                // on update
                $utilisateurModel->update($data);

                // apres on va dans details
                Flight::redirect('/utilisateurs/' . $id);

            }
        }
    }

    public function delete(string $id): void
    {
        if (!$this->hasValidCsrfToken()) {
            $this->app->halt(403, 'Jeton CSRF invalide.');
            return;
        }

        $utilisateurModel = new UtilisateurModel(Flight::db());
        $utilisateurModel->delete($id);
        $this->app->redirect('/utilisateurs');
    }

    public function getEditForm($id)
    {
        // charger l'utilisateur
        $utilisateurModel = new UtilisateurModel(Flight::db());
        $utilisateur = $utilisateurModel->findById($id);

        // verifier si user existant
        if ($utilisateur) {
            // charger les roles
            $roleModel = new RoleModel(Flight::db());

            $this->app->render('utilisateurs/edit', [
                'utilisateur' => $utilisateur,
                'listeRole' => $roleModel->findAll(),
            ]);
        } else {
            $this->app->render('utilisateurs/404', [
                'message' => "Cet utilisateur n'existe pas ou a été supprimé.",
            ]);
        }


        // rediriger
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
            'csrf_token' => $this->csrfToken(),
        ]);
    }

    public function getDetails($id)
    {
        $utilisateurModel = new UtilisateurModel(Flight::db());
        $utilisateur = $utilisateurModel->findById($id);

        if (!$utilisateur) {
            $this->app->render('utilisateurs/404', [
                'utilisateur' => $utilisateur,
                'message' => "Cet utilisateur n'existe pas ou a été supprimé.",
            ]);
        } else {
            $this->app->render('utilisateurs/show', [
                'utilisateur' => $utilisateur,
                'csrf_token' => $this->csrfToken(),
            ]);
        }
    }

    private function csrfToken(): string
    {
        $token = $this->session->get('csrf_token');
        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            $this->session->set('csrf_token', $token);
        }

        return $token;
    }

    private function hasValidCsrfToken(): bool
    {
        $submittedToken = $this->app->request()->data->csrf_token ?? '';
        $sessionToken = $this->session->get('csrf_token');

        return is_string($submittedToken)
            && is_string($sessionToken)
            && $sessionToken !== ''
            && hash_equals($sessionToken, $submittedToken);
    }

    public function getForm()
    {
        // charger les personnes
        $personneModel = new Personne(Flight::db());
        $listePersonne = $personneModel->findAll();


        // charger les roles
        $roleModel = new RoleModel(Flight::db());
        $listeRole = $roleModel->findAll();

        // envoyer les donnee dans la vue form
        $this->app->render('utilisateurs/form', [
            'listePersonne' => $listePersonne,
            'listeRole' => $listeRole,
        ]);
    }
}
