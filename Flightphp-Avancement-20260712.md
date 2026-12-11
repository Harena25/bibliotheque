# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Harena25 |
| ETU 1 (numéro étudiant du membre 1) | ETU003940 |
| Membre 2 (nom, prénom) | Giovann1-ui |
| ETU 2 (numéro étudiant du membre 2) | ETU004055 |
| Contexte choisi (gargote, papeterie, autre) | bibliotheque |
| Nom du projet | bibliotheque |
| Adresse du dépôt Git | https://github.com/Harena25/bibliotheque |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 07/12/26 |
| 2 | Environnement installé | Terminé | 07/12/26 |
| 3 | Premier « Hello » avec Flight | Terminé | 07/12/26 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 08/12/26 |
| 5 | Modèle de données et base SQLite | Terminé | 08/12/26 |
| 6 | Première entité de bout en bout (clients) | Terminé | 09/12/26 |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | Terminé | 08/12/26 |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** giovanni a installer le framework et Harena a initialiser la repo git

**Difficultés rencontrées :** Mise en place du regle de travail

---

## Étape 2 : Environnement

- [x] PHP installé (version : PHP 8.2.12)
- [x] Composer installé (version : 2.9.5)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** Environnement different windows/ubuntu

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : ~~minimal~~ / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
- navigateur: get/post 
- Route appelle le cotroller en fonction de l'url et le controller se charge de traiter la requette 
- Reponse est envoyer depuis controller vers la page concernee 

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| consulter la catalogue public | x | x | x | x |
| Authentification | … | x | x | x |
| Liste des utilisateurs| … | x | x | x |
| Gestion des utilisateurs | … | … | x | x |
| CRUD livre | … | x | x | x |
| Gestion emprunt | … | x | x | x |
| CRUD users | … | … | x | x |
| gestion des roles | … | … | … | x |
| voir le tableau de bord | … | … | x | x |
| modifier profil et mot de passe | … | x | x | x |
| gerer les comptes | … | … | … | x |
| consulter le journal , la corbeiile | … | … | … | x |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Où vérifier les droits | Toujours côté serveur, sur chaque route, y compris les routes POST. Masquer un bouton ne suffit pas : on peut appeler l'URL directement. Nous utilisons un middleware Flight par groupe de routes qui lit le rôle en session, jamais dans le formulaire. Nous vérifions aussi la propriété des données : le profil est lu à partir de l'id en session, pas de l'id dans l'URL. | OWASP Top 10 – A01 Broken Access Control |
| … | … | … |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

Entite retenue : personne, client, utilisateur, role, livre, livre_categorie, categorie, emprunt, emprunt_details
Choix important : on a creer une table personne qui stocke les infos de base et la table utilisateur contient une cle etrangere de personne, et de meme pour client. La table utilisateur est dedie aux employes et n'a pas de role VISITEUR, le role VISITEUR sert uniquement a explorer et rechercher dans le catalogue pour les users non connecte c a d le client

**Difficultés rencontrées :** utilite du role visiteur

---

## Étape 6 : Première entité de bout en bout (clients)

## **CLIENT**
| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 09/12/26 | 3940 |
| Pagination | [x] | 09/12/26 | 3940 |
| Détail | [x] | 09/12/26 | 3940 |
| Page 404 pour un identifiant inexistant | [x] | 09/12/26 | 3940 |
| Formulaire de création avec validation côté serveur | [x] | 09/12/26 | 3940 |
| Modification | [x] | 09/12/26 | 3940 |
| Suppression avec confirmation | [x] | 09/12/26 | 3940 |

## **Utilisateur**
| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 09/12/26 | 4055 |
| Pagination | [x] | 09/12/26 | 4055 |
| Détail | [x] | 09/12/26 | 4055 |
| Page 404 pour un identifiant inexistant | [x] | 09/12/26 | 4055 |
| Formulaire de création avec validation côté serveur | [x] | 09/12/26 | 4055 |
| Modification | [x] | 09/12/26 | 4055 |
| Suppression avec confirmation | [x] | 09/12/26 | 4055 |

# **Livre**
| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 09/12/26 | 3940 |
| Pagination | [x] | 09/12/26 | 3940 |
| Détail | [x] | 09/12/26 | 3940 |
| Page 404 pour un identifiant inexistant | [x] | 09/12/26 | 3940 |
| Formulaire de création avec validation côté serveur | [x] | 09/12/26 | 3940 |
| Modification | [x] | 09/12/26 | 3940 |
| Suppression avec confirmation | [x] | 09/12/26 | 3940 |

# **Emprunt**
| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 09/12/26 | 4055 |
| Pagination | [x] | 09/12/26 | 4055 |
| Détail | [x] | 09/12/26 | 4055 |
| Page 404 pour un identifiant inexistant | [x] | 09/12/26 | 4055 |
| Formulaire de création avec validation côté serveur | [x] | 09/12/26 | 4055 |
| Modification | [x] | 09/12/26 | 4055 |
| Suppression avec confirmation | [x] | 09/12/26 | 4055 |
| Emprunter                              | [x]    | 09/12/26  | 4055  |
| Retourner                                       | [x]      | 09/12/26   | 4055   |

# **EmpruntDetail
Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 10/12/26 | 3940 |
| Pagination | [x] | 10/12/26 | 3940 |
| Page 404 pour un identifiant inexistant | [x] | 10/12/26 | 3940 |
| Formulaire de création avec validation côté serveur | [x] | 10/12/26 | 3940 |
| Modification | [x] | 10/12/26 | 3940 |
| Suppression avec confirmation | [x] | 10/12/26 | 3940 |

# **Categorie**
Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 10/12/26 | 4055 |
| Page 404 pour un identifiant inexistant | [x] | 10/12/26 | 4055 |
| Formulaire de création avec validation côté serveur | [x] | 10/12/26 | 4055 |
| Modification | [x] | 10/12/26 | 4055 |
| Suppression avec confirmation | [x] | 10/12/26 | 4055 |

# **LivreCategorie**
Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 10/12/26 | 3940 |
| Pagination | [x] | 10/12/26 | 3940 |
| Détail | [x] | 10/12/26 | 3940 |
| Page 404 pour un identifiant inexistant | [x] | 10/12/26 | 3940 |
| Formulaire de création avec validation côté serveur | [x] | 10/12/26 | 3940 |
| Modification | [x] | 10/12/26 | 3940 |
| Suppression avec confirmation | [x] | 10/12/26 | 3940

# **Personne**
Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 10/12/26 | 4055 |
| Pagination | [x] | 10/12/26 | 4055 |
| Détail | [x] | 10/12/26 | 4055 |
| Page 404 pour un identifiant inexistant | [x] | 10/12/26 | 4055 |
| Formulaire de création avec validation côté serveur | [x] | 10/12/26 | 4055 |
| Modification | [x] | 10/12/26 | 4055 |
| Suppression avec confirmation | [x] | 10/12/26 | 4055

# **Role**
Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 10/12/26 | les deux |
| Page 404 pour un identifiant inexistant | [x] | 10/12/26 | les deux |
| Formulaire de création avec validation côté serveur | [x] | 10/12/26 | les deux |
| Modification | [x] | 10/12/26 | les deux |
| Suppression avec confirmation | [x] | 10/12/26 | les deux |



**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 10/12/26 | les deux |
| Connexion avec mot de passe haché | [x] | 10/12/26 | les deux |
| Déconnexion | [x] | 10/12/26 | les deux |
| Protection des pages selon le rôle | [x] | 10/12/26 | les deux |
| Contrôle des droits sur chaque route | [x] | 10/12/26 | les deux |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :**
- **Couleurs :** un bleu sobre (`#1D4E89`) comme couleur principale pour les boutons et les liens, sur un fond gris très clair (`#F5F6F8`) avec des cartes blanches. Texte gris-bleu foncé (`#1E293B`), texte secondaire en gris (`#64748B`), bordures légères (`#E2E8F0`). Ce style calme convient à une bibliothèque.
- **Couleurs de statut :** vert pour le succès (rendu, OK), rouge pour l'erreur et la suppression, orange pour l'avertissement (retard, emprunt en cours), chacun avec une variante claire pour les fonds de badges et d'alertes.
- **Police :** Inter, avec repli sur la police système (`system-ui`, Segoe UI, Roboto), taille de base 14 px. Aucune dépendance externe n'est nécessaire.
- **Variables CSS :** toutes les couleurs, le rayon des angles (8 px) et la police sont définis une seule fois dans `app.css`, ce qui permet de changer le thème en un seul endroit.
- **Composants réutilisables :** boutons (`btn`, `btn-primary`, `btn-danger`, `btn-link`), cartes (`card`, `card stat` pour les chiffres clés), tableaux dans `table-wrap`, badges de statut, alertes, pagination et fenêtres modales de confirmation. Les composants PHP (`alert`, `badge`, `field`, `pager`, `filters_actions`) sont dans `app/views/_ui/`, pour que toutes les pages aient la même apparence.
- **Mise en page :** trois layouts (`app` pour l'espace connecté, `auth` pour la connexion et l'inscription, `public` pour le catalogue). Chaque page a un titre et un fil d'Ariane.
- **Retours à l'utilisateur :** messages d'erreur sous chaque champ avec un résumé en haut du formulaire, valeurs saisies conservées après une erreur, bouton désactivé pendant l'envoi, état « liste vide » et confirmation par fenêtre modale avant toute suppression.
- **Adaptation aux petits écrans :** une règle `@media` adapte la mise en page sous 900 px.

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/26 | 2h | choix du contexte bibliotheque,creation du depot git partage, installation du squelette FligthPHP,mis en place des regles de travail | aucun | aucun |
| 07/12/26 | 2h | mis en place des droits par role de chaque roles du gestion  | verification des fonctions manquantes et correction des actions mal donnee par des roles qui ne devrait pas ou devrait faire une action | visualisation du projet un peeu floue | 
| 07/12/26 | +3h  | creation maquette et userflow des pages du bibliotheque et choix du design | validation du mis en page par la binome | beaucoup de travail pour peu de temps | 
| 07/12/26 | 1h | conception du base de donnee | modification ou adaptation selon le projet voulu et les fonctionnalites necessaiers | … | 
| 08/12/26 | 1h30 | correction du conception  | … | … | 
| 08/12/26 | 1h30 | creation template des pages affichees | configuration des routes | le groupage et securisation des routes |
| 09/12/26 | +3h | Creation des entites , routes et controllers | … | gestion des groupes de routes , creation des controllers |
| … | … | … | … | … |
| … | … | … | … | … | 

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | creation des maquettes  |
| Membre 2 | creation du schema du base de donne  |

---

## Bilan du binôme

**Points réussis :**
- Organisation du binôme : dépôt Git partagé, `.gitignore`, règles de travail (branches `dev`, messages de commit de type `feat` / `fix` / `docs`) et répartition claire des entités entre les deux membres (ETU003940 et ETU004055).
- Conception : maquettes et userflow validés, modèle de données (personne, client, utilisateur, role, livre, categorie, emprunt…) et base SQLite créée par script (`schema` + `seed`).
- Architecture respectée : routes dans `routes.php`, contrôleurs injectés par le conteneur, modèles ActiveRecord, vues PHP natives avec layout et composants réutilisables.
- Les CRUD des entités (client, utilisateur, livre, emprunt, détail d'emprunt, catégorie, livre-catégorie, personne, rôle) sont faits avec liste, pagination, détail, page 404, validation côté serveur et suppression avec confirmation.
- Authentification (inscription, connexion avec mot de passe haché, déconnexion) et protection des routes selon le rôle.

**Difficultés principales du projet :**
- Environnements différents (Windows / Ubuntu) à rendre compatibles.
- Comprendre le rôle du « visiteur » : ce n'est pas un utilisateur en base, il sert seulement à consulter le catalogue sans être connecté.
- Le groupage et la sécurisation des routes (groupes `/adherents`, middleware), ainsi que la création des contrôleurs.
- Passer des pages maquettées avec des données fictives à des pages alimentées par la base : adapter les vues aux données réelles et faire correspondre le formulaire (carte, adresse, date d'inscription) avec les colonnes qui existent vraiment.
- Beaucoup de travail pour peu de temps, et une vision du projet un peu floue au début.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :**
- **Routes :** une route associe une méthode HTTP et une URL à une méthode de contrôleur. Un paramètre comme `@id` peut être contraint par une expression régulière (`@id:[0-9]+` = un ou plusieurs chiffres), ce qui évite les conflits avec des routes fixes comme `/nouveau` et renvoie un 404 propre.
- **GET et POST :** GET sert à lire (afficher une liste, une fiche, un formulaire vide), POST sert à envoyer des données qui changent quelque chose (créer, modifier, supprimer). Une suppression ne doit jamais se faire en GET.
- **Données envoyées :** les données d'un formulaire arrivent dans le corps de la requête POST, jamais dans l'URL. Il faut les nettoyer (`trim`), les valider côté serveur, ne retenir que les champs attendus et échapper l'affichage pour éviter les failles XSS.
- **Un formulaire pour deux usages :** la même vue sert à l'ajout et à la modification, le contrôleur lui envoie ou non le membre, et l'attribut `action` du formulaire change.
- **Accès à la base :** le SQL reste dans les modèles, avec des requêtes préparées (paramètres `?`), et les écritures passent par ActiveRecord. Les tables liées (personne / client) s'enregistrent ensemble dans une transaction.
- **Chemin d'une requête :** navigateur → route → contrôleur → modèle → vue → réponse.

**Points à reprendre avec l'enseignant :**
- Le choix entre suppression logique (corbeille, restauration) et suppression définitive : la base n'a pas de colonne de suppression logique alors que l'interface parle de corbeille.
- Gestion des données liées à la suppression : que faire de la ligne `personne` quand son client est supprimé (e-mail encore pris), et des emprunts passés d'un client supprimé.
- Protection CSRF des formulaires POST et bonne pratique pour garder le formulaire cohérent avec la base (carte, adresse, date d'inscription).
- Tests automatisés (PHPUnit) et analyse statique (`composer check`) à compléter pour les nouveaux contrôleurs.
- La note de recherche (pistes de recherche) et le champ « Test de sécurité réalisé » restent à compléter.
