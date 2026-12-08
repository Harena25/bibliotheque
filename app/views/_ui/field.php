<?php
/**
 * Champ de formulaire. Variables : name, label, opts
 * opts : type, value, placeholder, required, error, hint, autocomplete, options (select)
 */
$o = $opts ?? [];
$value = (string) ($o['value'] ?? '');
$required = !empty($o['required']);
$error = $o['error'] ?? null;
$hint = $o['hint'] ?? null;
?>
    <div class="field<?= $error ? ' has-error' : '' ?>">
        <label for="f-<?= $e($name) ?>"><?= $e($label) ?><?= $required ? ' *' : '' ?></label>
        <?php if (isset($o['options'])): ?>
            <select class="select" id="f-<?= $e($name) ?>" name="<?= $e($name) ?>">
                <?php foreach ($o['options'] as $val => $text): ?>
                    <option value="<?= $e($val) ?>"<?= $value === (string) $val ? ' selected' : '' ?>><?= $e($text) ?></option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <input class="input" id="f-<?= $e($name) ?>" name="<?= $e($name) ?>" type="<?= $e($o['type'] ?? 'text') ?>" value="<?= $e($value) ?>" placeholder="<?= $e($o['placeholder'] ?? '') ?>"<?= $required ? ' required' : '' ?><?= isset($o['autocomplete']) ? ' autocomplete="' . $e($o['autocomplete']) . '"' : '' ?>>
        <?php endif; ?>
        <?php if ($error): ?><span class="field-error"><?= $e($error) ?></span><?php endif; ?>
        <?php if ($hint): ?><span class="field-hint"><?= $e($hint) ?></span><?php endif; ?>
    </div>
