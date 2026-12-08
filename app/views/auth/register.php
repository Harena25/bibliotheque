<?php
/** Variables : errors {name,email,password,password_confirm}, old {name,email} */
$this->layout('layouts/auth');
$this->start('title'); ?>Créer un compte<?php $this->stop();
$errors = $errors ?? [];
$old = $old ?? [];
?>
    <h1>Créer un compte</h1>
    <p class="sub">Le compte est créé avec le rôle Utilisateur</p>
    <form method="post" action="<?= $e($base_url) ?>register" novalidate>
        <?= $this->ui('field', ['name' => 'name', 'label' => 'Nom complet', 'opts' => ['value' => $old['name'] ?? '', 'required' => true, 'error' => $errors['name'] ?? null]]) ?>
        <?= $this->ui('field', ['name' => 'email', 'label' => 'Adresse e-mail', 'opts' => ['type' => 'email', 'value' => $old['email'] ?? '', 'required' => true, 'error' => $errors['email'] ?? null]]) ?>
        <?= $this->ui('field', ['name' => 'password', 'label' => 'Mot de passe', 'opts' => ['type' => 'password', 'required' => true, 'error' => $errors['password'] ?? null, 'autocomplete' => 'new-password']]) ?>
        <?= $this->ui('field', ['name' => 'password_confirm', 'label' => 'Confirmer le mot de passe', 'opts' => ['type' => 'password', 'required' => true, 'error' => $errors['password_confirm'] ?? null, 'autocomplete' => 'new-password']]) ?>
        <button class="btn btn-primary btn-block" type="submit" data-submit>Créer mon compte</button>
    </form>
    <p class="muted small" style="margin-top:16px">Un e-mail de vérification vous sera envoyé pour activer le compte.</p>
    <p class="auth-links">Déjà inscrit ? <a href="<?= $e($base_url) ?>login">Se connecter</a></p>
