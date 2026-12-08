# Bibliothèque FlightPHP — Plan de codage du binôme

Dec 8, 2026 

## Comment utiliser ce plan

Le codage se fait en 7 phases, dans l'ordre ; à l'intérieur d'une phase, les deux membres avancent en parallèle. Chaque tâche a un code, un responsable et un critère « Terminé quand ». On coche la case quand la tâche est fusionnée dans `main`.

| Code | Membre | ETU |
| --- | --- | --- |
| **H** | Harena25 | ETU003940 |
| **G** | Giovann1-ui | ETU004055 |
| **H+G** | Les deux ensemble | — |

Workflow pour chaque tâche :

1. `git pull origin main` pour partir de la dernière version.
2. `git checkout -b feature/<code>-<nom>`, par exemple `feature/p3-adherents-liste`.
3. Petits commits typés : `feat: liste paginée des adhérents`, `fix: 404 sur id inexistant`, `docs: README`.
4. `git push` puis pull request vers `main`, une PR par tâche.
5. L'autre membre relit, teste en local, puis fusionne.
6. Cocher la case ici et ajouter une ligne au journal de séance du fichier d'avancement.

Règles fixes : personne ne pousse directement sur `main` ; on ne commite jamais `vendor/`, `.env` ni la base `.sqlite` (elle se recrée par script).

## Phase 0 — Mise en place commune

Objectif : un dépôt propre que les deux membres font tourner à l'identique. Durée visée : une séance.

- [x] **P0-1 · H** — `.gitignore` avec `vendor/`, `.env`, `database/*.sqlite`, `logs/`. Terminé quand `git status` ne montre plus ces fichiers.
- [x] **P0-2 · G** — Règles Git écrites dans `CONTRIBUTING.md` (reprendre la section ci-dessus) et cases de l'étape 1 cochées dans le fichier d'avancement.
- [x] **P0-3 · H+G** — Arborescence créée : `app/controllers`, `app/models`, `app/middlewares`, `app/helpers`, `app/views/{layout,partials,auth,adherents,livres,categories,emprunts,dashboard,profil,admin,errors}`, `database/`, `docs/maquettes/`, `public/css`, `public/js`.
- [x] **P0-4 · H** — `app/config/config.php` lit le chemin de la base et le mode debug depuis `.env` ; `.env.example` est commité à sa place.
- [x] **P0-5 · G** — Maquettes Figma exportées en PNG dans `docs/maquettes/`, user flow exporté à côté, liens Figma dans le README.
- [x] **P0-6 · H+G** — Chacun clone, lance `composer install`, vérifie `pdo_sqlite` avec `php -m`, puis `php -S localhost:8000 -t public`. Terminé quand la page d'accueil s'affiche chez les deux.

## Phase 1 — Base de données SQLite

Objectif : `php database/init.php` crée une base complète avec des données de démo identiques aux maquettes. Correspond à l'étape 5 du fichier d'avancement.

- [ ] **P1-1 · H+G** — Relire ensemble le modèle (tables, types, clés, contraintes) et dessiner le schéma dans `docs/modele-donnees.png`.
- [ ] **P1-2 · H** — `database/schema.sql` : `utilisateurs`, `adherents`, `categories`, `livres`, `emprunts`, `lignes_emprunt`, `journal`, `jetons`, `tentatives_connexion`, `preferences`. Clés étrangères `RESTRICT` (sauf `CASCADE` emprunt → lignes), `CHECK` sur les rôles et statuts, `UNIQUE` sur e-mail et ISBN, colonne `supprime_le` sur adhérents et livres, index sur `emprunts(date_emprunt, statut)`.
- [ ] **P1-3 · G** — `database/seed.sql` : 3 comptes (un par rôle, mot de passe de démo haché avec `php -r 'echo password_hash("Demo1234!", PASSWORD_DEFAULT);'`), 8 catégories, environ 100 livres, 50 adhérents, 80 emprunts dont 7 en retard.
- [ ] **P1-4 · H** — `database/init.php` : supprime l'ancienne base, exécute `schema.sql` puis `seed.sql`, affiche un résumé.
- [ ] **P1-5 · H** — Connexion PDO dans `app/config/services.php` : `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, et `PRAGMA foreign_keys = ON` à chaque connexion. Terminé quand une route de test affiche le nombre d'adhérents.

## Phase 2 — Briques communes

Objectif : écrire une seule fois ce que tous les écrans réutilisent, avant de coder les modules. Chacun fait sa moitié en parallèle.

Harena25 — structure et sécurité :

- [ ] **P2-1 · H** — `views/layout/layout.php` : menu latéral filtré selon le rôle en session, barre du haut, fil d'Ariane (variable `$breadcrumb`), zone des messages flash.
- [ ] **P2-2 · H** — `AuthMiddleware` (non connecté → `/login`) et `RoleMiddleware(['gestionnaire','admin'])` (mauvais rôle → page 403).
- [ ] **P2-3 · H** — Pages 404, 403 et 500 ; `Flight::map('notFound', …)` et `Flight::map('error', …)` qui écrit le détail dans `logs/` et affiche un message simple ; `display_errors` désactivé hors debug.
- [ ] **P2-4 · H** — Helper `Csrf` : jeton en session, champ caché dans chaque formulaire, vérification sur chaque POST.

Giovann1-ui — affichage et données :

- [ ] **P2-5 · G** — Helper `Flash` (`success`, `error`) stocké en session et partial `partials/flash.php`.
- [ ] **P2-6 · G** — Classe `Validator` (`required`, `email`, `maxLength`, `unique`, `date`, `integer`) qui renvoie un tableau d'erreurs ; partial `partials/champ.php` qui affiche l'erreur sous le champ et l'ancienne valeur.
- [ ] **P2-7 · G** — `Paginator::paginate($sql, $params, $page, $parPage)` avec `LIMIT/OFFSET` et `COUNT(*)` ; partial `partials/pagination.php` qui garde les filtres dans l'URL ; helper de tri avec liste blanche des colonnes.
- [ ] **P2-8 · G** — `public/css/app.css` reprenant le design system (couleurs, boutons, champs, badges, alertes, tableau, état vide) et `public/js/app.js` qui désactive le bouton d'envoi au clic.

Terminé quand une page de démo utilise le layout, affiche un message flash, un formulaire validé et une liste paginée.

## Phase 3 — Niveau 1 : socle et jalon

Objectif : inscription, connexion, rôles et gestion complète des adhérents. C'est le minimum exigé et le jalon de fin de séance (étapes 6, 7 et 9 du fichier d'avancement).

Harena25 — authentification et rôles :

- [ ] **P3-1 · H** — Inscription `GET/POST /register` : validation, e-mail unique, `password_hash()`, rôle `utilisateur` par défaut.
- [ ] **P3-2 · H** — Connexion `GET/POST /login` : `password_verify()`, `session_regenerate_id(true)`, message unique « Identifiants incorrects », blocage 15 min après 5 échecs (table `tentatives_connexion`).
- [ ] **P3-3 · H** — Déconnexion en `POST /logout` avec jeton CSRF et `session_destroy()`.
- [ ] **P3-4 · H** — Routes groupées selon le tableau des droits ; `/` redirige vers le tableau de bord ou l'accueil guichet selon le rôle.

Giovann1-ui — adhérents de bout en bout :

- [ ] **P3-5 · G** — Modèle `Adherent` : `paginer()` avec recherche et tri, `trouver()`, `creer()`, `modifier()`, `supprimerLogique()`, `aEmpruntEnCours()`. Requêtes préparées uniquement.
- [ ] **P3-6 · G** — Liste `/adherents` : pagination serveur, recherche, tri, état « aucun adhérent ».
- [ ] **P3-7 · G** — Fiche `/adherents/@id` : coordonnées, emprunts en cours et historique en une requête avec `JOIN` ; 404 si l'id n'existe pas.
- [ ] **P3-8 · G** — Création et modification : validation serveur, erreurs sous les champs, valeurs conservées, redirection après POST + message flash.
- [ ] **P3-9 · G** — Suppression : page de confirmation puis `POST`, refus si emprunt en cours, réservée au gestionnaire et à l'admin.

Jalon commun :

- [ ] **P3-10 · H+G** — README d'installation, base créée par script, liste des adhérents affichée depuis la base, test « un Utilisateur appelle directement la suppression → 403 » noté à l'étape 7. Puis tag Git `v0.1-socle`.

## Phase 4 — Niveau 2 : application complète

Objectif : produits (livres), commandes (emprunts), tri, recherche, filtres, tableau de bord et profil. Chaque module réutilise les briques de la phase 2.

Giovann1-ui — catalogue et profil :

- [ ] **P4-1 · G** — Catégories : liste, création, modification ; suppression refusée si la catégorie contient des livres.
- [ ] **P4-2 · G** — Livres : liste filtrée (catégorie, disponibilité) et triée, fiche avec historique, formulaire, suppression logique. Disponibles = exemplaires moins lignes non rendues, calculé en SQL.
- [ ] **P4-3 · G** — Catalogue public pour les visiteurs, en cartes, sans aucune action de modification.
- [ ] **P4-4 · G** — Profil `/profil` : nom et e-mail (mot de passe actuel demandé pour changer l'e-mail), changement de mot de passe avec l'ancien, préférences enregistrées en base. Le champ `role` est ignoré par ce contrôleur.

Harena25 — emprunts et tableau de bord :

- [ ] **P4-5 · H** — Modèle `Emprunt` : création de l'emprunt et de ses lignes dans une transaction PDO (`beginTransaction` / `commit`), contrôle de disponibilité et limite de 5 livres par adhérent.
- [ ] **P4-6 · H** — Nouvel emprunt : choix de l'adhérent, ajout des livres, dates par défaut (aujourd'hui, +14 jours), erreur claire si un livre n'est plus disponible.
- [ ] **P4-7 · H** — Liste des emprunts filtrée par statut et période, enregistrement d'un retour (`date_retour_effective`), statut « en retard » calculé.
- [ ] **P4-8 · H** — Tableau de bord : 4 indicateurs, choix de la période, alerte des retards, histogramme par mois et top 5 avec Chart.js, raccourcis. Les comptages appellent les mêmes fonctions que les listes.
- [ ] **P4-9 · H** — Accueil guichet du rôle Utilisateur : raccourcis et retours attendus aujourd'hui.

Terminé quand le scénario de démo complet passe : s'inscrire, créer un adhérent puis un emprunt, filtrer une liste, consulter le tableau de bord. Puis tag `v0.2-complet`.

## Phase 5 — Niveau 3 : fonctions avancées

Objectif : les bonus du cahier des charges. À commencer seulement quand la phase 4 est fusionnée.

Harena25 :

- [ ] **P5-1 · H** — Mot de passe oublié : jeton aléatoire stocké haché, valable 1 heure, à usage unique, message neutre « Si ce compte existe… » ; envoi avec PHPMailer, ou lien affiché à l'écran en mode debug.
- [ ] **P5-2 · H** — Vérification de l'e-mail à l'inscription : compte inactif tant que le lien n'est pas cliqué (même mécanisme de jeton).
- [ ] **P5-3 · H** — Journal : `Journal::ecrire($action, $entite, $id)` appelé à chaque création, modification, suppression et connexion ; page admin filtrée par utilisateur, action et période.

Giovann1-ui :

- [ ] **P5-4 · G** — Corbeille admin : liste des éléments supprimés logiquement, restauration, suppression définitive refusée si l'élément est encore lié à des emprunts.
- [ ] **P5-5 · G** — Gestion des comptes admin : changer le rôle, désactiver ou débloquer un compte.
- [ ] **P5-6 · G** — Historique complet sur les fiches adhérent et livre, avec pagination.

Terminé quand chaque fonction est montrable en démo, puis tag `v0.3-avance`. Ce qui n'est pas fini est signalé comme point ouvert dans le README.

## Phase 6 — Finalisation et démo

Objectif : rendre tous les livrables et savoir présenter l'ensemble, chacun de son côté.

- [ ] **P6-1 · H+G** — Tests de sécurité, résultats notés à l'étape 7 : changer l'id dans l'URL, appeler un POST interdit directement, injection SQL dans la recherche, script dans un champ (tout affichage passe par `htmlspecialchars`), formulaire sans jeton CSRF, double clic sur Enregistrer.
- [ ] **P6-2 · H+G** — Relecture croisée avec la grille des 10 besoins fondamentaux : chaque élément typique présent, chaque piège évité. Chacun relit le code de l'autre.
- [ ] **P6-3 · H** — README final : prérequis, installation, `php database/init.php`, lancement, comptes de démo, captures, points ouverts.
- [ ] **P6-4 · G** — Note de recherche finalisée (une réponse de 3 à 5 lignes par piste, avec sources), maquettes et user flow à jour dans `docs/`.
- [ ] **P6-5 · H+G** — Deux répétitions de la démo, chacun présentant tout : s'inscrire, créer un adhérent et un emprunt, filtrer une liste, tenter une action interdite, supprimer avec confirmation, consulter le tableau de bord.
- [ ] **P6-6 · H+G** — Fichier d'avancement complet (statuts, dates, journal de séance, bilan) et tag final `v1.0`.

## Récapitulatif par membre

La charge est équilibrée : 22 tâches pour Harena25, 20 pour Giovann1-ui, plus 8 à faire ensemble.

| Phase | Harena25 (H) | Giovann1-ui (G) | Ensemble (H+G) |
| --- | --- | --- | --- |
| 0 — Mise en place | `.gitignore`, config `.env` | Règles Git, export des maquettes | Arborescence, installation chez les deux |
| 1 — Base de données | `schema.sql`, `init.php`, connexion PDO | `seed.sql` | Schéma du modèle |
| 2 — Briques communes | Layout, middlewares, pages d'erreur, CSRF | Flash, Validator, pagination, CSS/JS | — |
| 3 — Niveau 1 | Inscription, connexion, déconnexion, routes par rôle | Adhérents : modèle, liste, fiche, formulaire, suppression | Jalon et README |
| 4 — Niveau 2 | Emprunts, retours, tableau de bord, accueil guichet | Catégories, livres, catalogue public, profil | — |
| 5 — Niveau 3 | Mot de passe oublié, vérification e-mail, journal | Corbeille, comptes admin, historique | — |
| 6 — Finalisation | README final | Note de recherche, docs | Tests de sécurité, relecture, démo, avancement |

Point de synchronisation à chaque fin de phase : 15 minutes pour fusionner, tester ensemble et mettre à jour le fichier d'avancement avant de passer à la suivante.
