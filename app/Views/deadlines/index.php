<?php
use App\Core\DateHelper;
use App\Models\Deadline;

$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES);
$link = fn(array $change) => '/deadlines?' . http_build_query(array_merge(['company' => $companyId, 'type' => $type, 'status' => $status], $change));
$cards = [
    'expired' => ['Muddati tugagan', 'text-rose-600 dark:text-rose-400'],
    'warning' => ['30 kun ichida tugaydi', 'text-amber-600 dark:text-amber-400'],
    'active' => ['Faol', 'text-emerald-600 dark:text-emerald-400'],
];
$selectClass = 'px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white';
$return = rawurlencode($_SERVER['REQUEST_URI'] ?? '/deadlines');
?>
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Hujjatlar muddati</h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Litsenziya, bojxona tasdig'i, faol ASMAP arendalari va haydovchi shartnomalari. Eng shoshilinchisi tepada.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <?php foreach ($cards as $key => [$label, $color]): ?>
            <a href="<?= $e($link(['status' => $status === $key ? '' : $key])) ?>"
               class="bg-white dark:bg-slate-900 rounded-2xl border <?= $status === $key ? 'border-blue-500 ring-2 ring-blue-500/20' : 'border-slate-200 dark:border-slate-800' ?> shadow-xs p-5 hover:border-blue-400 transition">
                <span class="block text-xs font-semibold text-slate-500 dark:text-slate-400"><?= $e($label) ?></span>
                <span class="block text-3xl font-bold mt-1 <?= $color ?>"><?= $counts[$key] ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <form method="GET" action="/deadlines" class="flex flex-wrap items-center gap-3 bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs">
        <input type="hidden" name="status" value="<?= $e($status) ?>">
        <select name="company" aria-label="Kompaniya" onchange="this.form.submit()" class="<?= $selectClass ?>">
            <option value="0">Barcha kompaniyalar</option>
            <?php foreach ($companies as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= (int)$c['id'] === $companyId ? 'selected' : '' ?>><?= $e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="type" aria-label="Hujjat turi" onchange="this.form.submit()" class="<?= $selectClass ?>">
            <option value="">Barcha hujjatlar</option>
            <?php foreach (Deadline::TYPES as $key => $label): ?>
                <option value="<?= $key ?>" <?= $type === $key ? 'selected' : '' ?>><?= $e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
        <?php if (!$rows): ?>
            <p class="p-10 text-center text-sm text-slate-500 dark:text-slate-400">Bu tanlov bo'yicha hujjat yo'q.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        <tr><th class="px-5 py-3">Hujjat</th><th class="px-5 py-3">Transport yoki haydovchi</th><th class="px-5 py-3">Kompaniya</th><th class="px-5 py-3">Tugash sanasi</th><th class="px-5 py-3">Holat</th><th class="px-5 py-3"></th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td class="px-5 py-3"><strong class="block text-slate-900 dark:text-white"><?= $e($row['type_label']) ?></strong><span class="text-xs text-slate-500 dark:text-slate-400"><?= $e($row['doc_number'] ?: 'Raqamsiz') ?></span></td>
                                <td class="px-5 py-3"><strong class="block font-mono-plate text-slate-900 dark:text-white"><?= $e($row['title']) ?></strong><span class="text-xs text-slate-500 dark:text-slate-400"><?= $e($row['object_type'] . ', ' . $row['subtitle']) ?></span></td>
                                <td class="px-5 py-3 text-xs"><?= $e($row['company_name']) ?></td>
                                <td class="px-5 py-3 font-mono text-xs whitespace-nowrap"><?= DateHelper::display($row['end_date']) ?></td>
                                <td class="px-5 py-3"><span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap <?= $row['expiry']['badge_class'] ?>"><?= $e($row['expiry']['status'] === 'active' ? "{$row['expiry']['days']} kun qoldi" : ($row['expiry']['status'] === 'expired' ? abs($row['expiry']['days']) . ' kun oldin tugagan' : $row['expiry']['short_label'])) ?></span></td>
                                <td class="px-5 py-3 text-right"><a href="<?= $row['doc_type'] === 'contract' ? '/contracts/create?from=' . (int)$row['ref_id'] : "/{$row['section']}/" . (int)$row['ref_id'] . "/edit?return={$return}" ?>" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium transition"><?= $row['doc_type'] === 'contract' ? 'Uzaytirish' : 'Yangilash' ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php \App\Core\View::partial('pagination', ['total' => $total, 'page' => $page, 'perPage' => $perPage]); ?>
        <?php endif; ?>
    </div>
</div>
