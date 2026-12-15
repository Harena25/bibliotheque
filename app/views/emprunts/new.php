<?php
/** Variables : loan, clients, books, old, errors, csrf_token */
$loan = $loan ?? null;
$editing = !empty($loan);
$clients = $clients ?? [];
$books = $books ?? [];
$old = $old ?? [];
$errors = $errors ?? [];
$maxBooks = (int) ($max_books ?? 5);
$selectedBooks = array_map('intval', $old['books'] ?? []);
$heading = $editing ? "Modifier l'emprunt" : 'Nouvel emprunt';
$action = $editing
    ? $base_url . 'emprunts/' . ($loan['id'] ?? '') . '/modifier'
    : $base_url . 'emprunts/nouveau';
$this->layout('layouts/app', ['active' => 'emprunts']);
$this->start('title'); ?><?= $e($heading) ?><?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>emprunts">Emprunts</a> / <?= $e($heading) ?><?php $this->stop();
?>
    <div class="page-head"><div><h1><?= $e($heading) ?></h1><p>Choisissez un adhérent et jusqu'à <?= $e($maxBooks) ?> livres disponibles.</p></div></div>
    <?php if (!empty($errors['form'])): ?><?= $this->ui('alert', ['kind' => 'error', 'text' => $errors['form']]) ?><?php endif; ?>
    <?php if (count($errors) > 0 && empty($errors['form'])): ?><?= $this->ui('alert', ['kind' => 'error', 'text' => 'Le formulaire contient des erreurs. Corrigez les champs indiqués.']) ?><?php endif; ?>
    <form class="card" method="post" action="<?= $e($action) ?>" novalidate>
        <input type="hidden" name="csrf_token" value="<?= $e($csrf_token ?? '') ?>">
        <div class="form-grid">
            <div class="field<?= !empty($errors['client_id']) ? ' has-error' : '' ?>">
                <label for="f-client_id">Adhérent *</label>
                <select class="select" id="f-client_id" name="client_id" required>
                    <option value="">Sélectionner un adhérent</option>
                    <?php foreach ($clients as $client): ?>
                        <?php $clientId = (string) $client['id']; ?>
                        <option value="<?= $e($clientId) ?>"<?= ($old['client_id'] ?? '') === $clientId ? ' selected' : '' ?>>
                            <?= $e(trim($client['prenom'] . ' ' . $client['nom'])) ?> · <?= $e($client['emprunts']) ?> emprunt(s) en cours
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['client_id'])): ?><span class="field-error"><?= $e($errors['client_id']) ?></span><?php endif; ?>
            </div>
            <?= $this->ui('field', ['name' => 'loan_date', 'label' => "Date d'emprunt", 'opts' => ['type' => 'date', 'value' => $old['loan_date'] ?? '', 'required' => true, 'error' => $errors['loan_date'] ?? null]]) ?>
            <?= $this->ui('field', ['name' => 'due_date', 'label' => 'Retour prévu', 'opts' => ['type' => 'date', 'value' => $old['due_date'] ?? '', 'required' => true, 'error' => $errors['due_date'] ?? null, 'hint' => 'Par défaut : 14 jours après la date d’emprunt.']]) ?>
        </div>
        <h2 class="mb" style="margin-top:24px">Livres disponibles</h2>
        <?php if (!empty($errors['books'])): ?><p class="field-error"><?= $e($errors['books']) ?></p><?php endif; ?>
        <?php if ($books): ?>
            <div class="grid grid-1-2">
                <?php foreach ($books as $book): ?>
                    <?php $bookId = (int) $book['id']; ?>
                    <label class="pick">
                        <span><strong><?= $e($book['titre']) ?></strong><small><?= $e($book['auteur']) ?> · <?= $e($book['disponible']) ?> disponible(s)</small></span>
                        <input type="checkbox" name="books[]" value="<?= $e($bookId) ?>"<?= in_array($bookId, $selectedBooks, true) ? ' checked' : '' ?>>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="muted">Aucun livre n'est disponible pour le moment.</p>
        <?php endif; ?>
        <?php if (!$clients): ?>
            <p class="muted">Créez d'abord un adhérent pour pouvoir enregistrer un emprunt.</p>
        <?php endif; ?>
        <div class="page-actions" style="justify-content:flex-end;margin-top:20px">
            <a class="btn" href="<?= $e($base_url) ?><?= $editing ? 'emprunts/' . $e($loan['id'] ?? '') : 'emprunts' ?>">Annuler</a>
            <button class="btn btn-primary" type="submit"<?= !$clients || !$books ? ' disabled' : '' ?>><?= $editing ? 'Enregistrer les modifications' : 'Enregistrer l’emprunt' ?></button>
        </div>
    </form>
