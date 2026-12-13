<?php
$base_url = $base_url ?? '';
$e = $e ?? function ($str) { return htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$utilisateur = $utilisateur ?? [];
$personnes = $personnes ?? [];
$roles = $roles ?? [];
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
    <div><h1>Modifier l'utilisateur</h1><p>Compte n° <?= $e($id) ?></p></div>
</div>
<form class="card" method="post" action="<?= $e($action ?? $base_url . 'utilisateurs/' . $id . '/modifier') ?>">
    <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
    <div class="form-grid">
        <div class="field<?= !empty($errors['id_personne']) ? ' has-error' : '' ?>">
            <label for="f-id_personne">Personne *</label>
            <select class="select" id="f-id_personne" name="id_personne" required>
                <option value="">Sélectionner une personne</option>
                <?php foreach ($personnes as $personne):
                    $personneId = (string) ($personne['id'] ?? '');
                    $nom = trim((string) ($personne['prenom'] ?? '') . ' ' . (string) ($personne['nom'] ?? ''));
                    $nom = $nom !== '' ? $nom : 'Personne #' . $personneId;
                ?>
                    <option value="<?= $e($personneId) ?>"<?= $idPersonne === $personneId ? ' selected' : '' ?>><?= $e($nom) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['id_personne'])): ?><span class="field-error"><?= $e($errors['id_personne']) ?></span><?php endif; ?>
        </div>
        <div class="field<?= !empty($errors['id_role']) ? ' has-error' : '' ?>">
            <label for="f-id_role">Rôle *</label>
            <select class="select" id="f-id_role" name="id_role" required>
                <option value="">Sélectionner un rôle</option>
                <?php foreach ($roles as $role):
                    $roleId = (string) ($role['id'] ?? '');
                    $nomRole = (string) ($role['nom'] ?? ('Rôle #' . $roleId));
                ?>
                    <option value="<?= $e($roleId) ?>"<?= $idRole === $roleId ? ' selected' : '' ?>><?= $e($nomRole) ?></option>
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
