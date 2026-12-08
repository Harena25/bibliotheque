<?php /** Pagination. Variable : p {from, to, total, noun, pages, current} */ ?>
    <div class="pager">
        <span>Affichage <?= $e($p['from']) ?>–<?= $e($p['to']) ?> sur <?= $e($p['total']) ?> <?= $e($p['noun']) ?></span>
        <ul>
            <li><a href="?page=<?= $e(max($p['current'] - 1, 1)) ?>">Précédent</a></li>
            <?php foreach ([1, 2, 3] as $n): ?>
                <?php if ($n === (int) $p['current']): ?><li><span class="pg current"><?= $n ?></span></li><?php else: ?><li><a href="?page=<?= $n ?>"><?= $n ?></a></li><?php endif; ?>
            <?php endforeach; ?>
            <li><span class="pg">…</span></li>
            <li><a href="?page=<?= $e($p['pages']) ?>"><?= $e($p['pages']) ?></a></li>
            <li><a href="?page=<?= $e($p['current'] + 1) ?>">Suivant</a></li>
        </ul>
    </div>
