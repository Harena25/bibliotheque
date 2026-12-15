<?php
$base_url = $base_url ?? '';
$e = $e ?? function ($str) { return htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };

// Donnee chargee
$page = $_GET['page'] ?? 1;
$liste = $liste ?? [];
$totalListe = $totalListe ?? 0;
$nombrePageMax = $nombrePageMax ?? 1;
$listeRole = $listeRole ?? [];

// FILTRE
$recherche = $_GET['recherche'] ?? '';
$role = $_GET['role'] ?? '';
$trieAlphabetique = $_GET['trieAlphabetique'] ?? '';

$this->layout('layouts/app', ['active' => 'comptes']);
$this->start('title'); ?>Utilisateurs<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Utilisateurs<?php $this->stop();
?>
<div class="page-head">
    <div><h1>Utilisateurs</h1><p><?= $e($totalListe) ?> utilisateur(s)</p></div>
    <a class="btn btn-primary" href="<?= $e($base_url) ?>utilisateurs/nouveau">Nouvel utilisateur</a>
</div>

<!-- Version HTML équivalente : -->
<form class="filters" method="get" action="/utilisateurs">
    <div class="field grow">
        <label for="recherche">Rechercher</label>
        <input class="input" id="recherche" name="recherche" value="<?= $recherche ?>" placeholder="Nom, e-mail ou téléphone">
    </div>
    <div class="field">
        <label for="f-status">Role</label>
        <select class="select" id="f-status" name="role">
            <option value="TOUS" <?= $role === 'TOUS' ? 'selected' : '' ?>>TOUS</option>
            <?php foreach ($listeRole as $lRole) { ?>
                <option value="<?= $lRole['nom'] ?>" <?= $role === $lRole['nom'] ? 'selected' : '' ?>><?= $lRole['nom'] ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="field">
        <label for="f-sort">Trier par</label>
        <select class="select" id="f-sort" name="trieAlphabetique">
            <option value="A-Z" <?= $trieAlphabetique === 'A-Z' ? 'selected' : '' ?>>Nom (A → Z)</option>
            <option value="Z-A" <?= $trieAlphabetique === 'Z-A' ? 'selected' : '' ?>>Nom (Z → A)</option>
        </select>
    </div>
    <button class="btn" type="submit">Filtrer</button>
    <a class="btn btn-link" href="/utilisateurs">Réinitialiser</a>
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>ID</th><th>Nom et Prenom</th><th>Email</th><th>Rôle</th><th>Créé le</th><th>Modifié le</th><th class="actions">Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($liste as $utilisateur): ?>
            <tr>
                <td><?= $e($utilisateur['id'] ?? '') ?></td>
                <td><?= $e($utilisateur['nom'] ?? '') ?> <?= $e($utilisateur['prenom'] ?? '') ?></td>
                <td><?= $e($utilisateur['email'] ?? '') ?></td>
                <td><?= $e($utilisateur['nom_role'] ?? '') ?></td>
                <td><?= $e($utilisateur['date_creation'] ?? '') ?></td>
                <td><?= $e($utilisateur['date_modification']) ?? 'Non modifié' ?></td>
                <td class="actions">
                    <a class="btn btn-link" href="<?= $e($base_url) ?>utilisateurs/<?= $e($utilisateur['id'] ?? '') ?>">Détail</a>
                    <a class="btn" href="<?= $e($base_url) ?>utilisateurs/<?= $e($utilisateur['id'] ?? '') ?>/modifier">Modifier</a>
                    <form class="inline-form" method="post" action="<?= $e($base_url) ?>utilisateurs/<?= $e($utilisateur['id'] ?? '') ?>/supprimer" data-confirm="Êtes-vous sûr de vouloir supprimer cet utilisateur ?">
                        <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
                        <button class="btn btn-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if ($liste === []): ?>
            <tr><td colspan="5" class="muted">Aucun utilisateur enregistré.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php if ($liste !== []): ?>
        <!-- <?= $this->ui('pager', ['p' => $pagination ?? ['from' => 1, 'to' => 7, 'total' => 52, 'noun' => 'adhérents', 'pages' => 6, 'current' => 1]]) ?> -->
        <div class="pager">
            <span>Page actuelle : <?= $page ?> sur <?= $nombrePageMax ?></span>
            <ul>
                <?php if ($page > 1): ?> <li><a href="?page=<?= $page - 1 ?>&recherche=<?= $recherche ?>&role=<?= $role ?>&trieAlphabetique=<?= $trieAlphabetique ?>">Précédent</a></li>
                <?php endif; ?>
                <li><a href="?page=1&recherche=<?= $recherche ?>&role=<?= $role ?>&trieAlphabetique=<?= $trieAlphabetique ?>">1</a></li>
                <li><span class="pg">…</span></li>
                <li><a href="?page=<?= $nombrePageMax ?>&recherche=<?= $recherche ?>&role=<?= $role ?>&trieAlphabetique=<?= $trieAlphabetique ?>"><?= $nombrePageMax ?></a></li>
                <?php if ($page < $nombrePageMax): ?><li><a href="?page=<?= $page + 1 ?>&recherche=<?= $recherche ?>&role=<?= $role ?>&trieAlphabetique=<?= $trieAlphabetique ?>">Suivant</a></li><?php endif; ?>
            </ul>
        </div>
<?php endif; ?>
