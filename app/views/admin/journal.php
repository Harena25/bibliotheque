<?php
/** Variables : entries [{at,user,action,kind,detail}], total, filters, pagination */
$current_user = $current_user ?? ['name' => 'Tendry R.', 'initials' => 'TR', 'role' => 'administrateur'];
$entries = $entries ?? [
    ['at' => '07/12/2026 08:15', 'user' => 'Harena R.', 'action' => 'Suppression', 'kind' => 'danger', 'detail' => 'Adhérent « Rabe Tiana »'],
    ['at' => '07/12/2026 08:10', 'user' => 'Tendry R.', 'action' => 'Changement de rôle', 'kind' => 'warn', 'detail' => 'Giovanni R. → Gestionnaire'],
    ['at' => '07/12/2026 08:02', 'user' => 'Tendry R.', 'action' => 'Connexion', 'kind' => '', 'detail' => 'Depuis 102.16.x.x'],
    ['at' => '06/12/2026 17:32', 'user' => 'Giovanni R.', 'action' => 'Création', 'kind' => 'success', 'detail' => 'Emprunt EMP-0412 (2 livres)'],
    ['at' => '06/12/2026 16:05', 'user' => 'Giovanni R.', 'action' => 'Retour', 'kind' => 'success', 'detail' => 'Cosmos — EMP-0301'],
    ['at' => '06/12/2026 11:20', 'user' => 'Harena R.', 'action' => 'Modification', 'kind' => '', 'detail' => 'Livre « Sapiens » (exemplaires 4 → 5)'],
    ['at' => '05/12/2026 10:12', 'user' => 'Faly N.', 'action' => 'Connexion refusée', 'kind' => 'danger', 'detail' => 'Compte bloqué 15 min'],
];
$filters = $filters ?? [];
$this->layout('layouts/app', ['active' => 'journal', 'current_user' => $current_user]);
$this->start('title'); ?>Journal des actions<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Administration / Journal<?php $this->stop();
?>
    <div class="page-head"><div><h1>Journal des actions</h1><p>Qui a fait quoi, et quand · <?= $e($total ?? '1 284') ?> entrées</p></div></div>
    <form class="filters" method="get" action="<?= $e($base_url) ?>admin/journal">
        <?= $this->ui('field', ['name' => 'user', 'label' => 'Utilisateur', 'opts' => ['options' => ['' => 'Tous'], 'value' => $filters['user'] ?? '']]) ?>
        <?= $this->ui('field', ['name' => 'action', 'label' => 'Action', 'opts' => ['options' => ['' => 'Toutes'], 'value' => $filters['action'] ?? '']]) ?>
        <?= $this->ui('field', ['name' => 'period', 'label' => 'Période', 'opts' => ['options' => ['7' => '7 derniers jours', '30' => '30 derniers jours', '365' => '12 derniers mois'], 'value' => $filters['period'] ?? '7']]) ?>
        <?= $this->ui('filters_actions', ['reset_url' => $base_url . 'admin/journal']) ?>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>Date et heure ↓</th><th>Utilisateur</th><th>Action</th><th>Détail</th></tr></thead>
        <tbody>
        <?php foreach ($entries as $en): ?>
            <tr><td><?= $e($en['at']) ?></td><td><strong><?= $e($en['user']) ?></strong></td><td><?= $this->ui('badge', ['text' => $en['action'], 'kind' => $en['kind']]) ?></td><td><?= $e($en['detail']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?= $this->ui('pager', ['p' => $pagination ?? ['from' => 1, 'to' => 7, 'total' => '1 284', 'noun' => 'entrées', 'pages' => 6, 'current' => 1]]) ?>
