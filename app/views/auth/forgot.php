<?php
/** Variables : success (string), email (string) */
$this->layout('layouts/auth');
$this->start('title'); ?>Mot de passe oublié<?php $this->stop();
?>
    <h1>Mot de passe oublié</h1>
    <p class="sub">Recevez un lien valable 1 heure</p>
    <?php if (!empty($success)): ?><?= $this->ui('alert', ['kind' => 'success', 'text' => $success]) ?><?php endif; ?>
    <form method="post" action="<?= $e($base_url) ?>forgot-password" novalidate>
        <?= $this->ui('field', ['name' => 'email', 'label' => 'Adresse e-mail', 'opts' => ['type' => 'email', 'value' => $email ?? '', 'required' => true]]) ?>
        <button class="btn btn-primary btn-block" type="submit" data-submit>Envoyer le lien</button>
    </form>
    <p class="auth-links"><a href="<?= $e($base_url) ?>login">← Retour à la connexion</a></p>
