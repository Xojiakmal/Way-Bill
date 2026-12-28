<?php /* Parametrlar: heading, subtitle, backUrl */ ?>
<div class="flex items-center gap-3">
    <a href="<?= htmlspecialchars($backUrl) ?>" title="Orqaga" class="p-2 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <div>
        <h1 class="text-xl font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($heading) ?></h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5"><?= htmlspecialchars($subtitle ?? '') ?></p>
    </div>
</div>
