<?php
$liste = $liste ?? [];
$totalListe = $totalListe ?? 0;
$base_url = $base_url ?? '';
$e = $e ?? function ($str) { return htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$page = $_GET['page'] ?? 1;
$nombrePageMax = $nombrePageMax ?? 1;

$this->layout('layouts/app', ['active' => 'comptes']);
$this->start('title'); ?>Utilisateurs<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Utilisateurs<?php $this->stop();
?>
<div class="page-head">
    <div><h1>Utilisateurs</h1><p><?= $e($totalListe) ?> utilisateur(s)</p></div>
    <a class="btn btn-primary" href="<?= $e($base_url) ?>utilisateurs/nouveau">Nouvel utilisateur</a>
</div>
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
                    <a class="btn btn-danger" href="<?= $e($base_url) ?>utilisateurs/<?= $e($utilisateur['id'] ?? '') ?>/supprimer">Supprimer</a>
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
                <?php if ($page > 1): ?> <li><a href="?page=<?= $page - 1 ?>">Précédent</a></li>
                <?php endif; ?>
                <li><a href="?page=1">1</a></li>
                <!-- <li><a href="?page=2">2</a></li>
                <li><a href="?page=3">3</a></li> -->
                <li><span class="pg">…</span></li>
                <li><a href="?page=<?= $nombrePageMax ?>"><?= $nombrePageMax ?></a></li>
                <?php if ($page < $nombrePageMax): ?><li><a href="?page=<?= $page + 1 ?>">Suivant</a></li><?php endif; ?>
            </ul>
        </div>
<?php endif; ?>
