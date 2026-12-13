<?php
$utilisateur = $utilisateur ?? [];
$id = $utilisateur['id'] ?? '';
$this->layout('layouts/app', ['active' => 'comptes']);
$this->start('title'); ?>Supprimer utilisateur<?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>utilisateurs">Utilisateurs</a> / Suppression<?php $this->stop();
?>
<div class="center-card"><div>
    <h1>Supprimer cet utilisateur ?</h1>
    <p>Cette action supprimera le compte n° <?= $e($id) ?>. Elle ne peut pas être annulée.</p>
    <?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><strong>Erreur :</strong> <span><?= $e($error) ?></span></div><?php endif; ?>
    <form method="post" action="<?= $e($action ?? $base_url . 'utilisateurs/' . $id . '/supprimer') ?>">
        <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
        <div class="btns">
            <a class="btn" href="<?= $e($base_url) ?>utilisateurs/<?= $e($id) ?>">Annuler</a>
            <button class="btn btn-danger" type="submit">Confirmer la suppression</button>
        </div>
    </form>
</div></div>
