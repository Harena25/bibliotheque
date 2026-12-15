<?php
/** Variables (fournies par AdherentController::index) : members [{id,name,email,phone,loans,joined}], total, filters {q,status,sort}, pagination */
/**
 * @var \App\Utils\View $this
 * @var \Closure        $e
 * @var string          $base_url
 * @var array<int, array<string, mixed>> $members
 */
$members = $members ?? [];
$filters = $filters ?? [];
$total = $total ?? count($members);
$sortLabels = ['name' => 'triés par nom', '-name' => 'triés par nom (Z → A)', '-joined' => 'les plus récents d\'abord'];
$canDelete = in_array($current_user['role'] ?? 'gestionnaire', ['administrateur', 'gestionnaire'], true);
$this->layout('layouts/app', ['active' => 'adherents', 'flash' => $flash ?? null]);
$this->start('title'); ?>Adhérents<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Adhérents<?php $this->stop();
?>
    <div class="page-head">
        <div><h1>Adhérents</h1><p><?= $e($total) ?> adhérent<?= $total > 1 ? 's' : '' ?> · <?= $e($sortLabels[$filters['sort'] ?? 'name'] ?? $sortLabels['name']) ?></p></div>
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
        <?php if (!$members): ?>
            <tr><td colspan="6" class="muted">Aucun adhérent ne correspond à votre recherche.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <?= $this->ui('pager', ['p' => $pagination ?? ['from' => $total > 0 ? 1 : 0, 'to' => count($members), 'total' => $total, 'noun' => 'adhérents', 'pages' => 1, 'current' => 1]]) ?>
<?php $this->start('modals'); ?>
    <?php if ($canDelete): ?>
    <div class="backdrop" id="modal-delete" hidden role="dialog" aria-modal="true" aria-labelledby="modal-delete-title">
        <div class="modal">
            <h2 id="modal-delete-title">Supprimer cet adhérent ?</h2>
            <p>« <span data-modal-target>—</span> » sera supprimé définitivement. Ses emprunts passés restent visibles dans l'historique des emprunts.</p>
            <div class="alert alert-warn">Cette action est irréversible. Impossible si l'adhérent a un emprunt en cours.</div>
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
