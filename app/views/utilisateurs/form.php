<?php
$this->layout('layouts/app', ['active' => 'comptes']);
$this->start('title'); ?>Nouvel utilisateur<?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>utilisateurs">Utilisateurs</a> / Nouveau<?php $this->stop();
?>
<div class="page-head">
    <div><h1>Créer un utilisateur</h1><p>Renseignez les informations du compte.</p></div>
</div>
<?= $this->partial('utilisateurs/_form', [
    'action' => $action ?? $base_url . 'utilisateurs',
    'csrf_token' => $csrf_token ?? '',
    'errors' => $errors ?? [],
    'old' => $old ?? [],
    'personnes' => $personnes ?? [],
    'roles' => $roles ?? [],
    'editing' => false,
]) ?>
