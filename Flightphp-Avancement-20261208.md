# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.
>
> **État au 11/12/26 :** ce fichier décrit l'état réel du dépôt. Les cases non cochées correspondent à du travail pas encore terminé. Notre contexte est une **bibliothèque** : « produits » = livres, « commandes » = emprunts.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Harena25 |
| ETU 1 (numéro étudiant du membre 1) | ETU003940 |
| Membre 2 (user git) | Giovann1-ui |
| ETU 2 (numéro étudiant du membre 2) | ETU004055 |
| Contexte choisi (gargote, papeterie, autre) | bibliotheque |
| Nom du projet | bibliotheque |
| Adresse du dépôt Git | https://github.com/Harena25/bibliotheque |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [ ] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [ ] Les rôles et la protection des routes fonctionnent
- [ ] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [ ] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :**
- **Authentification et rôles :** les pages (`login`, `register`, `forgot`) et le tableau des droits par rôle existent, mais le contrôleur d'authentification, les routes et le middleware de rôles ne sont pas encore écrits dans le code.
- **Clients :** la liste (recherche, filtre par statut, tri, pagination) fonctionne depuis la base. Les routes de détail, création, modification et suppression sont déclarées, et le modèle `Client` a `findDetail()` et `loans()`, mais les méthodes correspondantes de `AdherentController` restent à écrire.
- **Base de données :** elle se crée avec `php runway migrate` (scripts dans `migrations/`).
- **README :** c'est encore celui du squelette Flight. Il faut y ajouter l'installation, le lancement et les comptes de démonstration de notre projet.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories (livres et catégories) | En cours | prévue avant la démonstration |
| 2 | Commandes et lignes de commande (emprunts et détails) | En cours | prévue avant la démonstration |
| 3 | Tri, recherche et filtres | En cours | prévue avant la démonstration |
| 4 | Formulaires complets | En cours | prévue avant la démonstration |
| 5 | Suppression logique et suppression définitive | À faire | … |
| 6 | Tableau de bord | À faire | … |
| 7 | Profil et paramètres | À faire | … |
| 8 | Navigation et retours à l'utilisateur | En cours | prévue avant la démonstration |
| 9 | Design finalisé | En cours | prévue avant la démonstration |
| 10 | Jalon final et démonstration | À faire | … |

---

## Étape 1 : Produits et catégories

Équivalent pour la bibliothèque : tables `livre`, `categorie` et `livre_categorie`.

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma (`categorie`, `livre`, `livre_categorie`) | [x] | 08/12/26 | ETU 2 |
| Liste des produits avec leur catégorie | [ ] | … | … |
| Détail d'un produit | [ ] | … | … |
| Création et modification d'un produit (prix, stock, catégorie) | [ ] | … | … |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [ ] | … | … |

*Avancement :* les pages `livres/index`, `catalogue/index` et `categories/index` sont maquettées en PHP avec des données d'exemple. Il reste à les relier à la base (modèles et contrôleurs `Livre` et `Categorie`).

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

- Un livre peut avoir plusieurs catégories, et une catégorie plusieurs livres. On utilise donc une table de liaison `livre_categorie` avec une **clé primaire composée** `(id_livre, id_categorie)`, qui empêche d'associer deux fois la même catégorie au même livre, et deux clés étrangères vers `livre` et `categorie`.
- Il n'y a pas de prix, car la bibliothèque prête des livres sans les vendre. Le stock est la colonne `livre.quantite` (`NOT NULL`). La règle « ne pas descendre sous zéro » reste à ajouter (contrôle côté serveur au moment d'un emprunt).
- `titre` et `auteur` sont `NOT NULL`, `date_publication` est facultative.

---

## Étape 2 : Commandes et lignes de commande

Équivalent pour la bibliothèque : `emprunt` (la commande) et `emprunt_details` (les lignes : un livre par ligne).

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma (`emprunt`, `emprunt_details`) | [x] | 09/12/26 | ETU 2 |
| Création d'une commande avec plusieurs lignes | [ ] | … | … |
| Prix unitaire copié dans la ligne (`unit_price`) | [ ] | … | … |
| Total de la commande recalculé à chaque modification des lignes | [ ] | … | … |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [ ] | … | … |
| Liste et détail d'une commande avec le client et les lignes | [ ] | … | … |
| Un utilisateur ne modifie que ses propres commandes | [ ] | … | … |
| Annulation d'une commande par le gestionnaire | [ ] | … | … |

*Avancement :* la colonne `emprunt.id_client` a été ajoutée par migration pour savoir qui a emprunté. Le modèle `Client` sait déjà lister les emprunts en cours et l'historique d'un client (`Client::loans()`). La page de création d'un emprunt (`emprunts/new`) est maquettée mais pas encore reliée à la base.

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Non traité pour l'instant. Dans notre contexte il n'y a pas de prix : une ligne d'emprunt est un livre, et le statut se déduit de `date_retour` (vide = en cours) et de `date_retour_max` (dépassée = en retard). Si on gérait des prix (par exemple des pénalités), on copierait le prix dans la ligne pour que le total d'un ancien emprunt ne change pas quand le tarif change.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Pas encore réalisé : les routes des emprunts et la protection par rôle ne sont pas encore écrites.

---

## Étape 3 : Tri, recherche et filtres

Réalisé pour la liste des clients (adhérents). À répéter sur les autres listes.

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 09/12/26 | ETU 1 |
| Recherche textuelle avec délai de déclenchement | [ ] | … | … |
| Filtres (statut, date, catégorie) | [ ] | … | … |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 09/12/26 | ETU 1 |
| Message clair quand aucun résultat ne correspond | [x] | 09/12/26 | ETU 1 |

*Précisions :* la recherche fonctionne (nom, prénom, e-mail, téléphone) mais sans délai de déclenchement : il faut envoyer le formulaire. Le filtre de statut existe (avec emprunt en cours / sans emprunt), mais pas encore de filtre par date ni par catégorie.

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Le formulaire de la liste envoie `q`, `status` et `sort` dans l'adresse (GET). `AdherentController::index()` les lit avec `request()->query` et les valide : `Client::normalizeStatus()` et `normalizeSort()` n'acceptent que des valeurs d'une liste blanche. Puis `Client::listing()` construit la clause `WHERE` avec des paramètres `?` (aucune donnée de l'utilisateur dans le texte SQL) et ajoute `ORDER BY`, `LIMIT` et `OFFSET` pour la page demandée.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** pas encore réalisé.

---

## Étape 4 : Formulaires complets

- [ ] Message d'erreur affiché près du champ concerné
- [ ] Saisie conservée après une erreur
- [ ] Protection contre le double envoi (bouton désactivé ou jeton)
- [ ] Validation côté serveur au moins aussi stricte que côté client
- [ ] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

*Avancement :* le formulaire adhérent (`adherents/form`) et le composant de champ (`_ui/field`) sont prêts à afficher une erreur sous chaque champ, à reprendre les valeurs saisies et à servir à la création comme à la modification. La validation côté serveur n'est pas encore écrite (méthodes `store` et `update` à faire), donc les cases restent à cocher.

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Adhérent (règles **prévues**, à implémenter) | nom et prénom obligatoires ; e-mail valide et unique ; téléphone facultatif | « Le nom est obligatoire. » · « Adresse e-mail invalide. » · « Cette adresse e-mail est déjà utilisée. » |

---

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées
- [ ] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [ ] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

*Avancement :* la page de corbeille (`admin/corbeille`) et la fenêtre de confirmation de suppression sont maquettées, mais le schéma n'a pas encore de colonne `deleted_at`.

**Règle choisie pour les données liées et justification :**

Règle envisagée, pas encore codée : on bloque la suppression d'un adhérent qui a un emprunt en cours, car sinon un livre sortirait sans emprunteur. Les emprunts déjà rendus restent dans l'historique.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ ] | … | … |
| Chiffre d'affaires | [ ] | … | … |
| Commandes en attente | [ ] | … | … |
| Choix de la période | [ ] | … | … |
| Graphique d'évolution adapté à la donnée | [ ] | … | … |
| Totaux identiques à ceux des listes | [ ] | … | … |

*Avancement :* la page `dashboard/index` existe avec des chiffres d'exemple, rien n'est encore calculé depuis la base. Il n'y a pas de chiffre d'affaires dans notre contexte : on suivra plutôt les emprunts du jour, les emprunts en cours et les retards.

**Type de graphique choisi et justification :** à faire.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
-- à faire
```

---

## Étape 7 : Profil et paramètres

- [ ] Modification du nom et de l'e-mail
- [ ] Changement de mot de passe avec saisie de l'ancien
- [ ] Aucun champ « rôle » accepté dans une requête de profil
- [ ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

*Avancement :* la page `profil/index` est maquettée.

**Résultat du test :** pas encore réalisé.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [ ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

*Précisions :* le fil d'Ariane est présent dans les vues de détail et de formulaire (section `crumbs` des layouts). La liste vide existe sur la liste des adhérents (« Aucun adhérent ne correspond à votre recherche. »). Une page 404 et une page 403 existent.

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** pas encore testé.

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

*Précisions :* la feuille de style (`public/assets/css/app.css`) définit une palette (bleu `#1D4E89`, vert, rouge et orange pour les statuts), la police Inter, et des composants communs (boutons, cartes, tableaux, badges, alertes, pagination, fenêtres modales) utilisés par toutes les pages. Une règle d'adaptation existe sous 900 px mais n'a pas été testée sur un téléphone. Le logo et la charte écrite restent à faire.

**Remarques de la personne qui a testé et corrections apportées :**

Aucun test auprès d'une personne extérieure pour l'instant.

---

## Étape 10 : Jalon final et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

*Précisions :* l'historique suit une convention (`feat`, `fix`, `docs`, `chore`) avec des branches de travail. Le schéma et les données de démonstration sont dans `migrations/`. Les maquettes (`Bibliotheque - Maquettes.pdf`) et le parcours utilisateur (`Bibliotheque - User flow.pdf`) sont dans le dépôt. La charte graphique n'a pas de document séparé (elle est dans `app.css`), c'est pourquoi la case reste décochée.

**Scénario de démonstration réalisé sans erreur :**

Pas encore réalisé : il dépend des étapes précédentes qui ne sont pas terminées.

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit :** `7c20869` (11/12/26, branche `chore-entite-client`), à mettre à jour au moment du rendu.

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étape 3 | Claude Code | Expliquer pourquoi une route utilise `@id:[0-9]+` plutôt que `@id` | Relecture, comparaison avec les routes du projet | Aucune : explication, pas de code ajouté |
| Prérequis (clients) | Claude Code | Expliquer quand utiliser GET et POST, et comment faire un seul formulaire pour l'ajout et la modification | Comparaison avec nos routes et la vue `adherents/form` | Aucune : explication |
| Prérequis (clients) | Claude Code | Proposition de code pour les méthodes du contrôleur (créer, afficher, modifier, supprimer) et du modèle `Client` | À tester : les méthodes du contrôleur ne sont pas encore intégrées ni testées | Seules les méthodes de lecture du modèle (`findDetail`, `loans`) sont reprises pour l'instant |
| Suivi | Claude Code | Aide à la rédaction des fichiers d'avancement, à partir de l'état réel du dépôt | Relecture par le binôme | Texte ajusté pour refléter ce qui est vraiment fait |

*Cette liste est à compléter par le binôme avec les autres usages de l'IA qui ont eu lieu (génération des vues, du schéma, etc.).*

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

À compléter par le binôme avec un cas réel rencontré. Point de vigilance relevé : le formulaire adhérent contient des champs (n° de carte, adresse, date d'inscription) qui n'existent pas dans les tables `client` ou `personne`. Un code généré qui les enregistrerait sans vérifier échouerait. On le repère en comparant le formulaire avec le schéma SQL.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Dans une route, `@id:[0-9]+` veut dire « le paramètre `id` doit être composé d'un ou plusieurs chiffres ». `[0-9]` désigne un seul chiffre, et le `+` signifie « un ou plusieurs ». Donc `/adherents/1087` passe, mais `/adherents/abc` donne une page 404, et `/adherents/nouveau` n'est pas confondu avec un identifiant.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/26 | 2h | choix du contexte bibliothèque, création du dépôt git partagé, installation du squelette FlightPHP, règles de travail | aucun | aucun |
| 07/12/26 | 2h | droits par rôle pour chaque rôle de gestion | vérifier les fonctions manquantes et corriger les actions mal attribuées | visualisation du projet un peu floue |
| 07/12/26 | +3h | maquettes et userflow des pages, choix du design | validation de la mise en page par le binôme | beaucoup de travail pour peu de temps |
| 07/12/26 | 1h | conception de la base de données | adaptation selon les fonctionnalités | aucun |
| 08/12/26 | 1h30 | correction de la conception | aucun | aucun |
| 08/12/26 | 1h30 | création des templates des pages affichées | configuration des routes | groupage et sécurisation des routes |
| 09/12/26 | +3h | entités, routes, contrôleur de la liste des adhérents (recherche, filtre, tri, pagination), migration du téléphone et de `emprunt.id_client` | contrôleurs des autres entités | gestion des groupes de routes, création des contrôleurs |
| 10/12/26 | à préciser | configuration de l'entité client de bout en bout (modèle, liste, routes) | méthodes de détail, création, modification et suppression | à préciser |
| 11/12/26 | à préciser | routes des adhérents, méthodes de lecture du modèle `Client` (détail, emprunts), mise à jour des fichiers d'avancement | contrôleur complet, authentification, autres entités, tableau de bord | délai court avant la date de rendu |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | maquettes et userflow, templates des pages, liste des adhérents (recherche, filtre, tri, pagination), routes et modèle `Client`, fichiers d'avancement |
| Membre 2 (ETU 2) | installation du squelette FlightPHP, règles de travail Git, schéma SQLite et ses corrections, données de démonstration |

---

## Bilan du binôme

**Points réussis :**
- Bonne organisation du dépôt : conventions de commits, branches et historique lisible.
- Conception complète avant le code : maquettes, parcours utilisateur et modèle de données (personne, client, utilisateur, rôle, livre, catégorie, emprunt, détails d'emprunt).
- Base SQLite créée par scripts de migration, avec des données de démonstration.
- Interface cohérente : feuille de style commune et composants réutilisables pour toutes les pages.
- Première entité de bout en bout en cours : la liste des adhérents lit la base, avec recherche, filtre, tri et pagination.

**Difficultés principales du projet :**
- Environnements différents entre les deux postes (Windows et Ubuntu).
- Comprendre le rôle du « visiteur » : il ne vient pas de la base, il correspond à une personne non connectée qui consulte le catalogue.
- Organiser les routes en groupes, les relier à des contrôleurs et comprendre l'injection des dépendances du squelette.
- Faire correspondre des vues maquettées avec des données d'exemple aux vraies données de la base.
- Manque de temps : le projet n'est pas terminé à la date de rendu de ce fichier.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :**
- Une route relie une méthode HTTP et une adresse à une méthode de contrôleur, et un paramètre peut être contraint par une expression régulière (`@id:[0-9]+`).
- GET sert à lire, POST sert à envoyer des données qui modifient quelque chose ; on ne supprime jamais avec GET.
- Les données envoyées doivent toujours être validées côté serveur, limitées à une liste de champs attendus, et échappées à l'affichage.
- Le SQL reste dans le modèle avec des paramètres liés (`?`), jamais de texte de l'utilisateur dans la requête.
- Le chemin d'une requête : navigateur, route, contrôleur, modèle, vue, réponse.

**Points à reprendre avec l'enseignant :**
- Choix entre suppression logique (corbeille, `deleted_at`) et suppression définitive, et comportement des données liées.
- Organisation de l'authentification et des rôles dans Flight (middleware par groupe de routes).
- Protection CSRF des formulaires POST.
- Écriture de tests automatisés pour les nouveaux contrôleurs.
- Planification du reste du travail pour la démonstration finale.
