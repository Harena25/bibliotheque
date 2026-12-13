<?php
/** Création / édition. Variables : member (édition), old {…}, errors {last_name,first_name,email,phone,card,joined,address}, action */
/** Variables (fournies par AdherentController::index) : members [{id,name,email,phone,loans,joined}], total, filters {q,status,sort}, pagination */
/**
 * @var \App\Utils\View $this
 * @var \Closure        $e
 * @var string          $base_url
 * @var array<int, array<string, mixed>> $members
 */
$editing = !empty($member);
$errors = $errors ?? [];
$old = $old ?? ($editing ? $member : []);
$heading = $editing ? "Modifier l'adhérent" : 'Nouvel adhérent';
$this->layout('layouts/app', ['active' => 'adherents']);
$this->start('title'); ?><?= $e($heading) ?><?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>adherents">Adhérents</a> / <?= $editing ? 'Modifier' : 'Nouvel adhérent' ?><?php $this->stop();
$field = function (string $name, string $label, array $opts) use ($old, $errors): string {
    $opts['value'] = $old[$name] ?? '';
    $opts['error'] = $errors[$name] ?? null;
    return $this->ui('field', ['name' => $name, 'label' => $label, 'opts' => $opts]);
};
?>
    <div class="page-head"><div><h1><?= $e($heading) ?></h1><p>Les champs marqués * sont obligatoires</p></div></div>
    <?php if (count($errors) > 0): ?><?= $this->ui('alert', ['kind' => 'error', 'text' => 'Le formulaire contient ' . count($errors) . (count($errors) > 1 ? ' erreurs' : ' erreur') . '. Corrigez les champs indiqués.']) ?><?php endif; ?>
    <form class="card" method="post" action="<?= $e($action ?? $base_url . 'adherents') ?>" novalidate>
        <h3>Identité</h3>
        <div class="form-grid">
            <?= $field('last_name', 'Nom', ['required' => true]) ?>
            <?= $field('first_name', 'Prénom', ['required' => true]) ?>
            <?= $field('email', 'Adresse e-mail', ['type' => 'email', 'required' => true]) ?>
            <?= $field('phone', 'Téléphone', ['type' => 'tel']) ?>
            <?= $field('card', 'N° de carte', ['required' => true]) ?>
            <?= $field('joined', "Date d'inscription", ['type' => 'date']) ?>
            <div class="full"><?= $field('address', 'Adresse', []) ?></div>
        </div>
        <div class="page-head" style="margin:8px 0 0;align-items:center">
            <span class="hint-bar">Les valeurs saisies sont conservées après une erreur. Le bouton se désactive pendant l'envoi.</span>
            <div class="page-actions"><a class="btn" href="<?= $e($base_url) ?>adherents">Annuler</a><button class="btn btn-primary" type="submit" data-submit>Enregistrer</button></div>
        </div>
    </form>
