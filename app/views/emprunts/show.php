<?php
/** Variables : loan, books, flash, csrf_token */
$loan = $loan ?? ['id' => 0, 'member' => '', 'client_id' => null, 'date' => '', 'due' => '', 'returned_at' => '', 'returned' => false, 'late' => false];
$books = $books ?? [];
$this->layout('layouts/app', ['active' => 'emprunts', 'flash' => $flash ?? null]);
$this->start('title'); ?>Emprunt n° <?= $e($loan['id']) ?><?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>emprunts">Emprunts</a> / Détail<?php $this->stop();
?>
    <div class="page-head">
        <div><h1>Emprunt n° <?= $e($loan['id']) ?></h1><p><?= $e($loan['member']) ?></p></div>
        <div class="page-actions">
            <a class="btn btn-link" href="<?= $e($base_url) ?>emprunts">← Retour à la liste</a>
            <?php if (empty($loan['returned'])): ?>
                <a class="btn" href="<?= $e($base_url) ?>emprunts/<?= $e($loan['id']) ?>/modifier">Modifier</a>
                <form class="inline-form" method="post" action="<?= $e($base_url) ?>emprunts/<?= $e($loan['id']) ?>/retour">
                    <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
                    <button class="btn btn-primary" type="submit">Enregistrer le retour</button>
                </form>
            <?php endif; ?>
            <button class="btn btn-danger" type="button" data-modal-open="modal-delete" data-modal-name="l’emprunt n° <?= $e($loan['id']) ?>">Supprimer</button>
        </div>
    </div>
    <div class="grid grid-1-2">
        <div class="card">
            <h2>Informations</h2>
            <dl class="kv">
                <div><dt>Adhérent</dt><dd>
                    <?php if ($loan['client_id'] !== null): ?>
                        <a href="<?= $e($base_url) ?>adherents/<?= $e($loan['client_id']) ?>"><?= $e($loan['member']) ?></a>
                    <?php else: ?>
                        <?= $e($loan['member']) ?>
                    <?php endif; ?>
                </dd></div>
                <div><dt>Date d'emprunt</dt><dd><?= $e($loan['date']) ?></dd></div>
                <div><dt>Retour prévu</dt><dd><?= $e($loan['due']) ?></dd></div>
                <div><dt>Rendu le</dt><dd><?= !empty($loan['returned_at']) ? $e($loan['returned_at']) : '—' ?></dd></div>
                <div><dt>Statut</dt><dd>
                    <?php if (!empty($loan['returned'])): ?>
                        <?= $this->ui('badge', ['text' => 'Rendu', 'kind' => 'success']) ?>
                    <?php elseif (!empty($loan['late'])): ?>
                        <?= $this->ui('badge', ['text' => 'En retard', 'kind' => 'danger']) ?>
                    <?php else: ?>
                        <?= $this->ui('badge', ['text' => 'En cours']) ?>
                    <?php endif; ?>
                </dd></div>
            </dl>
        </div>
        <div class="card">
            <h2>Livres empruntés</h2>
            <?php if ($books): ?>
                <ul>
                    <?php foreach ($books as $book): ?>
                        <li><a href="<?= $e($base_url) ?>livres/<?= $e($book['id']) ?>"><?= $e($book['titre']) ?></a> <span class="muted">— <?= $e($book['auteur']) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="muted">Aucun livre associé à cet emprunt.</p>
            <?php endif; ?>
        </div>
    </div>
<?php $this->start('modals'); ?>
    <div class="backdrop" id="modal-delete" hidden role="dialog" aria-modal="true" aria-labelledby="modal-delete-title">
        <div class="modal">
            <h2 id="modal-delete-title">Supprimer cet emprunt ?</h2>
            <p>Cette action supprimera également les livres associés à l’emprunt.</p>
            <div class="alert alert-warn">Cette action est irréversible.</div>
            <form method="post" action="<?= $e($base_url) ?>emprunts/<?= $e($loan['id']) ?>/supprimer">
                <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
                <div class="btns">
                    <button class="btn" type="button" data-modal-close>Annuler</button>
                    <button class="btn btn-danger" type="submit" data-submit>Oui, supprimer</button>
                </div>
            </form>
        </div>
    </div>
<?php $this->stop(); ?>
