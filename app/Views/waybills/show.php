<?php
use App\Core\DateHelper;
use App\Core\View;
use App\Models\Waybill;

$w = $waybill;
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES);
$unit = fn($v, string $suffix) => $v === null || $v === '' ? '' : "{$v} {$suffix}";
$card = 'bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs p-6';
$heading = 'text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 border-b border-slate-200 dark:border-slate-800 pb-2 mb-4';
$secondary = 'px-4 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-xl transition';
$primary = 'px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm transition';

$sections = [
    'Haydovchi va transport' => [
        'Kompaniya' => $w['company_name'],
        'Haydovchi' => $w['driver_name'],
        'Mashina' => trim("{$w['vehicle_plate']} {$w['vehicle_model']}"),
        'Tirkama' => trim("{$w['trailer_plate']} {$w['trailer_model']}"),
        'ASMAP birligi' => $w['asmap_number'],
        'Tashuv turi' => Waybill::TRIP_TYPES[$w['trip_type']],
    ],
    'Yo\'nalish va yuk' => [
        'Yo\'nalish' => "{$w['route_from']} → {$w['route_to']}",
        'Buyurtmachi' => $w['customer'],
        'Yuk' => $w['cargo_name'],
        'Og\'irligi' => $unit($w['cargo_weight'], 't'),
        'CMR raqami' => $w['cmr_number'],
        'Masofa (reja)' => $unit($w['planned_distance'], 'km'),
    ],
    'Vaqt' => [
        'Amal muddati' => DateHelper::display($w['valid_from']) . ' dan ' . DateHelper::display($w['valid_to']) . ' gacha',
        'Chiqish (reja)' => DateHelper::displayDateTime($w['planned_departure']),
        'Qaytish (reja)' => DateHelper::displayDateTime($w['planned_return']),
        'Chiqish (haqiqiy)' => DateHelper::displayDateTime($w['actual_departure']),
        'Qaytish (haqiqiy)' => DateHelper::displayDateTime($w['actual_return']),
    ],
    'Spidometr va yoqilg\'i' => [
        'Spidometr, chiqishda' => $unit($w['odometer_start'], 'km'),
        'Spidometr, qaytishda' => $unit($w['odometer_end'], 'km'),
        'Yoqilg\'i, chiqishda' => $unit($w['fuel_start'], 'l'),
        'Berilgan yoqilg\'i' => $unit($w['fuel_issued'], 'l'),
        'Yoqilg\'i, qaytishda' => $unit($w['fuel_end'], 'l'),
    ],
];
$field = fn(string $name, string $label, array $options = []) => View::partial('field', $options + ['name' => $name, 'label' => $label, 'value' => $old[$name] ?? '', 'required' => true]);
?>
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <?php View::partial('form_header', ['heading' => $w['number'], 'subtitle' => DateHelper::display($w['issue_date']) . ' sanasidagi yo\'l varaqasi', 'backUrl' => '/waybills']); ?>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap <?= Waybill::STATUS_CLASSES[$w['status']] ?>"><?= $e(Waybill::STATUSES[$w['status']]) ?></span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <?php if ($w['status'] === 'draft'): ?>
                <form action="/waybills/<?= (int)$w['id'] ?>/delete" method="POST" onsubmit="return confirm('Qoralama o\'chirilsinmi?')"><button type="submit" class="px-4 py-2.5 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-xs font-semibold rounded-xl transition">O'chirish</button></form>
                <a href="/waybills/<?= (int)$w['id'] ?>/edit" class="<?= $secondary ?>">Tahrirlash</a>
            <?php endif; ?>
            <a href="/waybills/<?= (int)$w['id'] ?>/print" target="_blank" class="<?= $secondary ?>">Chop etish</a>
        </div>
    </div>

    <?php if ($w['status'] === 'draft'): ?>
        <form action="/waybills/<?= (int)$w['id'] ?>/issue" method="POST" class="<?= $card ?> flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-sm text-slate-700 dark:text-slate-300">
                <?php if ($warnings): ?>
                    <strong class="block text-amber-700 dark:text-amber-400 mb-1">Reys tugaguncha muddati yetmaydigan hujjatlar:</strong>
                    <ul class="list-disc pl-5 space-y-0.5"><?php foreach ($warnings as $warning): ?><li><?= $e($warning) ?></li><?php endforeach; ?></ul>
                    <label class="flex items-center gap-2 mt-3 font-semibold"><input type="checkbox" name="confirm_expired" value="1" required class="w-4 h-4"> Bilaman, shunga qaramay beraman</label>
                <?php else: ?>
                    Ma'lumotlarni tekshiring. Berilgandan keyin varaqa tahrirlanmaydi.
                <?php endif; ?>
            </div>
            <button type="submit" class="<?= $primary ?> flex-shrink-0">Haydovchiga berish</button>
        </form>
    <?php endif; ?>

    <?php if ($w['status'] === 'closed'): ?>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php foreach (['Bosib o\'tilgan yo\'l' => $unit($w['distance'], 'km'), 'Sarflangan yoqilg\'i' => $unit($w['fuel_used'], 'l'), 'O\'rtacha sarf' => $unit($w['fuel_per_100'], 'l / 100 km')] as $label => $value): ?>
                <div class="<?= $card ?>"><span class="block text-xs font-semibold text-slate-500 dark:text-slate-400"><?= $e($label) ?></span><span class="block text-2xl font-bold mt-1 text-slate-900 dark:text-white"><?= $e($value ?: '-') ?></span></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($w['status'] === 'cancelled'): ?>
        <div class="<?= $card ?> text-sm text-slate-700 dark:text-slate-300"><strong>Bekor qilish sababi:</strong> <?= $e($w['cancel_reason']) ?></div>
    <?php endif; ?>

    <?php if ($w['status'] === 'issued'): ?>
        <form action="/waybills/<?= (int)$w['id'] ?>/close" method="POST" class="<?= $card ?> space-y-4">
            <h2 class="<?= $heading ?>">Reysdan qaytdi: varaqani yopish</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php
                $field('actual_departure', 'Haqiqiy chiqish vaqti', ['type' => 'datetime-local', 'value' => str_replace(' ', 'T', (string)($old['actual_departure'] ?? $w['planned_departure']))]);
                $field('actual_return', 'Haqiqiy qaytish vaqti', ['type' => 'datetime-local']);
                $field('odometer_end', 'Qaytishdagi spidometr (km)', ['hint' => "Chiqishda: {$w['odometer_start']} km"]);
                $field('fuel_issued', 'Jami berilgan yoqilg\'i (l)', ['value' => $old['fuel_issued'] ?? $w['fuel_issued'] ?? 0, 'hint' => 'Yo\'lda quyilgani bilan birga.']);
                $field('fuel_end', 'Qaytishdagi yoqilg\'i (l)', ['hint' => "Chiqishda: {$w['fuel_start']} l"]);
                ?>
            </div>
            <div class="flex justify-end"><button type="submit" class="<?= $primary ?>">Varaqani yopish</button></div>
        </form>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <?php foreach ($sections as $sectionTitle => $rows): ?>
            <section class="<?= $card ?>">
                <h2 class="<?= $heading ?>"><?= $e($sectionTitle) ?></h2>
                <dl class="space-y-2 text-sm">
                    <?php foreach ($rows as $label => $value): ?>
                        <div class="flex justify-between gap-4"><dt class="text-slate-500 dark:text-slate-400"><?= $e($label) ?></dt><dd class="font-medium text-right text-slate-900 dark:text-white"><?= $e($value !== null && $value !== '' ? $value : '-') ?></dd></div>
                    <?php endforeach; ?>
                </dl>
            </section>
        <?php endforeach; ?>
    </div>

    <?php if ($w['notes'] || $w['expiry_warnings']): ?>
        <section class="<?= $card ?> text-sm text-slate-700 dark:text-slate-300 space-y-3">
            <?php if ($w['notes']): ?><p><strong>Izoh:</strong> <?= nl2br($e($w['notes'])) ?></p><?php endif; ?>
            <?php if ($w['expiry_warnings']): ?><p><strong>Berishda tasdiqlangan ogohlantirishlar:</strong><br><?= nl2br($e($w['expiry_warnings'])) ?></p><?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if ($w['status'] === 'issued'): ?>
        <form action="/waybills/<?= (int)$w['id'] ?>/cancel" method="POST" onsubmit="return confirm('Varaqa bekor qilinsinmi? Buni qaytarib bo\'lmaydi.')" class="<?= $card ?> flex flex-col sm:flex-row sm:items-end gap-4">
            <?php View::partial('field', ['name' => 'cancel_reason', 'label' => 'Reys bo\'lmadimi? Sababini yozing', 'required' => true, 'class' => 'flex-1']); ?>
            <button type="submit" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl transition">Bekor qilish</button>
        </form>
    <?php endif; ?>
</div>
