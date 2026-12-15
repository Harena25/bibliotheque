<?php
/** Création / édition d'un livre. Variables : book (null = création, ['id' => …] = édition), old {title,author,quantity,published,categories[]}, errors {mêmes clés}, categories [{id,nom}] */
/**
 * @var \App\Utils\View $this
 * @var \Closure        $e
 * @var string          $base_url
 */
$editing = !empty($book);
$action = $editing ? $base_url . 'livres/' . ($book['id'] ?? '') . '/modifier' : $base_url . 'livres/nouveau';
$errors = $errors ?? [];
$old = $old ?? [];
$categories = $categories ?? [];
$chosen = array_map('strval', $old['categories'] ?? []);
$heading = $editing ? 'Modifier le livre' : 'Nouveau livre';
$this->layout('layouts/app', ['active' => 'livres', 'flash' => $flash ?? null]);
$this->start('title'); ?><?= $e($heading) ?><?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>livres">Livres</a> / <?= $editing ? 'Modifier' : 'Nouveau livre' ?><?php $this->stop();
$field = function (string $name, string $label, array $opts) use ($old, $errors): string {
    $opts['value'] = $old[$name] ?? '';
    $opts['error'] = $errors[$name] ?? null;
    return $this->ui('field', ['name' => $name, 'label' => $label, 'opts' => $opts]);
};
?>
    <div class="page-head"><div><h1><?= $e($heading) ?></h1><p>Les champs marqués * sont obligatoires</p></div></div>
    <?php if (count($errors) > 0): ?><?= $this->ui('alert', ['kind' => 'error', 'text' => 'Le formulaire contient ' . count($errors) . (count($errors) > 1 ? ' erreurs' : ' erreur') . '. Corrigez les champs indiqués.']) ?><?php endif; ?>
    <form class="card" method="post" action="<?= $e($action) ?>" novalidate>
        <h3>Informations</h3>
        <div class="form-grid">
            <?= $field('title', 'Titre', ['required' => true]) ?>
            <?= $field('author', 'Auteur', ['required' => true]) ?>
            <?= $field('quantity', "Nombre d'exemplaires", ['type' => 'number', 'required' => true]) ?>
            <?= $field('published', 'Date de publication', ['type' => 'date']) ?>
            <div class="full">
                <div class="field<?= !empty($errors['categories']) ? ' has-error' : '' ?>">
                    <label>Catégories</label>
                    <div>
                        <?php foreach ($categories as $c): ?>
                            <label style="display:inline-flex;align-items:center;gap:6px;margin:0 18px 8px 0">
                                <input type="checkbox" name="categories[]" value="<?= $e($c['id']) ?>"<?= in_array((string) $c['id'], $chosen, true) ? ' checked' : '' ?>>
                                <?= $e($c['nom']) ?>
                            </label>
                        <?php endforeach; ?>
                        <?php if (!$categories): ?><span class="muted">Aucune catégorie n'existe pour l'instant.</span><?php endif; ?>
                    </div>
                    <?php if (!empty($errors['categories'])): ?><span class="field-error"><?= $e($errors['categories']) ?></span><?php endif; ?>
                </div>
            </div>
        </div>
        <div class="page-head" style="margin:8px 0 0;align-items:center">
            <span class="hint-bar">Les valeurs saisies sont conservées après une erreur. Le bouton se désactive pendant l'envoi.</span>
            <div class="page-actions"><a class="btn" href="<?= $e($base_url) ?>livres">Annuler</a><button class="btn btn-primary" type="submit" data-submit>Enregistrer</button></div>
        </div>
    </form>
