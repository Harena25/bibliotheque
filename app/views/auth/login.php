<?php
/** Variables : error (string), email (string) */
$this->layout('layouts/auth');
$this->start('title'); ?>Connexion<?php $this->stop();
?>
    <h1>Connexion</h1>
    <p class="sub">Accédez à votre espace de travail</p>
    <?php if (!empty($error)): ?><?= $this->ui('alert', ['kind' => 'error', 'text' => $error]) ?><?php endif; ?>
    <form method="post" action="<?= $e($base_url) ?>login" novalidate>
        <?= $this->ui('field', ['name' => 'email', 'label' => 'Adresse e-mail', 'opts' => ['type' => 'email', 'value' => $email ?? '', 'required' => true, 'autocomplete' => 'username']]) ?>
        <?= $this->ui('field', ['name' => 'password', 'label' => 'Mot de passe', 'opts' => ['type' => 'password', 'required' => true, 'autocomplete' => 'current-password']]) ?>
        <a class="right-link" href="<?= $e($base_url) ?>forgot-password">Mot de passe oublié ?</a>
        <button class="btn btn-primary btn-block" type="submit" data-submit>Se connecter</button>
    </form>
    <p class="auth-links">Pas encore de compte ? <a href="<?= $e($base_url) ?>register">S'inscrire</a></p>
