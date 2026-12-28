<?php /* Parametrlar: backUrl, submitLabel */ ?>
<input type="hidden" name="redirect" value="<?= htmlspecialchars($backUrl) ?>">
<div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
    <a href="<?= htmlspecialchars($backUrl) ?>" class="px-4 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl transition">Bekor qilish</a>
    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm transition"><?= htmlspecialchars($submitLabel ?? 'Saqlash') ?></button>
</div>
