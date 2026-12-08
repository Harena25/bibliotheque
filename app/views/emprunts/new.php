<?php
/** Assistant en 3 étapes. Variables : step (1-3), member, loan_date, due_date, search, results, selected, error, max_books */
$step = (int) ($step ?? 2);
$steps = ['Adhérent', 'Livres', 'Confirmation'];
$stepTitles = [1 => "Choisir l'adhérent", 2 => 'Choisir les livres', 3 => 'Confirmation'];
$member = $member ?? ['name' => 'Rakoto Jean', 'card' => 'ADH-2025-0128', 'loans' => 2];
$results = $results ?? [
    ['id' => 10, 'title' => 'Notre-Dame de Paris', 'author' => 'Victor Hugo', 'available' => 2],
    ['id' => 1, 'title' => 'Les Misérables', 'author' => 'Victor Hugo', 'available' => 0],
];
$selected = $selected ?? [['id' => 11, 'title' => 'Le Petit Prince'], ['id' => 12, 'title' => 'Sapiens']];
$this->layout('layouts/app', ['active' => 'emprunts']);
$this->start('title'); ?>Nouvel emprunt<?php $this->stop();
$this->start('crumbs'); ?>Accueil / <a href="<?= $e($base_url) ?>emprunts">Emprunts</a> / Nouvel emprunt<?php $this->stop();
?>
    <div class="page-head"><div><h1>Nouvel emprunt</h1><p>Étape <?= $step ?> sur 3 · <?= $e($stepTitles[$step] ?? '') ?></p></div></div>
    <ol class="stepper" style="list-style:none;padding:0">
        <?php foreach ($steps as $idx => $label): ?>
            <?php $n = $idx + 1; ?>
            <li class="step <?= $n < $step ? 'done' : ($n === $step ? 'current' : '') ?>"<?= $n === $step ? ' aria-current="step"' : '' ?>><span class="dot"><?= $n < $step ? '✓' : $n ?></span><?= $e($label) ?></li>
            <?php if ($n < count($steps)): ?><li class="step-line" aria-hidden="true"></li><?php endif; ?>
        <?php endforeach; ?>
    </ol>
    <?php if (!empty($error)): ?><?= $this->ui('alert', ['kind' => 'error', 'text' => $error]) ?><?php endif; ?>
    <form method="post" action="<?= $e($base_url) ?>emprunts/nouveau" novalidate>
        <div class="grid grid-1-2" style="align-items:start">
            <div class="card">
                <h3>Adhérent</h3>
                <div><?= $e($member['name']) ?></div>
                <div class="muted small"><?= $e($member['card']) ?> · <?= $e($member['loans']) ?> emprunts en cours</div>
                <p class="small" style="color:var(--warn)">Limite : <?= $e($max_books ?? 5) ?> livres en même temps</p>
                <?= $this->ui('field', ['name' => 'loan_date', 'label' => "Date d'emprunt", 'opts' => ['type' => 'date', 'value' => $loan_date ?? '']]) ?>
                <?= $this->ui('field', ['name' => 'due_date', 'label' => 'Retour prévu (défaut : +14 jours)', 'opts' => ['type' => 'date', 'value' => $due_date ?? '']]) ?>
            </div>
            <div class="card">
                <h3>Ajouter des livres</h3>
                <?= $this->ui('field', ['name' => 'search', 'label' => 'Rechercher un livre', 'opts' => ['value' => $search ?? 'Hugo']]) ?>
                <?php foreach ($results as $r): ?>
                    <div class="pick">
                        <div><?= $e($r['title']) ?><small><?= $e($r['author']) ?> · <?= $e($r['available']) ?> disponible<?= $r['available'] > 1 ? 's' : '' ?></small></div>
                        <div class="right">
                            <?= $this->ui('badge', ['text' => $r['available'] > 0 ? 'Disponible' : 'Indisponible', 'kind' => $r['available'] > 0 ? 'success' : 'danger']) ?>
                            <button class="btn<?= $r['available'] == 0 ? ' is-disabled' : '' ?>" type="submit" name="add" value="<?= $e($r['id']) ?>"<?= $r['available'] == 0 ? ' disabled' : '' ?>>Ajouter</button>
                        </div>
                    </div>
                <?php endforeach; ?>
                <p class="section-label">Livres sélectionnés (<?= count($selected) ?>)</p>
                <?php foreach ($selected as $s): ?>
                    <div class="picked"><span><?= $e($s['title']) ?></span><button class="btn btn-link" type="submit" name="remove" value="<?= $e($s['id']) ?>">Retirer</button><input type="hidden" name="books[]" value="<?= $e($s['id']) ?>"></div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="page-actions" style="justify-content:flex-end;margin-top:20px">
            <a class="btn" href="<?= $e($base_url) ?>emprunts/nouveau?step=<?= max($step - 1, 1) ?>">← Étape précédente</a>
            <button class="btn btn-primary" type="submit" name="next" value="1" data-submit>Continuer</button>
        </div>
    </form>
