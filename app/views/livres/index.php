<?php
$base_url = $base_url ?? '/';
$e = $e ?? function ($str) { return htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
/** Variables : books [{id,title,author,category,available,copies}], total, total_titles, total_copies, filters {q,category,availability,sort}, categories {id: nom}, pagination, flash */
$books = $books ?? [
    ['id' => 1, 'title' => 'Les Misérables', 'author' => 'Victor Hugo', 'category' => 'Roman', 'available' => 0, 'copies' => 3],
    ['id' => 2, 'title' => "L'Étranger", 'author' => 'Albert Camus', 'category' => 'Roman', 'available' => 2, 'copies' => 4],
    ['id' => 3, 'title' => 'Madame Bovary', 'author' => 'Gustave Flaubert', 'category' => 'Roman', 'available' => 1, 'copies' => 2],
    ['id' => 4, 'title' => 'Le Rouge et le Noir', 'author' => 'Stendhal', 'category' => 'Roman', 'available' => 3, 'copies' => 3],
    ['id' => 5, 'title' => 'Germinal', 'author' => 'Émile Zola', 'category' => 'Roman', 'available' => 0, 'copies' => 2],
    ['id' => 6, 'title' => 'Notre-Dame de Paris', 'author' => 'Victor Hugo', 'category' => 'Roman', 'available' => 2, 'copies' => 2],
    ['id' => 7, 'title' => 'Candide', 'author' => 'Voltaire', 'category' => 'Roman', 'available' => 1, 'copies' => 3],
];
$filters = $filters ?? [];
$categories = $categories ?? ['' => 'Toutes', 'histoire' => 'Histoire', 'jeunesse' => 'Jeunesse', 'poesie' => 'Poésie', 'roman' => 'Roman', 'sciences' => 'Sciences'];
$isStaff = in_array($current_user['role'] ?? 'gestionnaire', ['administrateur', 'gestionnaire'], true);
$query = (string) ($filters['q'] ?? '');
$this->layout('layouts/app', ['active' => 'livres', 'flash' => $flash ?? null]);
$this->start('title'); ?>Livres<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Livres<?php $this->stop();
?>
    <div class="page-head">
        <div><h1>Livres</h1>
            <p><?php if ($query !== ''): ?>Recherche : « <?= $e($query) ?> » · <?= $e($total ?? count($books)) ?> résultat<?= ($total ?? count($books)) > 1 ? 's' : '' ?><?php else: ?><?= $e($total_titles ?? 128) ?> titres · <?= $e($total_copies ?? 870) ?> exemplaires<?php endif; ?></p></div>
        <?php if ($isStaff): ?><div class="page-actions"><a class="btn" href="<?= $e($base_url) ?>categories">Gérer les catégories</a><a class="btn btn-primary" href="<?= $e($base_url) ?>livres/nouveau">Nouveau livre</a></div><?php endif; ?>
    </div>
    <form class="filters" method="get" action="<?= $e($base_url) ?>livres">
        <div class="field grow"><label for="q">Rechercher</label><input class="input" id="q" name="q" value="<?= $e($query) ?>" placeholder="Titre ou auteur"></div>
        <?= $this->ui('field', ['name' => 'category', 'label' => 'Catégorie', 'opts' => ['options' => $categories, 'value' => $filters['category'] ?? '']]) ?>
        <?= $this->ui('field', ['name' => 'availability', 'label' => 'Disponibilité', 'opts' => ['options' => ['' => 'Toutes', 'available' => 'Disponibles', 'out' => 'Tous sortis'], 'value' => $filters['availability'] ?? '']]) ?>
        <?= $this->ui('field', ['name' => 'sort', 'label' => 'Trier par', 'opts' => ['options' => ['title' => 'Titre (A → Z)', '-title' => 'Titre (Z → A)', 'author' => 'Auteur'], 'value' => $filters['sort'] ?? 'title']]) ?>
        <?= $this->ui('filters_actions', ['reset_url' => $base_url . 'livres']) ?>
    </form>
    <?php if (count($books) === 0): ?>
        <div class="center-card"><div>
            <div class="empty-icon"></div>
            <h3>Aucun livre ne correspond à votre recherche</h3>
            <p>Vérifiez l'orthographe ou retirez certains filtres.</p>
            <div class="btns"><a class="btn" href="<?= $e($base_url) ?>livres">Réinitialiser les filtres</a><?php if ($isStaff): ?><a class="btn btn-primary" href="<?= $e($base_url) ?>livres/nouveau">Ajouter un livre</a><?php endif; ?></div>
        </div></div>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Titre ↑</th><th>Auteur</th><th>Catégories</th><th>Disponibles</th><th>État</th><th class="actions">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($books as $b): ?>
                <tr>
                    <td><strong><?= $e($b['title']) ?></strong></td><td><?= $e($b['author']) ?></td><td><?= $e($b['category']) ?></td>
                    <td><?= $e($b['available']) ?> / <?= $e($b['copies']) ?></td>
                    <td><?= $this->ui('badge', ['text' => $b['available'] > 0 ? 'Disponible' : 'Tous sortis', 'kind' => $b['available'] > 0 ? 'success' : 'danger']) ?></td>
                    <td class="actions"><a class="btn btn-link" href="<?= $e($base_url) ?>livres/<?= $e($b['id']) ?>">Voir</a><?php if ($isStaff): ?><a class="btn" href="<?= $e($base_url) ?>livres/<?= $e($b['id']) ?>/modifier">Modifier</a><button class="btn btn-danger" type="button" data-modal-open="modal-delete" data-modal-name="<?= $e($b['title']) ?>" data-modal-action="<?= $e($base_url) ?>livres/<?= $e($b['id']) ?>/supprimer">Supprimer</button><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?= $this->ui('pager', ['p' => $pagination ?? ['from' => 1, 'to' => 7, 'total' => 41, 'noun' => 'livres', 'pages' => 6, 'current' => 1]]) ?>
    <?php endif; ?>
<?php $this->start('modals'); ?>
    <?php if ($isStaff): ?>
    <div class="backdrop" id="modal-delete" hidden role="dialog" aria-modal="true" aria-labelledby="modal-delete-title">
        <div class="modal">
            <h2 id="modal-delete-title">Supprimer ce livre ?</h2>
            <p>« <span data-modal-target>—</span> » sera supprimé définitivement.</p>
            <div class="alert alert-warn">Cette action est irréversible. Impossible si le livre apparaît dans un emprunt (en cours ou passé).</div>
            <form method="post" action="">
                <div class="btns"><button class="btn" type="button" data-modal-close>Annuler</button><button class="btn btn-danger" type="submit" data-submit>Oui, supprimer</button></div>
            </form>
        </div>
    </div>
    <?php endif; ?>
<?php $this->stop(); ?>
