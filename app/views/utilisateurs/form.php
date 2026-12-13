<?php
$base_url = $base_url ?? '';
$e = $e ?? function ($str) { return htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };

// donnee chargee
$listePersonne = $listePersonne ?? [];
$listeRole = $listeRole ?? [];
$old = $old ?? [];
$errors = $errors ?? [];
$errorMessage = $errors['form'] ?? '';
$idPersonne = ($old['id_personne'] ?? '');
$idRole = ($old['id_role'] ?? '');
$motDePasse = (string) ($old['mot_de_passe'] ?? '');
// echo $idPersonne;
// echo $idRole;

$action = $base_url . 'utilisateurs/nouveau';

$this->layout('layouts/app', ['active' => 'comptes']);
$this->start('title'); ?>Nouvel utilisateur<?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>utilisateurs">Utilisateurs</a> / Nouveau<?php $this->stop();
?>
<div class="page-head">
    <div><h1>Créer un utilisateur</h1><p>Renseignez les informations du compte.</p></div>
</div>
<form class="card" method="post" action="<?= $e($base_url . 'utilisateurs/nouveau') ?>">
    <!-- <a href=""><?= strlen('1234') ?></a> -->
    <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
    <div class="form-grid">
        <div class="field<?= !empty($errors['id_personne']) ? ' has-error' : '' ?>">
            <label for="f-id_personne">Personne *</label>
            <select class="select" id="f-id_personne" name="id_personne" required>
                <option value="">Sélectionner une personne</option>
                <?php foreach ($listePersonne as $personne):
                    $personneId = ($personne['id'] ?? '');
                    $nom = trim((string) ($personne['prenom'] ?? '') . ' ' . (string) ($personne['nom'] ?? ''));
                    $nom = $nom !== '' ? $nom : 'Personne #' . $personneId;
                ?>
                    <option value="<?= $personneId ?>" <?= $idPersonne == $personneId ? 'selected' : '' ?>><?= $e($nom) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['id_personne'])): ?><span class="field-error"><?= $e($errors['id_personne']) ?></span><?php endif; ?>
        </div>
        <div class="field<?= !empty($errors['id_role']) ? ' has-error' : '' ?>">
            <label for="f-id_role">Rôle *</label>
            <select class="select" id="f-id_role" name="id_role" required>
                <option value="">Sélectionner un rôle</option>
                <?php foreach ($listeRole as $role):
                    $roleId = ($role['id'] ?? '');
                    $nomRole = (string) ($role['nom'] ?? ('Rôle #' . $roleId));
                ?>
                    <option value="<?= $roleId ?>"<?= $idRole == $roleId ? ' selected' : '' ?>><?= $e($nomRole) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['id_role'])): ?><span class="field-error"><?= $e($errors['id_role']) ?></span><?php endif; ?>
        </div>
        <div class="field<?= !empty($errors['mot_de_passe']) ? ' has-error' : '' ?>">
            <label for="f-mot_de_passe">Mot de passe *</label>
            <input class="input" id="f-mot_de_passe" name="mot_de_passe" type="password" required autocomplete="new-password">
            <?php if (!empty($errors['mot_de_passe'])): ?><span class="field-error"><?= $e($errors['mot_de_passe']) ?></span><?php endif; ?>
        </div>
    </div>
    <div class="page-head" style="margin:8px 0 0;align-items:center">
        <span class="hint-bar">Le mot de passe n'est jamais réaffiché.</span>
        <div class="page-actions">
            <a class="btn" href="<?= $e($base_url) ?>utilisateurs">Annuler</a>
            <button class="btn btn-primary" type="submit">Créer l’utilisateur</button>
        </div>
    </div>
</form>
