<?php
/** Variables : loans, late_count, running_count, filters, pagination, flash, csrf_token */
$loans = $loans ?? [];
$filters = $filters ?? ['q' => '', 'status' => '', 'period' => '30'];
$this->layout('layouts/app', ['active' => 'emprunts', 'flash' => $flash ?? null]);
$this->start('title'); ?>Emprunts<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Emprunts<?php $this->stop();
?>
    <div class="page-head">
        <div><h1>Emprunts</h1><p><?= $e($running_count ?? 86) ?> en cours · <?= $e($late_count ?? 7) ?> en retard</p></div>
        <a class="btn btn-primary" href="<?= $e($base_url) ?>emprunts/nouveau">Nouvel emprunt</a>
    </div>
    <form class="filters" method="get" action="<?= $e($base_url) ?>emprunts">
        <div class="field grow"><label for="q">Rechercher</label><input class="input" id="q" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Adhérent ou livre"></div>
        <?= $this->ui('field', ['name' => 'status', 'label' => 'Statut', 'opts' => ['options' => ['' => 'Tous', 'running' => 'En cours', 'late' => 'En retard', 'returned' => 'Rendus'], 'value' => $filters['status'] ?? '']]) ?>
        <?= $this->ui('field', ['name' => 'period', 'label' => 'Période', 'opts' => ['options' => ['all' => 'Tous', '7' => '7 derniers jours', '30' => '30 derniers jours', '365' => '12 derniers mois'], 'value' => $filters['period'] ?? '30']]) ?>
        <?= $this->ui('filters_actions', ['reset_url' => $base_url . 'emprunts']) ?>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>N°</th><th>Adhérent</th><th>Livres</th><th>Emprunté le</th><th>Retour prévu ↑</th><th>Statut</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($loans as $l): ?>
            <?php $lateDays = (int) ($l['late_days'] ?? 0); ?>
            <tr>
                <td><?= $e($l['number']) ?></td><td><strong><?= $e($l['member']) ?></strong></td><td><?= $e($l['books']) ?></td><td><?= $e($l['date']) ?></td><td><?= $e($l['due']) ?></td>
                <td>
                    <?php if (!empty($l['returned'])): ?>
                        <?= $this->ui('badge', ['text' => 'Rendu', 'kind' => 'success']) ?>
                    <?php elseif ($lateDays > 0): ?>
                        <?= $this->ui('badge', ['text' => 'Retard : ' . $lateDays . ($lateDays > 1 ? ' jours' : ' jour'), 'kind' => 'danger']) ?>
                    <?php else: ?>
                        <?= $this->ui('badge', ['text' => 'En cours']) ?>
                    <?php endif; ?>
                </td>
                <td class="actions">
                    <a class="btn btn-link" href="<?= $e($base_url) ?>emprunts/<?= $e($l['number']) ?>">Voir</a>
                    <?php if (empty($l['returned'])): ?>
                        <form class="inline-form" method="post" action="<?= $e($base_url) ?>emprunts/<?= $e($l['number']) ?>/retour">
                            <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
                            <button class="btn" type="submit">Retour</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$loans): ?>
            <tr><td colspan="7" class="muted">Aucun emprunt ne correspond à ces critères.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <?= $this->ui('pager', ['p' => $pagination ?? ['from' => 0, 'to' => 0, 'total' => 0, 'noun' => 'emprunts', 'pages' => 1, 'current' => 1]]) ?>
