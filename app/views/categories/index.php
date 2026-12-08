<?php
/** Variables : categories [{id,name,count}], errors {name}, old {name,description} */
$categories = $categories ?? [
    ['id' => 1, 'name' => 'Histoire', 'count' => 14], ['id' => 2, 'name' => 'Jeunesse', 'count' => 22],
    ['id' => 3, 'name' => 'Poésie', 'count' => 9], ['id' => 4, 'name' => 'Roman', 'count' => 41],
    ['id' => 5, 'name' => 'Sciences', 'count' => 18], ['id' => 6, 'name' => 'Société', 'count' => 12],
    ['id' => 7, 'name' => 'Théâtre', 'count' => 7], ['id' => 8, 'name' => 'Voyage', 'count' => 5],
];
$errors = $errors ?? [];
$old = $old ?? [];
$this->layout('layouts/app', ['active' => 'categories']);
$this->start('title'); ?>Catégories<?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>livres">Livres</a> / Catégories<?php $this->stop();
?>
    <div class="page-head"><div><h1>Catégories</h1><p><?= count($categories) ?> catégories · <?= $e($total_titles ?? 128) ?> titres</p></div></div>
    <div class="grid" style="grid-template-columns:2fr 1fr;align-items:start">
        <div class="table-wrap"><table>
            <thead><tr><th>Nom ↑</th><th>Livres</th><th class="actions">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $c): ?>
                <tr><td><?= $e($c['name']) ?></td><td><?= $e($c['count']) ?></td>
                <td class="actions"><a class="btn" href="<?= $e($base_url) ?>categories/<?= $e($c['id']) ?>/modifier">Modifier</a>
                    <form class="inline-form" method="post" action="<?= $e($base_url) ?>categories/<?= $e($c['id']) ?>/supprimer"><button class="btn btn-link" type="submit">Supprimer</button></form></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <form class="card" method="post" action="<?= $e($base_url) ?>categories" novalidate>
            <h3>Nouvelle catégorie</h3>
            <?= $this->ui('field', ['name' => 'name', 'label' => 'Nom', 'opts' => ['value' => $old['name'] ?? '', 'required' => true, 'error' => $errors['name'] ?? null]]) ?>
            <?= $this->ui('field', ['name' => 'description', 'label' => 'Description', 'opts' => ['value' => $old['description'] ?? '', 'placeholder' => 'Courte description (facultatif)']]) ?>
            <div class="page-actions" style="justify-content:flex-end"><button class="btn" type="reset">Annuler</button><button class="btn btn-primary" type="submit" data-submit>Ajouter</button></div>
            <p class="muted small" style="margin-top:14px">Une catégorie qui contient des livres ne peut pas être supprimée.</p>
        </form>
    </div>
