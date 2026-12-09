<?php
$e = $e ?? function ($str) { return htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$utilisateur = $utilisateur ?? [];
$old = $old ?? [];
$errors = $errors ?? [];
$personnes = $personnes ?? [];
$roles = $roles ?? [];
$editing = $editing ?? false;
$idPersonne = $old['id_personne'] ?? $utilisateur['id_personne'] ?? '';
$idRole = $old['id_role'] ?? $utilisateur['id_role'] ?? '';
$personneOptions = ['' => 'Sélectionner une personne'];
foreach ($personnes as $personne) {
    $nom = trim((string) ($personne['prenom'] ?? '') . ' ' . (string) ($personne['nom'] ?? ''));
    $personneOptions[$personne['id'] ?? ''] = $nom !== '' ? $nom : 'Personne #' . ($personne['id'] ?? '');
}
$roleOptions = ['' => 'Sélectionner un rôle'];
foreach ($roles as $role) {
    $roleOptions[$role['id'] ?? ''] = (string) ($role['nom'] ?? ('Rôle #' . ($role['id'] ?? '')));
}
$field = function (string $name, string $label, array $opts) use ($errors): string {
    $opts['error'] = $errors[$name] ?? null;
    return $this->ui('field', ['name' => $name, 'label' => $label, 'opts' => $opts]);
};
?>
<form class="card" method="post" action="<?= $e($action ?? '') ?>">
    <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
    <div class="form-grid">
        <?= $field('id_personne', 'Personne', ['options' => $personneOptions, 'value' => $idPersonne, 'required' => true]) ?>
        <?= $field('id_role', 'Rôle', ['options' => $roleOptions, 'value' => $idRole, 'required' => true]) ?>
        <?= $field('mot_de_passe', 'Mot de passe', [
            'type' => 'password',
            'required' => !$editing,
            'autocomplete' => 'new-password',
            'hint' => $editing ? 'Laissez vide pour conserver le mot de passe actuel.' : null,
        ]) ?>
    </div>
    <div class="page-head" style="margin:8px 0 0;align-items:center">
        <span class="hint-bar">Le mot de passe n'est jamais réaffiché.</span>
        <div class="page-actions">
            <a class="btn" href="<?= $e($base_url) ?>utilisateurs">Annuler</a>
            <button class="btn btn-primary" type="submit"><?= $editing ? 'Enregistrer les modifications' : 'Créer l’utilisateur' ?></button>
        </div>
    </div>
</form>
