<?php
$utilisateur = $utilisateur ?? [];
$id = $utilisateur['id'] ?? '';
$this->layout('layouts/app', ['active' => 'comptes']);
$this->start('title'); ?>Détail utilisateur<?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>utilisateurs">Utilisateurs</a> / Détail<?php $this->stop();
?>
<div class="page-head">
    <div><h1>Détail de l'utilisateur</h1><p>Identifiant : <?= $e($id) ?></p></div>
    <div class="page-actions">
        <a class="btn btn-link" href="<?= $e($base_url) ?>utilisateurs">Retour à la liste</a>
        <a class="btn" href="<?= $e($base_url) ?>utilisateurs/<?= $e($id) ?>/modifier">Modifier</a>
        <a class="btn btn-danger" href="<?= $e($base_url) ?>utilisateurs/<?= $e($id) ?>/supprimer">Supprimer</a>
    </div>
</div>
<div class="card">
    <h2>Informations du compte</h2>
    <dl class="kv">
        <div><dt>ID utilisateur</dt><dd><?= $e($id) ?></dd></div>
        <div><dt>ID personne</dt><dd><?= $e($utilisateur['id_personne'] ?? '') ?></dd></div>
        <div><dt>ID rôle</dt><dd><?= $e($utilisateur['id_role'] ?? '') ?></dd></div>
        <div><dt>Date de création</dt><dd><?= $e($utilisateur['date_creation'] ?? '') ?></dd></div>
        <div><dt>Dernière modification</dt><dd><?= $e($utilisateur['date_modification'] ?? '') ?></dd></div>
    </dl>
</div>
