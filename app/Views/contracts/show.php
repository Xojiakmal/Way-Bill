<?php
use App\Core\DateHelper;
use App\Core\View;
use App\Models\Contract;
use App\Models\ContractDocument;

$c = $contract;
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES);
$card = 'bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs p-6';
$heading = 'text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 border-b border-slate-200 dark:border-slate-800 pb-2 mb-4';
$secondary = 'px-4 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-xl transition';
$primary = 'px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm transition';
$both = fn(string $name) => implode(' / ', array_unique(array_filter([$c["{$name}_ru"], $c["{$name}_en"]])));
$sections = [
    'Haydovchi' => [
        'F.I.Sh.' => $c['driver_name'],
        'Pasport' => trim("{$c['passport_number']} " . DateHelper::display($c['passport_date'])),
        'Bergan organ' => $both('passport_issuer'),
        'Manzil' => $both('driver_address'),
        'Tug\'ilgan sana' => DateHelper::display($c['birth_date']),
        'Guvohnoma' => $c['license_number'],
    ],
    'Kompaniya' => [
        'Nomi' => $both('company_name'),
        'Direktor' => $both('director'),
        'Manzil' => $both('company_address'),
        'STIR' => $c['company_inn'],
        'Hisobraqam' => $c['bank_account'],
        'Bank' => trim("{$c['mfo']} " . $both('bank_name')),
    ],
    'Shartnoma' => [
        'Sana' => DateHelper::display($c['contract_date']),
        'Amal qiladi' => DateHelper::display($c['valid_until']) . ' gacha',
        'Oylik ijara haqi' => number_format((int)$c['rent_amount'], 0, '', ' ') . ' so\'m',
        'Tuzilgan joy' => $both('place'),
    ] + ($c['labor_number'] ? ['Mehnat shartnomasi raqami' => $c['labor_full_number']] : []),
    'Mashina' => [
        'Tortuvchi' => trim("{$c['tractor_plate']} {$c['tractor_model']}"),
        'Tirkama' => trim("{$c['trailer_plate']} {$c['trailer_model']}"),
    ],
];
$field = fn(string $name, string $label, array $options = []) => View::partial('field', $options + ['name' => $name, 'label' => $label, 'value' => $old[$name] ?? '']);
?>
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <?php View::partial('form_header', ['heading' => "Shartnoma № {$c['full_number']}", 'subtitle' => $c['driver_name'], 'backUrl' => '/contracts']); ?>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap <?= Contract::STATUS_CLASSES[$c['state']] ?>"><?= $e(Contract::STATUSES[$c['state']]) ?></span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <?php if ($c['status'] === 'active'): ?><a href="/contracts/<?= (int)$c['id'] ?>/edit" class="<?= $secondary ?>">Tahrirlash</a><?php endif; ?>
            <a href="/contracts/create?from=<?= (int)$c['id'] ?>" class="<?= $secondary ?>">Uzaytirish</a>
        </div>
    </div>

    <?php if ($c['status'] === 'cancelled'): ?>
        <div class="<?= $card ?> text-sm text-slate-700 dark:text-slate-300"><strong>Bekor qilish sababi:</strong> <?= $e($c['cancel_reason']) ?></div>
    <?php endif; ?>

    <form id="printForm" action="/contracts/<?= (int)$c['id'] ?>/print" method="GET" target="_blank" class="<?= $card ?>">
        <h2 class="<?= $heading ?>">Hujjatlarni chop etish</h2>
        <div class="flex flex-wrap items-center gap-2 mb-4 text-xs text-slate-500 dark:text-slate-400">
            <span>Hammasiga:</span>
            <?php foreach (ContractDocument::LANGS as $key => $label): ?>
                <button type="button" data-all="<?= $key ?>" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-medium transition"><?= $label ?></button>
            <?php endforeach; ?>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            <?php foreach (ContractDocument::TYPES as $type => $label): ?>
                <div class="py-3">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <label class="flex items-center gap-2.5 text-sm font-medium text-slate-900 dark:text-white"><input type="checkbox" name="doc_<?= $type ?>" value="1" <?= in_array($type, $old['selected'] ?? ['attorney', 'labor', 'lease'], true) ? 'checked' : '' ?> class="w-4 h-4"> <?= $e($label) ?></label>
                        <div class="flex gap-4 text-xs font-semibold text-slate-700 dark:text-slate-300">
                            <?php foreach (ContractDocument::LANGS as $key => $langLabel): ?>
                                <label class="flex items-center gap-1.5"><input type="radio" name="lang_<?= $type ?>" value="<?= $key ?>" <?= $langs[$type] === $key ? 'checked' : '' ?>> <?= $langLabel ?></label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php foreach (ContractDocument::LANGS as $key => $langLabel): ?>
                        <?php if ($problems[$type][$key]): ?><p data-problems="<?= $type ?>-<?= $key ?>" class="text-xs text-amber-700 dark:text-amber-400 mt-1.5 pl-6 <?= $langs[$type] === $key ? '' : 'hidden' ?>">Tekshiring: <?= $e(implode(', ', $problems[$type][$key])) ?>.</p><?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <fieldset id="attestationFields" class="mt-2 mb-4 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 space-y-4">
            <p class="text-xs text-slate-600 dark:text-slate-300">ECTP blanki haydovchi mashina haydamagan <strong>o'tgan</strong> davrni tasdiqlaydi. Kelajak davrga to'ldirilmaydi.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php
                $field('period_from', 'Davr boshi', ['type' => 'datetime-local', 'required' => true]);
                $field('period_to', 'Davr oxiri', ['type' => 'datetime-local', 'required' => true]);
                $field('activity', 'Shu davrda haydovchi', ['type' => 'select', 'options' => ['' => 'Tanlang'] + ContractDocument::ACTIVITIES, 'required' => true]);
                $field('work_started', 'Ish boshlagan sana', ['format' => 'date', 'required' => true, 'value' => $old['work_started'] ?? DateHelper::display($workStarted), 'hint' => 'Shu kompaniyadagi birinchi shartnoma sanasi taklif qilindi.']);
                $field('sign_place', 'Imzolangan joy', ['value' => $old['sign_place'] ?? $c['place_en']]);
                ?>
            </div>
        </fieldset>
        <div class="flex justify-end"><button type="submit" class="<?= $primary ?>">Ko'rish va chop etish</button></div>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <?php foreach ($sections as $sectionTitle => $rows): ?>
            <section class="<?= $card ?>">
                <h2 class="<?= $heading ?>"><?= $e($sectionTitle) ?></h2>
                <dl class="space-y-2 text-sm">
                    <?php foreach ($rows as $label => $value): ?>
                        <div class="flex justify-between gap-4"><dt class="text-slate-500 dark:text-slate-400 flex-shrink-0"><?= $e($label) ?></dt><dd class="font-medium text-right text-slate-900 dark:text-white"><?= $e($value !== null && $value !== '' ? $value : '-') ?></dd></div>
                    <?php endforeach; ?>
                </dl>
            </section>
        <?php endforeach; ?>
    </div>

    <?php if ($c['status'] === 'active'): ?>
        <form action="/contracts/<?= (int)$c['id'] ?>/cancel" method="POST" onsubmit="return confirm('Shartnoma bekor qilinsinmi? Buni qaytarib bo\'lmaydi.')" class="<?= $card ?> flex flex-col sm:flex-row sm:items-end gap-4">
            <?php View::partial('field', ['name' => 'cancel_reason', 'label' => 'Shartnomani bekor qilish sababi', 'required' => true, 'class' => 'flex-1']); ?>
            <button type="submit" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl transition">Bekor qilish</button>
        </form>
    <?php endif; ?>
</div>

<script>
(() => {
    const form = document.getElementById('printForm');
    const fieldset = document.getElementById('attestationFields');
    function refresh() {
        const attestation = form.querySelector('[name="doc_attestation"]').checked;
        fieldset.hidden = fieldset.disabled = !attestation;
        form.querySelectorAll('[data-problems]').forEach(note => {
            const [type, lang] = note.dataset.problems.split('-');
            note.classList.toggle('hidden', form.querySelector(`[name="lang_${type}"]:checked`)?.value !== lang);
        });
    }
    form.addEventListener('change', refresh);
    form.querySelectorAll('[data-all]').forEach(button => button.addEventListener('click', () => {
        form.querySelectorAll(`[type="radio"][value="${button.dataset.all}"]`).forEach(radio => { radio.checked = true; });
        refresh();
    }));
    refresh();
})();
</script>
