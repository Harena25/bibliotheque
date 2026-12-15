<?php
/** Variables : book {id,title,author,category,published,copies,out,available,added}, loans [{number,client_id,client,date,due}], flash */
/**
 * @var \App\Utils\View $this
 * @var \Closure        $e
 * @var string          $base_url
 */
$book = $book ?? ['id' => 1, 'title' => 'Les Misérables', 'author' => 'Victor Hugo', 'category' => 'Roman', 'published' => '01/01/1862', 'copies' => 3, 'out' => 1, 'available' => 2, 'added' => '20/01/2026'];
$loans = $loans ?? [];
$isStaff = in_array($current_user['role'] ?? 'gestionnaire', ['administrateur', 'gestionnaire'], true);
$this->layout('layouts/app', ['active' => 'livres', 'flash' => $flash ?? null]);
$this->start('title'); ?><?= $e($book['title']) ?><?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>livres">Livres</a> / <?= $e($book['title']) ?><?php $this->stop();
?>
    <div class="page-head">
        <div><h1><?= $e($book['title']) ?></h1><p><?= $e($book['author']) ?> · ajouté le <?= $e($book['added']) ?></p></div>
        <div class="page-actions">
            <a class="btn btn-link" href="<?= $e($base_url) ?>livres">← Retour à la liste</a>
            <?php if ($isStaff): ?>
                <button class="btn btn-danger" type="button" data-modal-open="modal-delete" data-modal-name="<?= $e($book['title']) ?>" data-modal-action="<?= $e($base_url) ?>livres/<?= $e($book['id']) ?>/supprimer">Supprimer</button>
                <a class="btn" href="<?= $e($base_url) ?>livres/<?= $e($book['id']) ?>/modifier">Modifier</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="grid mb" style="grid-template-columns:2fr 1fr 1fr 1fr">
        <div class="card">
            <h3>Détails</h3>
            <dl class="kv">
                <div><dt>Auteur</dt><dd><?= $e($book['author']) ?></dd></div>
                <div><dt>Catégories</dt><dd><?= $book['category'] !== '' ? $e($book['category']) : '—' ?></dd></div>
                <div><dt>Date de publication</dt><dd><?= $book['published'] !== '' ? $e($book['published']) : '—' ?></dd></div>
                <div><dt>État</dt><dd><?= $this->ui('badge', ['text' => $book['available'] > 0 ? 'Disponible' : 'Tous sortis', 'kind' => $book['available'] > 0 ? 'success' : 'danger']) ?></dd></div>
            </dl>
        </div>
        <div class="card stat"><div class="muted">Exemplaires</div><div class="big-number"><?= $e($book['copies']) ?></div><div class="muted small">au total</div></div>
        <div class="card stat"><div class="muted">Disponibles</div><div class="big-number"><?= $e($book['available']) ?></div><div class="muted small">à emprunter</div></div>
        <div class="card stat"><div class="muted">Sortis</div><div class="big-number"><?= $e($book['out']) ?></div><div class="muted small">en cours d'emprunt</div></div>
    </div>
    <h2 class="mb">Emprunts en cours</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>Emprunt n°</th><th>Adhérent</th><th>Date d'emprunt</th><th>Retour prévu</th></tr></thead>
        <tbody>
        <?php foreach ($loans as $l): ?>
            <tr>
                <td><?= $e($l['number']) ?></td>
                <td><?php if ($l['client_id'] !== null): ?><a href="<?= $e($base_url) ?>adherents/<?= $e($l['client_id']) ?>"><?= $e($l['client']) ?></a><?php else: ?><?= $e($l['client']) ?><?php endif; ?></td>
                <td><?= $e($l['date']) ?></td>
                <td><?= $e($l['due']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$loans): ?>
            <tr><td colspan="4" class="muted">Aucun emprunt en cours pour ce livre.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
<?php $this->start('modals'); ?>
    <?php if ($isStaff): ?>
    <div class="backdrop" id="modal-delete" hidden role="dialog" aria-modal="true" aria-labelledby="modal-delete-title">
        <div class="modal">
            <h2 id="modal-delete-title">Supprimer ce livre ?</h2>
            <p>« <span data-modal-target>—</span> » sera supprimé définitivement.</p>
            <div class="alert alert-warn">Cette action est irréversible. Impossible si le livre apparaît dans un emprunt (en cours ou passé).</div>
            <form method="post" action="">
                <div class="btns"><button class="btn" type="button" data-modal-close>Annuler</button><button class="btn btn-danger" type="submit" data-submit>Oui, supprimer</button></div>
            </form>
        </div>
    </div>
    <?php endif; ?>
<?php $this->stop(); ?>
