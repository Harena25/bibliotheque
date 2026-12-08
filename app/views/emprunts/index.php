<?php
/** Variables : loans [{number,member,books,date,due,late_days}], late_count, running_count, filters, pagination */
$loans = $loans ?? [
    ['number' => 'EMP-0398', 'member' => 'Rasoa Mialy', 'books' => 'Cosmos', 'date' => '12/11/2026', 'due' => '26/11/2026', 'late_days' => 11],
    ['number' => 'EMP-0401', 'member' => 'Razafy Hery', 'books' => 'Germinal, Candide', 'date' => '15/11/2026', 'due' => '29/11/2026', 'late_days' => 8],
    ['number' => 'EMP-0403', 'member' => 'Rabe Tiana', 'books' => 'Les Misérables', 'date' => '18/11/2026', 'due' => '02/12/2026', 'late_days' => 5],
    ['number' => 'EMP-0405', 'member' => 'Andriamanana Lova', 'books' => 'Sapiens', 'date' => '19/11/2026', 'due' => '03/12/2026', 'late_days' => 4],
    ['number' => 'EMP-0406', 'member' => 'Randria Faly', 'books' => "L'Étranger", 'date' => '20/11/2026', 'due' => '04/12/2026', 'late_days' => 3],
];
$filters = $filters ?? ['status' => 'late', 'period' => '30'];
$this->layout('layouts/app', ['active' => 'emprunts']);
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
        <?= $this->ui('field', ['name' => 'period', 'label' => 'Période', 'opts' => ['options' => ['7' => '7 derniers jours', '30' => '30 derniers jours', '365' => '12 derniers mois'], 'value' => $filters['period'] ?? '30']]) ?>
        <?= $this->ui('filters_actions', ['reset_url' => $base_url . 'emprunts']) ?>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>N°</th><th>Adhérent</th><th>Livres</th><th>Emprunté le</th><th>Retour prévu ↑</th><th>Statut</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($loans as $l): ?>
            <?php $lateDays = (int) ($l['late_days'] ?? 0); ?>
            <tr>
                <td><?= $e($l['number']) ?></td><td><strong><?= $e($l['member']) ?></strong></td><td><?= $e($l['books']) ?></td><td><?= $e($l['date']) ?></td><td><?= $e($l['due']) ?></td>
                <td><?= $lateDays > 0 ? $this->ui('badge', ['text' => 'Retard : ' . $lateDays . ($lateDays > 1 ? ' jours' : ' jour'), 'kind' => 'danger']) : $this->ui('badge', ['text' => 'En cours']) ?></td>
                <td class="actions"><a class="btn btn-link" href="<?= $e($base_url) ?>emprunts/<?= $e($l['number']) ?>">Voir</a>
                    <form class="inline-form" method="post" action="<?= $e($base_url) ?>emprunts/<?= $e($l['number']) ?>/retour"><button class="btn" type="submit">Retour</button></form></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?= $this->ui('pager', ['p' => $pagination ?? ['from' => 1, 'to' => 5, 'total' => 7, 'noun' => 'emprunts en retard', 'pages' => 6, 'current' => 1]]) ?>
