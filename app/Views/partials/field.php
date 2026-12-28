<?php
/**
 * Forma maydoni. Parametrlar: name, label, value, type, format, required, placeholder, hint, options, step, rows
 */
$type = $type ?? 'text';
$fieldClass = 'w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:border-blue-500';
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES);
?>
<div class="<?= $e($class ?? '') ?>">
    <label for="f_<?= $e($name) ?>" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
        <?= $e($label) ?><?php if (!empty($required)): ?> <span class="text-rose-500">*</span><?php endif; ?>
    </label>
    <?php if ($type === 'select'): ?>
        <select id="f_<?= $e($name) ?>" name="<?= $e($name) ?>" <?= !empty($required) ? 'required' : '' ?> class="<?= $fieldClass ?>">
            <?php foreach ($options as $optValue => $optLabel): ?>
                <option value="<?= $e($optValue) ?>" <?= (string)$optValue === (string)($value ?? '') ? 'selected' : '' ?>><?= $e($optLabel) ?></option>
            <?php endforeach; ?>
        </select>
    <?php elseif ($type === 'textarea'): ?>
        <textarea id="f_<?= $e($name) ?>" name="<?= $e($name) ?>" rows="<?= (int)($rows ?? 2) ?>" class="<?= $fieldClass ?>"><?= $e($value ?? '') ?></textarea>
    <?php else: ?>
        <input type="<?= $e($type) ?>" id="f_<?= $e($name) ?>" name="<?= $e($name) ?>" value="<?= $e($value ?? '') ?>"
               <?= !empty($format) ? 'data-format="' . $e($format) . '"' : '' ?>
               <?= ($format ?? '') === 'date' ? 'maxlength="10"' : '' ?>
               placeholder="<?= $e($placeholder ?? (($format ?? '') === 'date' ? 'dd-mm-yyyy' : '')) ?>"
               <?= !empty($required) ? 'required' : '' ?>
               class="<?= $fieldClass ?>">
    <?php endif; ?>
    <?php if (!empty($hint)): ?><p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1"><?= $e($hint) ?></p><?php endif; ?>
</div>
