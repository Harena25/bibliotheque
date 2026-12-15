<?php
$message = $message ?? "Cet emprunt n'existe pas ou a été supprimé.";
$this->layout('layouts/app', ['active' => 'emprunts']);
$this->start('title'); ?>Emprunt introuvable<?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>emprunts">Emprunts</a> / Introuvable<?php $this->stop();
?>
    <div class="card">
        <h1>Emprunt introuvable</h1>
        <p><?= $e($message) ?></p>
        <a class="btn btn-primary" href="<?= $e($base_url) ?>emprunts">Retour à la liste des emprunts</a>
    </div>
