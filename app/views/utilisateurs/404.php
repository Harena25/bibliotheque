<?php
$this->layout('layouts/app', ['active' => 'comptes']);
$this->start('title'); ?>Utilisateur introuvable<?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>utilisateurs">Utilisateurs</a> / Introuvable<?php $this->stop();
?>
<div class="center-card"><div>
    <div class="code">404</div>
    <h2>Utilisateur introuvable</h2>
    <p><?= $e($message ?? "Cet utilisateur n'existe pas ou a été supprimé.") ?></p>
    <div class="btns">
        <a class="btn btn-primary" href="<?= $e($base_url) ?>utilisateurs">Retour à la liste des utilisateurs</a>
    </div>
</div></div>
