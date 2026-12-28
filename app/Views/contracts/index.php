<?php
use App\Core\DateHelper;
use App\Models\Contract;

$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES);
$select = 'px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white';
$button = 'px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium transition';
$filtered = $filters['search'] || $filters['status'] || $filters['year'] || $filters['company_id'] || $filters['driver_id'];
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Shartnomalar</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1"><?php if ($filterDriver): ?>Haydovchi: <?= $e($filterDriver['full_name']) ?>. <a href="/contracts" class="text-blue-600 dark:text-blue-400 hover:underline">Hammasini ko'rsatish</a>. <?php endif; ?>Jami: <?= $total ?> ta.</p>
        </div>
        <a href="/contracts/create<?= $filterDriver ? '?driver=' . (int)$filterDriver['id'] : '' ?>" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm transition text-center">+ Yangi shartnoma</a>
    </div>

    <form method="GET" action="/contracts" class="flex flex-wrap items-center gap-3 bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs">
        <?php if ($filterDriver): ?><input type="hidden" name="driver" value="<?= (int)$filterDriver['id'] ?>"><?php endif; ?>
        <input type="text" name="search" value="<?= $e($filters['search']) ?>" aria-label="Qidirish" placeholder="Raqam, haydovchi, pasport, mashina..." class="flex-1 min-w-[14rem] <?= $select ?>">
        <select name="company" aria-label="Kompaniya" onchange="this.form.submit()" class="<?= $select ?>">
            <option value="0">Barcha kompaniyalar</option>
            <?php foreach ($companies as $company): ?>
                <option value="<?= (int)$company['id'] ?>" <?= $filters['company_id'] === (int)$company['id'] ? 'selected' : '' ?>><?= $e($company['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="year" aria-label="Yil" onchange="this.form.submit()" class="<?= $select ?>">
            <option value="">Barcha yillar</option>
            <?php foreach ($years as $year): ?>
                <option value="<?= $e($year) ?>" <?= $filters['year'] === (int)$year ? 'selected' : '' ?>><?= $e($year) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status" aria-label="Holat" onchange="this.form.submit()" class="<?= $select ?>">
            <option value="">Barcha holatlar</option>
            <?php foreach (Contract::STATUSES as $key => $label): ?>
                <option value="<?= $key ?>" <?= $filters['status'] === $key ? 'selected' : '' ?>><?= $e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs font-semibold transition">Qidirish</button>
    </form>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
        <?php if (!$contracts): ?>
            <p class="p-10 text-center text-sm text-slate-500 dark:text-slate-400"><?= $filtered ? 'Bu tanlov bo\'yicha shartnoma topilmadi.' : 'Hali shartnoma yo\'q. Birinchisini yuqoridagi tugma bilan yarating.' ?></p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        <tr><th class="px-5 py-3">Raqam</th><th class="px-5 py-3">Haydovchi</th><th class="px-5 py-3">Kompaniya</th><th class="px-5 py-3">Mashina</th><th class="px-5 py-3">Muddat</th><th class="px-5 py-3"></th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                        <?php foreach ($contracts as $c): ?>
                            <tr>
                                <td class="px-5 py-3 whitespace-nowrap"><a href="/contracts/<?= (int)$c['id'] ?>" class="block font-bold text-blue-600 dark:text-blue-400 hover:underline">№ <?= $e($c['full_number']) ?></a><span class="text-xs text-slate-500 dark:text-slate-400"><?= DateHelper::display($c['contract_date']) ?></span></td>
                                <td class="px-5 py-3"><span class="block text-slate-900 dark:text-white"><?= $e($c['driver_name']) ?></span><span class="text-xs font-mono text-slate-500 dark:text-slate-400"><?= $e($c['passport_number'] ?: 'Pasportsiz') ?></span></td>
                                <td class="px-5 py-3 text-xs"><?= $e($c['company_name_ru'] ?: 'Kiritilmagan') ?></td>
                                <td class="px-5 py-3 font-mono-plate whitespace-nowrap"><?= $e($c['tractor_plate'] ?: '-') ?><?= $c['trailer_plate'] ? '<span class="block text-xs text-slate-500 dark:text-slate-400">' . $e($c['trailer_plate']) . '</span>' : '' ?></td>
                                <td class="px-5 py-3"><span class="block text-xs font-mono whitespace-nowrap mb-1"><?= DateHelper::display($c['valid_until']) ?></span><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap <?= Contract::STATUS_CLASSES[$c['state']] ?>"><?= $e(Contract::STATUSES[$c['state']]) ?></span></td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <a href="/contracts/<?= (int)$c['id'] ?>" class="<?= $button ?>">Ochish</a>
                                    <a href="/contracts/create?from=<?= (int)$c['id'] ?>" class="<?= $button ?>">Uzaytirish</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php \App\Core\View::partial('pagination', ['total' => $total, 'page' => $page, 'perPage' => $perPage]); ?>
        <?php endif; ?>
    </div>
</div>
