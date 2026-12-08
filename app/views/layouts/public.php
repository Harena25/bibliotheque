<?php
$this->layout('base');
$active = $active ?? '';
?>
<header class="pubnav">
    <div class="left">
        <a class="brand-name" href="<?= $e($base_url) ?>">Bibliothèque</a>
        <a href="<?= $e($base_url) ?>catalogue" class="<?= $active === 'catalogue' ? 'active' : '' ?>">Catalogue</a>
        <a href="<?= $e($base_url) ?>horaires" class="<?= $active === 'horaires' ? 'active' : '' ?>">Horaires</a>
    </div>
    <div class="right">
        <a class="btn" href="<?= $e($base_url) ?>register">S'inscrire</a>
        <a class="btn btn-primary" href="<?= $e($base_url) ?>login">Se connecter</a>
    </div>
</header>
<main class="public-content"><?= $this->section('content') ?></main>
