<?php
/** Variables : kind (success|error|warn), text */
$labels = ['success' => 'Succès', 'error' => 'Erreur', 'warn' => 'Attention'];
?>
    <div class="alert alert-<?= $e($kind) ?>" role="<?= $kind === 'error' ? 'alert' : 'status' ?>"><strong><?= $e($labels[$kind] ?? '') ?> :</strong> <span><?= $e($text) ?></span></div>
