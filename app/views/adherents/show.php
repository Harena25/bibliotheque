<?php
/** Variables : member {id,name,number,joined,email,phone,address,card,total,late}, current_loans, history */
/** Variables (fournies par AdherentController::index) : members [{id,name,email,phone,loans,joined}], total, filters {q,status,sort}, pagination */
/**
 * @var \App\Utils\View $this
 * @var \Closure        $e
 * @var string          $base_url
 * @var array<int, array<string, mixed>> $members
 */
$member = $member ?? ['id' => 128, 'name' => 'Rakoto Jean', 'number' => 128, 'joined' => '14/03/2025', 'email' => 'rakoto.jean@mail.mg', 'phone' => '034 12 345 67', 'address' => 'Lot II A 45, Antananarivo', 'card' => 'ADH-2025-0128', 'total' => 14, 'late' => 1];
$current_loans = $current_loans ?? [
    ['book' => 'Le Petit Prince', 'number' => 'EMP-0412', 'date' => '05/12/2026', 'due' => '19/12/2026'],
    ['book' => 'Sapiens', 'number' => 'EMP-0412', 'date' => '05/12/2026', 'due' => '19/12/2026'],
];
$history = $history ?? [
    ['book' => "L'Étranger", 'number' => 'EMP-0377', 'date' => '02/10/2026', 'returned' => '20/10/2026', 'late' => true],
    ['book' => 'Cosmos', 'number' => 'EMP-0301', 'date' => '14/08/2026', 'returned' => '25/08/2026', 'late' => false],
];
$this->layout('layouts/app', ['active' => 'adherents']);
$this->start('title'); ?><?= $e($member['name']) ?><?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>adherents">Adhérents</a> / <?= $e($member['name']) ?><?php $this->stop();
?>
    <div class="page-head">
        <div><h1><?= $e($member['name']) ?></h1><p>Adhérent n° <?= $e($member['number']) ?> · inscrit le <?= $e($member['joined']) ?></p></div>
        <div class="page-actions">
            <a class="btn btn-link" href="<?= $e($base_url) ?>adherents">← Retour à la liste</a>
            <button class="btn btn-danger" type="button" data-modal-open="modal-delete" data-modal-name="<?= $e($member['name']) ?>" data-modal-action="<?= $e($base_url) ?>adherents/<?= $e($member['id']) ?>/supprimer">Supprimer</button>
            <a class="btn" href="<?= $e($base_url) ?>adherents/<?= $e($member['id']) ?>/modifier">Modifier</a>
            <a class="btn btn-primary" href="<?= $e($base_url) ?>emprunts/nouveau?adherent=<?= $e($member['id']) ?>">Nouvel emprunt</a>
        </div>
    </div>
    <div class="grid mb" style="grid-template-columns:2fr 1fr 1fr 1fr">
        <div class="card" style="grid-row:span 2">
            <h3>Coordonnées</h3>
            <dl class="kv">
                <div><dt>E-mail</dt><dd><?= $e($member['email']) ?></dd></div>
                <div><dt>Adresse</dt><dd><?= $e($member['address']) ?></dd></div>
                <div><dt>Téléphone</dt><dd><?= $e($member['phone']) ?></dd></div>
                <div><dt>N° de carte</dt><dd><?= $e($member['card']) ?></dd></div>
            </dl>
        </div>
        <div class="card stat"><div class="muted">En cours</div><div class="big-number"><?= count($current_loans) ?></div><div class="muted small">emprunts</div></div>
        <div class="card stat"><div class="muted">Total</div><div class="big-number"><?= $e($member['total']) ?></div><div class="muted small">emprunts depuis l'inscription</div></div>
        <div class="card stat"><div class="muted">Retards</div><div class="big-number"><?= $e($member['late']) ?></div><div class="muted small">sur les 12 derniers mois</div></div>
    </div>
    <h2 class="mb">Emprunts en cours</h2>
    <div class="table-wrap mb"><table>
        <thead><tr><th>Livre</th><th>Emprunt n°</th><th>Date d'emprunt</th><th>Retour prévu</th><th>Statut</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($current_loans as $l): ?>
            <tr><td><?= $e($l['book']) ?></td><td><?= $e($l['number']) ?></td><td><?= $e($l['date']) ?></td><td><?= $e($l['due']) ?></td><td><?= $this->ui('badge', ['text' => 'En cours']) ?></td>
            <td><form class="inline-form" method="post" action="<?= $e($base_url) ?>emprunts/<?= $e($l['number']) ?>/retour"><button class="btn" type="submit">Enregistrer le retour</button></form></td></tr>
        <?php endforeach; ?>
        <?php if (!$current_loans): ?>
            <tr><td colspan="6" class="muted">Aucun emprunt en cours.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <h2 class="mb">Historique</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>Livre</th><th>Emprunt n°</th><th>Date d'emprunt</th><th>Rendu le</th><th>Statut</th></tr></thead>
        <tbody>
        <?php foreach ($history as $h): ?>
            <tr><td><?= $e($h['book']) ?></td><td><?= $e($h['number']) ?></td><td><?= $e($h['date']) ?></td><td><?= $e($h['returned']) ?></td><td><?= $this->ui('badge', ['text' => $h['late'] ? 'Rendu en retard' : 'Rendu', 'kind' => $h['late'] ? 'warn' : 'success']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$history): ?>
            <tr><td colspan="5" class="muted">Aucun historique.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
<?php $this->start('modals'); ?>
    <div class="backdrop" id="modal-delete" hidden role="dialog" aria-modal="true" aria-labelledby="modal-delete-title">
        <div class="modal">
            <h2 id="modal-delete-title">Supprimer cet adhérent ?</h2>
            <p>« <span data-modal-target>—</span> » sera déplacé dans la corbeille. Ses emprunts passés restent visibles dans l'historique.</p>
            <div class="alert alert-warn">Un administrateur peut le restaurer depuis la corbeille. Impossible si l'adhérent a un emprunt en cours.</div>
            <form method="post" action="">
                <div class="btns"><button class="btn" type="button" data-modal-close>Annuler</button><button class="btn btn-danger" type="submit" data-submit>Oui, supprimer</button></div>
            </form>
        </div>
    </div>
<?php $this->stop(); ?>
