<?php
/**
 * Pagination. Variable : p {from, to, total, noun, pages, current, query?}
 * `query` (facultatif) : autres paramètres d'URL à conserver (q, sort, status…).
 */
$current = max(1, (int) $p['current']);
$pages = max(1, (int) $p['pages']);
$extra = $p['query'] ?? [];
$href = static function (int $n) use ($extra): string {
    return '?' . http_build_query(array_merge($extra, ['page' => $n]));
};

// Pages affichées : première, dernière et voisines de la page courante
$shown = array_values(array_unique(array_filter(
    [1, $current - 1, $current, $current + 1, $pages],
    static function (int $n) use ($pages): bool {
        return $n >= 1 && $n <= $pages;
    }
)));
sort($shown);
?>
    <div class="pager">
        <span>Affichage <?= $e($p['from']) ?>–<?= $e($p['to']) ?> sur <?= $e($p['total']) ?> <?= $e($p['noun']) ?></span>
        <ul>
            <li><?php if ($current > 1): ?><a href="<?= $e($href($current - 1)) ?>">Précédent</a><?php else: ?><span class="pg">Précédent</span><?php endif; ?></li>
            <?php $prev = 0; foreach ($shown as $n): ?>
                <?php if ($n - $prev > 1): ?><li><span class="pg">…</span></li><?php endif; ?>
                <?php if ($n === $current): ?><li><span class="pg current"><?= $n ?></span></li><?php else: ?><li><a href="<?= $e($href($n)) ?>"><?= $n ?></a></li><?php endif; ?>
                <?php $prev = $n; endforeach; ?>
            <li><?php if ($current < $pages): ?><a href="<?= $e($href($current + 1)) ?>">Suivant</a><?php else: ?><span class="pg">Suivant</span><?php endif; ?></li>
        </ul>
    </div>
