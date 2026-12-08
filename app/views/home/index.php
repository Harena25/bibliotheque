<?php
/** Accueil rôle Utilisateur. Variables : current_user, late_count, today_count, returns_today, today */
$current_user = $current_user ?? ['name' => 'Giovanni R.', 'initials' => 'GR', 'role' => 'utilisateur'];
$returns_today = $returns_today ?? [
    ['member' => 'Rakoto Jean', 'book' => 'Le Petit Prince', 'number' => 'EMP-0398'],
    ['member' => 'Andriamanana Lova', 'book' => 'Madame Bovary', 'number' => 'EMP-0399'],
    ['member' => 'Randria Faly', 'book' => 'Candide', 'number' => 'EMP-0400'],
    ['member' => 'Razafy Hery', 'book' => 'Notre-Dame de Paris', 'number' => 'EMP-0402'],
];
$late = (int) ($late_count ?? 7);
$firstName = explode(' ', (string) $current_user['name'])[0];
$this->layout('layouts/app', ['current_user' => $current_user]);
$this->start('title'); ?>Accueil<?php $this->stop();
?>
    <div class="page-head"><div>
        <h1>Bonjour <?= $e($firstName) ?></h1>
        <p><?= $e($today ?? 'Lundi 7 décembre 2026') ?> · <?= $e($today_count ?? 12) ?> retours attendus aujourd'hui</p>
    </div></div>
    <?php if ($late > 0): ?><?= $this->ui('alert', ['kind' => 'error', 'text' => $late . ' emprunts sont en retard — pensez à relancer les adhérents.']) ?><?php endif; ?>
    <div class="grid grid-3 mb">
        <div class="card"><h3>Nouvel emprunt</h3><p class="muted">Choisir un adhérent puis ajouter des livres.</p><a class="btn btn-primary" href="<?= $e($base_url) ?>emprunts/nouveau">Commencer</a></div>
        <div class="card"><h3>Enregistrer un retour</h3><p class="muted">Rechercher l'emprunt par adhérent ou par livre.</p><a class="btn" href="<?= $e($base_url) ?>emprunts">Enregistrer</a></div>
        <div class="card"><h3>Nouvel adhérent</h3><p class="muted">Inscrire un lecteur et lui créer une carte.</p><a class="btn" href="<?= $e($base_url) ?>adherents/nouveau">Inscrire</a></div>
    </div>
    <h2 class="mb">Retours attendus aujourd'hui</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>Adhérent</th><th>Livre</th><th>Emprunt n°</th><th>Statut</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($returns_today as $r): ?>
            <tr>
                <td><?= $e($r['member']) ?></td><td><?= $e($r['book']) ?></td><td><?= $e($r['number']) ?></td>
                <td><?= $this->ui('badge', ['text' => "Retour aujourd'hui"]) ?></td>
                <td><form class="inline-form" method="post" action="<?= $e($base_url) ?>emprunts/<?= $e($r['number']) ?>/retour"><button class="btn" type="submit">Enregistrer le retour</button></form></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
