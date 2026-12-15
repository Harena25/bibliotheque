<?php
$base_url = $base_url ?? '';
$e = $e ?? function ($string) { return htmlspecialchars($string, ENT_QUOTES, 'UTF-8'); };

// donnee chargee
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
        <form class="inline-form" method="post" action="<?= $e($base_url) ?>utilisateurs/<?= $e($id) ?>/supprimer" data-confirm="Êtes-vous sûr de vouloir supprimer cet utilisateur ?">
            <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
            <button class="btn btn-danger" type="submit">Supprimer</button>
        </form>
    </div>
</div>
<div class="card">
    <h2>Informations du compte</h2>
    <dl class="kv">
        <div><dt>ID utilisateur</dt><dd><?= $e($id) ?></dd></div>
        <div><dt>ID personne</dt><dd><?= $e($utilisateur['id_personne'] ?? '') ?></dd></div>
        <div><dt>Nom et Prenom</dt><dd><?= $e($utilisateur['nom'] ?? '') ?> <?= $e($utilisateur['prenom'] ?? '') ?></dd></div>
        <div><dt>Email</dt><dd><?= $e($utilisateur['email'] ?? '') ?></dd></div>
        <div><dt>Rôle</dt><dd><?= $e($utilisateur['nom_role'] ?? '') ?></dd></div>
        <div><dt>Date de création</dt><dd><?= $e($utilisateur['date_creation'] ?? '') ?></dd></div>
        <div><dt>Dernière modification</dt><dd><?= $e($utilisateur['date_modification'] ?? '') ?></dd></div>
    </dl>
</div>
