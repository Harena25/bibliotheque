<?php
/** Variables : message, back_url, back_label, crumbs */
$this->layout('layouts/app', ['active' => $active ?? 'adherents']);
$this->start('title'); ?>Page introuvable<?php $this->stop();
$this->start('crumbs'); ?><?= $e($crumbs ?? 'Accueil') ?><?php $this->stop();
?>
    <div class="center-card"><div>
        <div class="code">404</div><h2>Page introuvable</h2>
        <p><?= $e($message ?? "Cette page n'existe pas ou a été supprimée.") ?></p>
        <div class="btns"><a class="btn" href="<?= $e($back_url ?? $base_url . ($active ?? 'adherents')) ?>">← <?= $e($back_label ?? 'Retour à la liste des adhérents') ?></a><a class="btn btn-primary" href="<?= $e($base_url) ?>dashboard">Aller au tableau de bord</a></div>
    </div></div>
