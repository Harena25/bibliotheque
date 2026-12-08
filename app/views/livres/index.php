<?php
/** Variables : books [{id,title,author,category,isbn,available,copies}], total_titles, total_copies, filters, categories, pagination */
$books = $books ?? [
    ['id' => 1, 'title' => 'Les Misérables', 'author' => 'Victor Hugo', 'category' => 'Roman', 'isbn' => '978-2070409228', 'available' => 0, 'copies' => 3],
    ['id' => 2, 'title' => "L'Étranger", 'author' => 'Albert Camus', 'category' => 'Roman', 'isbn' => '978-2070360024', 'available' => 2, 'copies' => 4],
    ['id' => 3, 'title' => 'Madame Bovary', 'author' => 'Gustave Flaubert', 'category' => 'Roman', 'isbn' => '978-2070413119', 'available' => 1, 'copies' => 2],
    ['id' => 4, 'title' => 'Le Rouge et le Noir', 'author' => 'Stendhal', 'category' => 'Roman', 'isbn' => '978-2253006206', 'available' => 3, 'copies' => 3],
    ['id' => 5, 'title' => 'Germinal', 'author' => 'Émile Zola', 'category' => 'Roman', 'isbn' => '978-2253004226', 'available' => 0, 'copies' => 2],
    ['id' => 6, 'title' => 'Notre-Dame de Paris', 'author' => 'Victor Hugo', 'category' => 'Roman', 'isbn' => '978-2253009689', 'available' => 2, 'copies' => 2],
    ['id' => 7, 'title' => 'Candide', 'author' => 'Voltaire', 'category' => 'Roman', 'isbn' => '978-2035834195', 'available' => 1, 'copies' => 3],
];
$filters = $filters ?? [];
$categories = $categories ?? ['' => 'Toutes', 'histoire' => 'Histoire', 'jeunesse' => 'Jeunesse', 'poesie' => 'Poésie', 'roman' => 'Roman', 'sciences' => 'Sciences'];
$isStaff = in_array($current_user['role'] ?? 'gestionnaire', ['administrateur', 'gestionnaire'], true);
$query = (string) ($filters['q'] ?? '');
$this->layout('layouts/app', ['active' => 'livres']);
$this->start('title'); ?>Livres<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Livres<?php $this->stop();
?>
    <div class="page-head">
        <div><h1>Livres</h1>
            <p><?php if ($query !== ''): ?>Recherche : « <?= $e($query) ?> » · <?= count($books) ?> résultat<?= count($books) > 1 ? 's' : '' ?><?php else: ?><?= $e($total_titles ?? 128) ?> titres · <?= $e($total_copies ?? 870) ?> exemplaires<?php endif; ?></p></div>
        <?php if ($isStaff): ?><div class="page-actions"><a class="btn" href="<?= $e($base_url) ?>categories">Gérer les catégories</a><a class="btn btn-primary" href="<?= $e($base_url) ?>livres/nouveau">Nouveau livre</a></div><?php endif; ?>
    </div>
    <form class="filters" method="get" action="<?= $e($base_url) ?>livres">
        <div class="field grow"><label for="q">Rechercher</label><input class="input" id="q" name="q" value="<?= $e($query) ?>" placeholder="Titre, auteur ou ISBN"></div>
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
            <thead><tr><th>Titre ↑</th><th>Auteur</th><th>Catégorie</th><th>ISBN</th><th>Disponibles</th><th>État</th><th class="actions">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($books as $b): ?>
                <tr>
                    <td><strong><?= $e($b['title']) ?></strong></td><td><?= $e($b['author']) ?></td><td><?= $e($b['category']) ?></td><td><?= $e($b['isbn']) ?></td>
                    <td><?= $e($b['available']) ?> / <?= $e($b['copies']) ?></td>
                    <td><?= $this->ui('badge', ['text' => $b['available'] > 0 ? 'Disponible' : 'Tous sortis', 'kind' => $b['available'] > 0 ? 'success' : 'danger']) ?></td>
                    <td class="actions"><a class="btn btn-link" href="<?= $e($base_url) ?>livres/<?= $e($b['id']) ?>">Voir</a><?php if ($isStaff): ?><a class="btn" href="<?= $e($base_url) ?>livres/<?= $e($b['id']) ?>/modifier">Modifier</a><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?= $this->ui('pager', ['p' => $pagination ?? ['from' => 1, 'to' => 7, 'total' => 41, 'noun' => 'romans', 'pages' => 6, 'current' => 1]]) ?>
    <?php endif; ?>
