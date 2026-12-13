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
| 4 | Cahier des charges lu et note de recherche commencée | À faire | … |
| 5 | Modèle de données et base SQLite | Terminé | 08/12/26 |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | À faire | … |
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
- [ ] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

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
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

## **Utilisateur**
| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 09/12/26 | ETU 2 |
| Pagination | [x] | 10/12/26 | ETU 2 |
| Filtre           | [x]    | 10/12/26         | ETU 2      |
| Détail | [x] | 10/12/26 | ETU 2 |
| Page 404 pour un identifiant inexistant | [x] | 13/12/25 | ETU 2 |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

# **Livre**
| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

# **Emprunt**
| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |
| Emprunter                              | [ ]    | …  | …  |
| Retourner                                       | [ ]      | …   | …   |

# **EmpruntDetail
Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

# **Categorie**
Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

# **LivreCategorie**
Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | …

# **Personne**
Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | …

# **Role**
Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | …



**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ ] | … | … |
| Connexion avec mot de passe haché | [ ] | … | … |
| Déconnexion | [ ] | … | … |
| Protection des pages selon le rôle | [ ] | … | … |
| Contrôle des droits sur chaque route | [ ] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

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
| … | … | … | … | … |
| … | … | … | … | … |
| … | … | … | … | … | 

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
