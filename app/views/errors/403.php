<?php
/** Variables : message, back_url, back_label, crumbs */
$current_user = $current_user ?? ['name' => 'Giovanni R.', 'initials' => 'GR', 'role' => 'utilisateur'];
$this->layout('layouts/app', ['active' => $active ?? 'adherents', 'current_user' => $current_user]);
$this->start('title'); ?>Accès refusé<?php $this->stop();
$this->start('crumbs'); ?><?= $e($crumbs ?? 'Accueil') ?><?php $this->stop();
?>
    <div class="center-card"><div>
        <div class="code">403</div><h2>Accès refusé</h2>
        <p><?= $e($message ?? 'Votre rôle ne permet pas cette action. Demandez à un gestionnaire.') ?></p>
        <div class="btns"><a class="btn" href="<?= $e($back_url ?? $base_url . 'adherents') ?>">← <?= $e($back_label ?? 'Retour à la liste') ?></a><a class="btn btn-primary" href="<?= $e($base_url) ?>">Aller à l'accueil</a></div>
    </div></div>
