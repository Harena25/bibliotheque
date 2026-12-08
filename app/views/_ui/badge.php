<?php /** Variables : text, kind (facultatif : success|danger|warn) */ ?>
<span class="badge<?= !empty($kind) ? ' badge-' . $e($kind) : '' ?>"><?= $e($text) ?></span>
