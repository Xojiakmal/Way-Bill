<?php
use App\Core\View;
use App\Models\Vehicle;

$isTractor = $vehicle['type'] === Vehicle::TYPE_TRACTOR;
$f = fn(string $name, string $label, array $extra = []) => View::partial('field', ['name' => $name, 'label' => $label, 'value' => $values[$name] ?? ''] + $extra);
$section = 'text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 border-b border-slate-200 dark:border-slate-800 pb-2';
?>
<div class="max-w-4xl mx-auto space-y-6">
    <?php View::partial('form_header', [
        'heading' => $vehicle['type'] . ' ' . $vehicle['plate_number'],
        'subtitle' => "Korxona: {$vehicle['company_name']}. Turi va korxonasi o'zgartirilmaydi.",
        'backUrl' => $backUrl
    ]); ?>

    <?php if ($vehicle['paired_vehicle_id']): ?>
        <div class="p-4 bg-blue-50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-900 rounded-xl text-xs text-blue-800 dark:text-blue-200">
            <?php if ($isBuiltIn): ?>
                Yuk qismi o'zida bo'lgan mashina: raqam, rusum, texpasport va litsenziya ikkala yozuvda (Tortuvchi va Tirkama) birga yangilanadi.
            <?php else: ?>
                Bog'langan juftligi: <strong><?= htmlspecialchars($vehicle['paired_type'] . ' ' . $vehicle['paired_plate_number']) ?></strong>.
            <?php endif; ?>
            <a class="underline font-semibold" href="/vehicles/<?= (int)$vehicle['paired_vehicle_id'] ?>/edit"><?= htmlspecialchars($vehicle['paired_type']) ?> yozuvini ochish</a>
        </div>
    <?php endif; ?>

    <form action="/vehicles/<?= (int)$vehicle['id'] ?>/update" method="POST" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-6 space-y-6">
        <h2 class="<?= $section ?>">Asosiy ma'lumotlar</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php
            $f('plate_number', 'Davlat raqami', ['required' => true, 'format' => $isTractor || $isBuiltIn ? 'plate-tractor' : 'plate-trailer']);
            $f('model', 'Rusumi', ['required' => true]);
            $f('serial_number', 'Seriya raqami (VIN)', ['required' => true, 'format' => 'vin']);
            $f('passport_issuer', 'Texpasport bergan organ', ['required' => true]);
            $f('passport_date', 'Texpasport sanasi', ['required' => true, 'format' => 'date']);
            ?>
        </div>
        <h2 class="<?= $section ?>">Litsenziya</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <?php
            $f('license_number', 'Raqami', ['required' => true]);
            $f('license_start_date', 'Olingan sana', ['required' => true, 'format' => 'date']);
            $f('license_end_date', 'Tugash sanasi', ['required' => true, 'format' => 'date']);
            ?>
        </div>
        <?php if (!$isTractor): ?>
            <h2 class="<?= $section ?>">Bojxona tasdig'i va yuk sig'imi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <?php
                $f('customs_number', 'Tasdiq raqami', ['required' => true]);
                $f('customs_start_date', 'Olingan sana', ['format' => 'date']);
                $f('customs_end_date', 'Tugash sanasi', ['required' => true, 'format' => 'date']);
                $f('max_weight', 'Maksimal og\'irlik (tonna)', ['required' => true, 'format' => 'decimal']);
                $f('max_volume', 'Maksimal sig\'im (m³)', ['required' => true, 'format' => 'decimal']);
                ?>
            </div>
        <?php endif; ?>
        <?php View::partial('form_actions', ['backUrl' => $backUrl]); ?>
    </form>
</div>
