<?php
/**
 * @var int $total Jami elementlar soni
 * @var int $page Hozirgi sahifa
 * @var int $perPage Sahifadagi elementlar soni (standart: 20)
 */
$perPage = $perPage ?? 20;
$page = max(1, (int)($page ?? 1));
$totalPages = max(1, (int)ceil($total / $perPage));

if ($total === 0) {
    return;
}

$start = ($page - 1) * $perPage + 1;
$end = min($total, $page * $perPage);

// Query parametrlarini saqlagan holda URL yaratish funksiyasi
$buildPageUrl = function(int $targetPage) {
    $params = $_GET;
    $params['page'] = $targetPage;
    return '?' . http_build_query($params);
};
?>
<div class="px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50">
    <div class="text-xs text-slate-500 dark:text-slate-400">
        Jami <span class="font-semibold text-slate-700 dark:text-slate-200"><?= $total ?></span> ta ma'lumotdan 
        <span class="font-semibold text-slate-700 dark:text-slate-200"><?= $start ?>–<?= $end ?></span> ko'rsatilmoqda
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="flex items-center gap-1 text-sm font-medium">
            <!-- Oldingi sahifa tugmasi -->
            <?php if ($page > 1): ?>
                <a href="<?= $buildPageUrl($page - 1) ?>" 
                   class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/80 transition text-xs">
                    &larr; Oldingi
                </a>
            <?php else: ?>
                <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 text-slate-400 dark:text-slate-600 text-xs cursor-not-allowed">
                    &larr; Oldingi
                </span>
            <?php endif; ?>

            <!-- Sahifa raqamlari -->
            <?php
            $range = 2; // Hozirgi sahifa atrofidagi sahifalar soni
            for ($i = 1; $i <= $totalPages; $i++):
                if ($i === 1 || $i === $totalPages || ($i >= $page - $range && $i <= $page + $range)):
                    $isActive = ($i === $page);
            ?>
                    <a href="<?= $buildPageUrl($i) ?>" 
                       class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 rounded-lg text-xs font-semibold transition <?= $isActive ? 'bg-blue-600 text-white shadow-sm' : 'border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/80' ?>">
                        <?= $i ?>
                    </a>
            <?php
                elseif ($i === $page - $range - 1 || $i === $page + $range + 1):
            ?>
                    <span class="px-1 text-slate-400 dark:text-slate-600 text-xs">...</span>
            <?php
                endif;
            endfor;
            ?>

            <!-- Keyingi sahifa tugmasi -->
            <?php if ($page < $totalPages): ?>
                <a href="<?= $buildPageUrl($page + 1) ?>" 
                   class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/80 transition text-xs">
                    Keyingi &rarr;
                </a>
            <?php else: ?>
                <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 text-slate-400 dark:text-slate-600 text-xs cursor-not-allowed">
                    Keyingi &rarr;
                </span>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</div>
