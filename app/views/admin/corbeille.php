<?php
/** Variables : items [{id,name,type,deleted_by,deleted_at}], filters */
$current_user = $current_user ?? ['name' => 'Tendry R.', 'initials' => 'TR', 'role' => 'administrateur'];
$items = $items ?? [
    ['id' => 1, 'name' => 'Rabe Tiana', 'type' => 'Adhérent', 'deleted_by' => 'Harena R.', 'deleted_at' => '07/12/2026 08:15'],
    ['id' => 2, 'name' => 'Germinal (2e éd.)', 'type' => 'Livre', 'deleted_by' => 'Harena R.', 'deleted_at' => '03/12/2026 14:02'],
    ['id' => 3, 'name' => 'BD jeunesse', 'type' => 'Catégorie', 'deleted_by' => 'Tendry R.', 'deleted_at' => '28/11/2026 09:30'],
    ['id' => 4, 'name' => 'Rova Nirina', 'type' => 'Adhérent', 'deleted_by' => 'Giovanni R.', 'deleted_at' => '20/11/2026 16:45'],
];
$filters = $filters ?? [];
$this->layout('layouts/app', ['active' => 'corbeille', 'current_user' => $current_user]);
$this->start('title'); ?>Corbeille<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Administration / Corbeille<?php $this->stop();
?>
    <div class="page-head">
        <div><h1>Corbeille</h1><p>Éléments supprimés logiquement · restauration possible pendant 30 jours</p></div>
        <form method="post" action="<?= $e($base_url) ?>admin/corbeille/vider"><button class="btn" type="submit">Vider les éléments de plus de 30 jours</button></form>
    </div>
    <form class="filters" method="get" action="<?= $e($base_url) ?>admin/corbeille">
        <?= $this->ui('field', ['name' => 'type', 'label' => 'Type', 'opts' => ['options' => ['' => 'Tous', 'adherent' => 'Adhérent', 'livre' => 'Livre', 'categorie' => 'Catégorie'], 'value' => $filters['type'] ?? '']]) ?>
        <?= $this->ui('field', ['name' => 'deleted_by', 'label' => 'Supprimé par', 'opts' => ['options' => ['' => 'Tous'], 'value' => $filters['deleted_by'] ?? '']]) ?>
        <?= $this->ui('filters_actions', ['reset_url' => $base_url . 'admin/corbeille']) ?>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>Élément</th><th>Type</th><th>Supprimé par</th><th>Supprimé le ↓</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($items as $i): ?>
            <tr>
                <td><?= $e($i['name']) ?></td><td><?= $this->ui('badge', ['text' => $i['type']]) ?></td><td><?= $e($i['deleted_by']) ?></td><td><?= $e($i['deleted_at']) ?></td>
                <td class="actions">
                    <form class="inline-form" method="post" action="<?= $e($base_url) ?>admin/corbeille/<?= $e($i['id']) ?>/restaurer"><button class="btn" type="submit">Restaurer</button></form>
                    <form class="inline-form" method="post" action="<?= $e($base_url) ?>admin/corbeille/<?= $e($i['id']) ?>/supprimer"><button class="btn btn-danger" type="submit">Supprimer définitivement</button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$items): ?>
            <tr><td colspan="5" class="muted">La corbeille est vide.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <p class="muted small" style="margin-top:16px">La suppression définitive est refusée si l'élément est encore lié à des emprunts (les données liées ne deviennent jamais orphelines).</p>
