<?php
/** Variables : members [{id,name,email,phone,loans,joined}], total, filters {q,status,sort}, flash, pagination */
$members = $members ?? [
    ['id' => 1, 'name' => 'Andriamanana Lova', 'email' => 'lova.a@mail.mg', 'phone' => '034 11 222 33', 'loans' => 1, 'joined' => '02/02/2025'],
    ['id' => 2, 'name' => 'Rabe Tiana', 'email' => 'tiana.rabe@mail.mg', 'phone' => '032 45 678 90', 'loans' => 0, 'joined' => '18/04/2025'],
    ['id' => 128, 'name' => 'Rakoto Jean', 'email' => 'rakoto.jean@mail.mg', 'phone' => '034 12 345 67', 'loans' => 2, 'joined' => '14/03/2025'],
    ['id' => 4, 'name' => 'Randria Faly', 'email' => 'faly.r@mail.mg', 'phone' => '033 98 765 43', 'loans' => 0, 'joined' => '09/06/2025'],
    ['id' => 5, 'name' => 'Rasoa Mialy', 'email' => 'mialy.rasoa@mail.mg', 'phone' => '034 55 444 33', 'loans' => 1, 'joined' => '21/07/2025'],
    ['id' => 6, 'name' => 'Razafy Hery', 'email' => 'hery.razafy@mail.mg', 'phone' => '032 10 203 04', 'loans' => 3, 'joined' => '30/08/2025'],
    ['id' => 7, 'name' => 'Rova Nirina', 'email' => 'nirina.rova@mail.mg', 'phone' => '034 77 888 99', 'loans' => 0, 'joined' => '11/10/2025'],
];
$filters = $filters ?? [];
$canDelete = in_array($current_user['role'] ?? 'gestionnaire', ['administrateur', 'gestionnaire'], true);
$this->layout('layouts/app', ['active' => 'adherents']);
$this->start('title'); ?>Adhérents<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Adhérents<?php $this->stop();
?>
    <div class="page-head">
        <div><h1>Adhérents</h1><p><?= $e($total ?? 52) ?> adhérents · triés par nom</p></div>
        <a class="btn btn-primary" href="<?= $e($base_url) ?>adherents/nouveau">Nouvel adhérent</a>
    </div>
    <form class="filters" method="get" action="<?= $e($base_url) ?>adherents">
        <div class="field grow"><label for="q">Rechercher</label><input class="input" id="q" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Nom, e-mail ou téléphone"></div>
        <?= $this->ui('field', ['name' => 'status', 'label' => 'Statut', 'opts' => ['options' => ['' => 'Tous', 'active' => 'Avec emprunt en cours', 'none' => 'Sans emprunt'], 'value' => $filters['status'] ?? '']]) ?>
        <?= $this->ui('field', ['name' => 'sort', 'label' => 'Trier par', 'opts' => ['options' => ['name' => 'Nom (A → Z)', '-name' => 'Nom (Z → A)', '-joined' => 'Plus récents'], 'value' => $filters['sort'] ?? 'name']]) ?>
        <?= $this->ui('filters_actions', ['reset_url' => $base_url . 'adherents']) ?>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>Nom ↑</th><th>E-mail</th><th>Téléphone</th><th>Emprunts en cours</th><th>Inscription</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($members as $m): ?>
            <tr>
                <td><strong><?= $e($m['name']) ?></strong></td><td><?= $e($m['email']) ?></td><td><?= $e($m['phone']) ?></td>
                <td><?php if ($m['loans'] == 0): ?>—<?php else: ?><?= $this->ui('badge', ['text' => $m['loans'] . ' en cours', 'kind' => $m['loans'] >= 3 ? 'warn' : '']) ?><?php endif; ?></td>
                <td><?= $e($m['joined']) ?></td>
                <td class="actions">
                    <a class="btn btn-link" href="<?= $e($base_url) ?>adherents/<?= $e($m['id']) ?>">Voir</a>
                    <a class="btn" href="<?= $e($base_url) ?>adherents/<?= $e($m['id']) ?>/modifier">Modifier</a>
                    <?php if ($canDelete): ?><button class="btn btn-danger" type="button" data-modal-open="modal-delete" data-modal-name="<?= $e($m['name']) ?>" data-modal-action="<?= $e($base_url) ?>adherents/<?= $e($m['id']) ?>/supprimer">Supprimer</button><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?= $this->ui('pager', ['p' => $pagination ?? ['from' => 1, 'to' => 7, 'total' => 52, 'noun' => 'adhérents', 'pages' => 6, 'current' => 1]]) ?>
<?php $this->start('modals'); ?>
    <?php if ($canDelete): ?>
    <div class="backdrop" id="modal-delete" hidden role="dialog" aria-modal="true" aria-labelledby="modal-delete-title">
        <div class="modal">
            <h2 id="modal-delete-title">Supprimer cet adhérent ?</h2>
            <p>« <span data-modal-target>—</span> » sera déplacé dans la corbeille. Ses emprunts passés restent visibles dans l'historique.</p>
            <div class="alert alert-warn">Un administrateur peut le restaurer depuis la corbeille. Impossible si l'adhérent a un emprunt en cours.</div>
            <form method="post" action="">
                <div class="btns">
                    <button class="btn" type="button" data-modal-close>Annuler</button>
                    <button class="btn btn-danger" type="submit" data-submit>Oui, supprimer</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
<?php $this->stop(); ?>
