# Règles de travail Git

Langue : Français

## 1. Nommage des branches

Toutes les branches doivent être créées à partir de la branche de référence (`main` ou `develop` selon le workflow choisi) et suivre le format :

`<type>/<description-courte-en-kebab-case>`

### Préfixes autorisés
* `feat/` : nouvelle fonctionnalité (ex. `feat/auth-jwt`, `feat/export-csv`)
* `fix/` : correction de bug (ex. `fix/login-timeout`, `fix/null-cart-total`)
* `hotfix/` : correction urgente en production (ex. `hotfix/payment-webhook`)
* `refactor/` : refonte de code sans changement fonctionnel (ex. `refactor/order-service`)
* `docs/` : documentation uniquement (ex. `docs/api-endpoints`)
* `chore/` : configuration, dépendances, outillage (ex. `chore/upgrade-eslint`)

### Bonnes pratiques pour les branches
* Utiliser uniquement des **minuscules**, des **lettres**, des **chiffres** et des **tirets** (`-`). Pas d'espaces, d'accents ni de caractères spéciaux.
* Garder un nom court et explicite (2 à 4 mots maximum).
* Supprimer la branche après merge.

---

## 2. Messages de commit (Conventional Commits)

Chaque commit doit être atomique (un seul changement logique) et suivre le format :

`<type>(<portée>): <résumé à l'impératif>`

* **La portée (`<portée>`)** est optionnelle : elle indique le module, composant ou couche touchée (ex. `auth`, `api`, `ui`, `db`).
* **Le résumé (`<résumé>`)** s'écrit à l'impératif présent (comme un ordre : *ajoute*, *corrige*, *supprime*), en minuscules au début, sans point final, et idéalement sous **50 à 72 caractères**.

### Types standards
* `feat` : ajout d'une fonctionnalité
* `fix` : correction d'un bug
* `refactor` : modification interne du code (ni `feat`, ni `fix`)
* `perf` : amélioration de performance
* `test` : ajout ou mise à jour de tests
* `docs` : modification de la documentation
* `style` : mise en forme (indentation, espaces, lint) sans changer le comportement
* `chore` : maintenance, build, dépendances

### Exemples valides
```text
feat(auth): ajoute la connexion via token JWT
fix(panier): corrige le calcul du total avec remise
refactor(api): extrait la validation des payloads dans un middleware
docs(readme): ajoute les instructions de lancement local
chore(deps): met a jour les paquets de test