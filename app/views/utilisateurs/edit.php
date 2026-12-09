<?php
$utilisateur = $utilisateur ?? [];
$id = $utilisateur['id'] ?? '';
$this->layout('layouts/app', ['active' => 'comptes']);
$this->start('title'); ?>Modifier utilisateur<?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>utilisateurs">Utilisateurs</a> / Modifier<?php $this->stop();
?>
<div class="page-head">
    <div><h1>Modifier l'utilisateur</h1><p>Compte n° <?= $e($id) ?></p></div>
</div>
<?= $this->partial('utilisateurs/_form', [
    'action' => $action ?? $base_url . 'utilisateurs/' . $id . '/modifier',
    'csrf_token' => $csrf_token ?? '',
    'errors' => $errors ?? [],
    'old' => $old ?? [],
    'personnes' => $personnes ?? [],
    'roles' => $roles ?? [],
    'utilisateur' => $utilisateur,
    'editing' => true,
]) ?>
