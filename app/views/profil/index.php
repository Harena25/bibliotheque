<?php
/** Variables : profile {name,email,role,language,per_page,notify_late}, errors, flash */
$profile = $profile ?? ['name' => 'Harena R.', 'email' => 'harena@biblio.mg', 'role' => 'gestionnaire', 'language' => 'fr', 'per_page' => '10', 'notify_late' => true];
$errors = $errors ?? [];
$roleLabels = ['administrateur' => 'Administrateur', 'gestionnaire' => 'Gestionnaire', 'utilisateur' => 'Utilisateur'];
$this->layout('layouts/app', ['active' => 'profil']);
$this->start('title'); ?>Profil<?php $this->stop();
$this->start('crumbs'); ?>Accueil / Profil<?php $this->stop();
?>
    <div class="page-head"><div><h1>Profil et paramètres</h1><p>Gérez vos informations, votre mot de passe et vos préférences</p></div></div>
    <div class="grid grid-2-1" style="align-items:start">
        <div class="stack">
            <form class="card" method="post" action="<?= $e($base_url) ?>profil" novalidate>
                <h3>Informations personnelles</h3>
                <?= $this->ui('field', ['name' => 'name', 'label' => 'Nom complet', 'opts' => ['value' => $profile['name'], 'error' => $errors['name'] ?? null]]) ?>
                <?= $this->ui('field', ['name' => 'email', 'label' => 'Adresse e-mail', 'opts' => ['type' => 'email', 'value' => $profile['email'], 'error' => $errors['email'] ?? null, 'hint' => "Changer l'e-mail demande votre mot de passe actuel, puis une confirmation par e-mail."]]) ?>
                <p class="muted">Rôle : <?= $this->ui('badge', ['text' => $roleLabels[$profile['role']] ?? '']) ?> <span class="small">modifiable seulement par un administrateur</span></p>
                <h3 style="margin-top:24px">Préférences</h3>
                <div class="form-grid">
                    <?= $this->ui('field', ['name' => 'language', 'label' => 'Langue', 'opts' => ['options' => ['fr' => 'Français', 'mg' => 'Malagasy'], 'value' => $profile['language']]]) ?>
                    <?= $this->ui('field', ['name' => 'per_page', 'label' => 'Lignes par page', 'opts' => ['options' => ['10' => '10', '25' => '25', '50' => '50'], 'value' => $profile['per_page']]]) ?>
                </div>
                <label class="switch"><input type="checkbox" name="notify_late" value="1"<?= !empty($profile['notify_late']) ? ' checked' : '' ?>> M'avertir chaque matin des emprunts en retard</label>
                <div class="page-actions" style="justify-content:flex-end"><button class="btn btn-primary" type="submit" data-submit>Enregistrer</button></div>
            </form>
        </div>
        <form class="card" method="post" action="<?= $e($base_url) ?>profil/mot-de-passe" novalidate>
            <h3>Changer le mot de passe</h3>
            <?= $this->ui('field', ['name' => 'current_password', 'label' => 'Mot de passe actuel', 'opts' => ['type' => 'password', 'required' => true, 'error' => $errors['current_password'] ?? null, 'autocomplete' => 'current-password']]) ?>
            <?= $this->ui('field', ['name' => 'new_password', 'label' => 'Nouveau mot de passe', 'opts' => ['type' => 'password', 'error' => $errors['new_password'] ?? null, 'autocomplete' => 'new-password']]) ?>
            <?= $this->ui('field', ['name' => 'new_password_confirm', 'label' => 'Confirmer le nouveau mot de passe', 'opts' => ['type' => 'password', 'error' => $errors['new_password_confirm'] ?? null, 'autocomplete' => 'new-password']]) ?>
            <button class="btn btn-primary btn-block" type="submit" data-submit>Changer le mot de passe</button>
            <p class="muted small" style="margin-top:14px">Après le changement, les autres sessions sont déconnectées.</p>
        </form>
    </div>
