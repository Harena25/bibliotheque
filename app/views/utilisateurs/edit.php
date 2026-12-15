<?php
$base_url = $base_url ?? '';
$e = $e ?? function ($str) { return htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };

// donnee chargee
$utilisateur = $utilisateur ?? [];
// $personnes = $personnes ?? [];
$listeRole = $listeRole ?? [];
$old = $old ?? [];
$errors = $errors ?? [];
$id = $utilisateur['id'] ?? '';
$idPersonne = (string) ($old['id_personne'] ?? $utilisateur['id_personne'] ?? '');
$idRole = (string) ($old['id_role'] ?? $utilisateur['id_role'] ?? '');

$this->layout('layouts/app', ['active' => 'comptes']);
$this->start('title'); ?>Modifier utilisateur<?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>utilisateurs">Utilisateurs</a> / Modifier<?php $this->stop();
?>
<div class="page-head">
    <div><h1>Modifier l'utilisateur</h1><p>Identifiant: <?= $e($id) ?></p></div>
</div>
<form class="card" method="post" action="<?= $e($action ?? $base_url . 'utilisateurs/' . $id . '/modifier') ?>">
    <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
    <input type="hidden" name="id_utilisateur" value="<?= $id ?>">
    <input type="hidden" name="id_personne" value="<?= $e($idPersonne) ?>">
    <div class="form-grid">
        <div class="field<?= !empty($errors['nom']) ? ' has-error' : '' ?>">
            <label for="f-nom">Nom *</label>
            <input class="input" id="f-nom" name="nom" type="text" value="<?= $e($old['nom'] ?? $utilisateur['nom'] ?? '') ?>" required>
            <?php if (!empty($errors['nom'])): ?><span class="field-error"><?= $e($errors['nom']) ?></span><?php endif; ?>
        </div>
        <div class="field<?= !empty($errors['prenom']) ? ' has-error' : '' ?>">
            <label for="f-prenom">Prénom *</label>
            <input class="input" id="f-prenom" name="prenom" type="text" value="<?= $e($old['prenom'] ?? $utilisateur['prenom'] ?? '') ?>" required>
            <?php if (!empty($errors['prenom'])): ?><span class="field-error"><?= $e($errors['prenom']) ?></span><?php endif; ?>
        </div>
        <div class="field<?= !empty($errors['email']) ? ' has-error' : '' ?>">
            <label for="f-email">Email *</label>
            <input class="input" id="f-email" name="email" type="email" value="<?= $e($old['email'] ?? $utilisateur['email'] ?? '') ?>" required>
            <?php if (!empty($errors['email'])): ?><span class="field-error"><?= $e($errors['email']) ?></span><?php endif; ?>
        </div>
        <div class="field<?= !empty($errors['id_role']) ? ' has-error' : '' ?>">
            <label for="f-id_role">Rôle *</label>
            <select class="select" id="f-id_role" name="id_role" required>
                <option value="">Sélectionner un rôle</option>
                <?php foreach ($listeRole as $role): ?>
                    <option value="<?= $e($role['id']) ?>"<?= $idRole == $role['id'] ? ' selected' : '' ?>><?= $e($role['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['id_role'])): ?><span class="field-error"><?= $e($errors['id_role']) ?></span><?php endif; ?>
        </div>
        <div class="field<?= !empty($errors['mot_de_passe']) ? ' has-error' : '' ?>">
            <label for="f-mot_de_passe">Mot de passe</label>
            <input class="input" id="f-mot_de_passe" name="mot_de_passe" type="password" autocomplete="new-password">
            <span class="field-hint">Laissez vide pour conserver le mot de passe actuel.</span>
            <?php if (!empty($errors['mot_de_passe'])): ?><span class="field-error"><?= $e($errors['mot_de_passe']) ?></span><?php endif; ?>
        </div>
    </div>
    <div class="page-head" style="margin:8px 0 0;align-items:center">
        <span class="hint-bar">Le mot de passe n'est jamais réaffiché.</span>
        <div class="page-actions">
            <a class="btn" href="<?= $e($base_url) ?>utilisateurs">Annuler</a>
            <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
        </div>
    </div>
</form>
