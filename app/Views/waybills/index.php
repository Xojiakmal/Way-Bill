<?php
use App\Core\DateHelper;
use App\Models\Waybill;

$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES);
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Yo'l varaqalari</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1"><?= $company ? $e($company['name']) : 'Barcha kompaniyalar' ?>. Jami: <?= $total ?> ta.</p>
        </div>
        <a href="/waybills/create" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm transition text-center">+ Yangi yo'l varaqasi</a>
    </div>

    <form method="GET" action="/waybills" class="flex flex-wrap items-center gap-3 bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs">
        <input type="text" name="search" value="<?= $e($search) ?>" aria-label="Qidirish" placeholder="Raqam, haydovchi, mashina, yo'nalish..." class="flex-1 min-w-[14rem] px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white">
        <select name="status" aria-label="Holat" onchange="this.form.submit()" class="px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white">
            <option value="">Barcha holatlar</option>
            <?php foreach (Waybill::STATUSES as $key => $label): ?>
                <option value="<?= $key ?>" <?= $status === $key ? 'selected' : '' ?>><?= $e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs font-semibold transition">Qidirish</button>
    </form>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
        <?php if (!$waybills): ?>
            <p class="p-10 text-center text-sm text-slate-500 dark:text-slate-400"><?= $search || $status ? 'Bu tanlov bo\'yicha varaqa topilmadi.' : 'Hali yo\'l varaqasi yo\'q. Birinchisini yuqoridagi tugma bilan yarating.' ?></p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        <tr><th class="px-5 py-3">Raqam</th><th class="px-5 py-3">Yo'nalish</th><th class="px-5 py-3">Haydovchi</th><th class="px-5 py-3">Transport</th><th class="px-5 py-3">Holat</th><th class="px-5 py-3"></th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                        <?php foreach ($waybills as $w): ?>
                            <tr>
                                <td class="px-5 py-3 whitespace-nowrap"><a href="/waybills/<?= (int)$w['id'] ?>" class="block font-bold text-blue-600 dark:text-blue-400 hover:underline"><?= $e($w['number']) ?></a><span class="text-xs text-slate-500 dark:text-slate-400"><?= DateHelper::display($w['issue_date']) ?></span></td>
                                <td class="px-5 py-3"><span class="block text-slate-900 dark:text-white"><?= $e($w['route_from']) ?> → <?= $e($w['route_to']) ?></span><span class="text-xs text-slate-500 dark:text-slate-400"><?= $e(Waybill::TRIP_TYPES[$w['trip_type']]) ?></span></td>
                                <td class="px-5 py-3"><?= $e($w['driver_short_name'] ?: $w['driver_name']) ?></td>
                                <td class="px-5 py-3 font-mono-plate whitespace-nowrap"><?= $e($w['vehicle_plate']) ?><?= $w['trailer_plate'] ? '<span class="block text-xs text-slate-500 dark:text-slate-400">' . $e($w['trailer_plate']) . '</span>' : '' ?></td>
                                <td class="px-5 py-3"><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap <?= Waybill::STATUS_CLASSES[$w['status']] ?>"><?= $e(Waybill::STATUSES[$w['status']]) ?></span></td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <a href="/waybills/<?= (int)$w['id'] ?>" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium transition">Ochish</a>
                                    <a href="/waybills/<?= (int)$w['id'] ?>/print" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium transition">Chop etish</a>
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
