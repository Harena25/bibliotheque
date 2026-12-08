<?php
/** Variables : books [{title,author,category,available}], total, filters {q,category,available_only}, categories */
$books = $books ?? [
    ['title' => 'Le Petit Prince', 'author' => 'Antoine de Saint-Exupéry', 'category' => 'Jeunesse', 'available' => true],
    ['title' => 'Les Misérables', 'author' => 'Victor Hugo', 'category' => 'Roman', 'available' => false],
    ['title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'category' => 'Histoire', 'available' => true],
    ['title' => "L'Étranger", 'author' => 'Albert Camus', 'category' => 'Roman', 'available' => true],
    ['title' => 'Cosmos', 'author' => 'Carl Sagan', 'category' => 'Sciences', 'available' => false],
    ['title' => 'Ny Fitiavana', 'author' => 'Rabearivelo', 'category' => 'Poésie', 'available' => true],
];
$filters = $filters ?? [];
$categories = $categories ?? ['' => 'Toutes', 'histoire' => 'Histoire', 'jeunesse' => 'Jeunesse', 'poesie' => 'Poésie', 'roman' => 'Roman', 'sciences' => 'Sciences'];
$this->layout('layouts/public', ['active' => 'catalogue']);
$this->start('title'); ?>Catalogue<?php $this->stop();
?>
    <div class="page-head"><div>
        <h1>Catalogue</h1>
        <p>Accueil / Catalogue · <?= $e($total ?? 128) ?> livres</p>
    </div></div>
    <form class="filters" method="get" action="<?= $e($base_url) ?>catalogue">
        <div class="field grow"><label for="q">Rechercher</label><input class="input" id="q" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Titre, auteur ou ISBN"></div>
        <?= $this->ui('field', ['name' => 'category', 'label' => 'Catégorie', 'opts' => ['options' => $categories, 'value' => $filters['category'] ?? '']]) ?>
        <?= $this->ui('field', ['name' => 'available', 'label' => 'Disponibilité', 'opts' => ['options' => ['' => 'Toutes', '1' => 'Disponibles seulement'], 'value' => $filters['available'] ?? '']]) ?>
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </form>
    <div class="book-grid">
        <?php foreach ($books as $b): ?>
            <article class="book">
                <div class="cover"><?= $e($b['category']) ?></div>
                <div class="title"><?= $e($b['title']) ?></div>
                <div class="author"><?= $e($b['author']) ?></div>
                <?= $this->ui('badge', ['text' => $b['available'] ? 'Disponible' : 'Emprunté', 'kind' => $b['available'] ? 'success' : 'danger']) ?>
            </article>
        <?php endforeach; ?>
    </div>
