<?php
/** Variables : period (7|30|365), late_count, monthly [{l,v}], top_books, recent_loans, as_of */
$period = (string) ($period ?? '30');
$periodLabels = ['7' => '7 derniers jours', '30' => '30 derniers jours', '365' => '12 derniers mois'];
$monthly = $monthly ?? [
    ['l' => 'J', 'v' => 55], ['l' => 'F', 'v' => 65], ['l' => 'M', 'v' => 78], ['l' => 'A', 'v' => 70], ['l' => 'M', 'v' => 62], ['l' => 'J', 'v' => 48],
    ['l' => 'J', 'v' => 42], ['l' => 'A', 'v' => 46], ['l' => 'S', 'v' => 85], ['l' => 'O', 'v' => 98], ['l' => 'N', 'v' => 102], ['l' => 'D', 'v' => 90],
];
$top_books = $top_books ?? [
    ['title' => 'Le Petit Prince', 'count' => 24], ['title' => 'Sapiens', 'count' => 19], ['title' => "L'Étranger", 'count' => 15],
    ['title' => 'Les Misérables', 'count' => 12], ['title' => 'Cosmos', 'count' => 9],
];
$recent_loans = $recent_loans ?? [
    ['member' => 'Rakoto Jean', 'books' => 'Le Petit Prince, Sapiens', 'date' => '05/12/2026', 'due' => '19/12/2026', 'late' => false],
    ['member' => 'Rasoa Mialy', 'books' => 'Cosmos', 'date' => '12/11/2026', 'due' => '26/11/2026', 'late' => true],
];
$late = (int) ($late_count ?? 7);
$topMax = max(1, (int) ($top_books[0]['count'] ?? 1));
$lastMonth = count($monthly) - 1;
$this->layout('layouts/app', ['active' => 'dashboard']);
$this->start('title'); ?>Tableau de bord<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Tableau de bord<?php $this->stop();
?>
    <div class="page-head">
        <div><h1>Tableau de bord</h1><p>Données au <?= $e($as_of ?? '07/12/2026 à 08:00') ?> · Période : <?= $e($periodLabels[$period] ?? '') ?></p></div>
        <div class="page-actions">
            <nav class="segmented" aria-label="Période">
                <a href="?period=7" class="<?= $period === '7' ? 'active' : '' ?>">7 jours</a>
                <a href="?period=30" class="<?= $period === '30' ? 'active' : '' ?>">30 jours</a>
                <a href="?period=365" class="<?= $period === '365' ? 'active' : '' ?>">12 mois</a>
            </nav>
            <a class="btn" href="<?= $e($base_url) ?>adherents/nouveau">Nouvel adhérent</a>
            <a class="btn btn-primary" href="<?= $e($base_url) ?>emprunts/nouveau">Nouvel emprunt</a>
        </div>
    </div>
    <?php if ($late > 0): ?><?= $this->ui('alert', ['kind' => 'error', 'text' => $late . ' emprunts sont en retard — Voir la liste des retards']) ?><?php endif; ?>
    <div class="grid grid-4 mb">
        <div class="card stat"><div class="muted">Emprunts en cours</div><div class="big-number">86</div><div class="muted small">+12 par rapport au mois précédent</div></div>
        <div class="card stat"><div class="muted">Emprunts en retard</div><div class="big-number"><?= $late ?></div><div class="muted small">dont 3 de plus de 15 jours</div></div>
        <div class="card stat"><div class="muted">Adhérents actifs</div><div class="big-number">342</div><div class="muted small">12 nouveaux sur la période</div></div>
        <div class="card stat"><div class="muted">Livres sortis</div><div class="big-number">31 %</div><div class="muted small">268 exemplaires sur 870</div></div>
    </div>
    <div class="grid grid-2-1 mb">
        <div class="card">
            <h3>Emprunts par mois</h3>
            <div class="muted small">Histogramme · 12 derniers mois</div>
            <div class="bars" role="img" aria-label="Emprunts par mois">
                <?php foreach ($monthly as $idx => $m): ?><div class="bar<?= $idx === $lastMonth ? ' current' : '' ?>"><i style="height:<?= (int) $m['v'] ?>%" title="<?= $e($m['v']) ?>"></i><?= $e($m['l']) ?></div><?php endforeach; ?>
            </div>
        </div>
        <div class="card">
            <h3>Top 5 des livres empruntés</h3>
            <ol class="rank">
                <?php foreach ($top_books as $b): ?>
                    <li><div class="row"><span><?= $e($b['title']) ?></span><span><?= $e($b['count']) ?> emprunts</span></div><div class="meter" style="width:<?= (int) round($b['count'] / $topMax * 100) ?>%"></div></li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
    <h2 class="mb">Derniers emprunts</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>Adhérent</th><th>Livres</th><th>Date d'emprunt</th><th>Retour prévu</th><th>Statut</th></tr></thead>
        <tbody>
        <?php foreach ($recent_loans as $l): ?>
            <tr><td><?= $e($l['member']) ?></td><td><?= $e($l['books']) ?></td><td><?= $e($l['date']) ?></td><td><?= $e($l['due']) ?></td><td><?= $this->ui('badge', ['text' => $l['late'] ? 'En retard' : 'En cours', 'kind' => $l['late'] ? 'danger' : '']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
