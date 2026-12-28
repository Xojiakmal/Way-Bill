<?php
use App\Core\View;

$f = fn(string $name, string $label, array $extra = []) => View::partial('field', ['name' => $name, 'label' => $label, 'value' => $values[$name] ?? ''] + $extra);
$section = 'text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 border-b border-slate-200 dark:border-slate-800 pb-2';
$mode = $values['vehicle_mode'] ?? 'none';
?>
<div class="max-w-4xl mx-auto space-y-6">
    <?php View::partial('form_header', [
        'heading' => 'Haydovchini tahrirlash',
        'subtitle' => "{$driver['full_name']}" . ($driver['contract_seq_number'] ? ", shartnoma № {$driver['contract_seq_number']}" : ', shartnoma yo\'q'),
        'backUrl' => $backUrl
    ]); ?>

    <form action="/drivers/<?= (int)$driver['id'] ?>/update" method="POST" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-6 space-y-6">
        <h2 class="<?= $section ?>">Shaxsiy ma'lumotlar</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php
            $f('full_name', 'F.I.SH', ['required' => true]);
            $f('short_name', 'Qisqacha ism', ['hint' => 'Bo\'sh qoldirilsa avtomatik tuziladi']);
            $f('passport_series', 'Pasport seriya va raqami', ['required' => true, 'format' => 'passport', 'placeholder' => 'AA 1234567']);
            $f('passport_date', 'Pasport berilgan sana', ['required' => true, 'format' => 'date']);
            $f('passport_issuer', 'Pasport bergan organ', ['required' => true]);
            $f('birth_date', 'Tug\'ilgan sana', ['format' => 'date', 'hint' => 'ECTP blanki uchun kerak']);
            $f('license_number', 'Haydovchilik guvohnomasi');
            $f('region', 'Viloyat', ['required' => true]);
            $f('district', 'Tuman yoki shahar', ['required' => true]);
            $f('address', 'Mahalla va ko\'cha', ['required' => true]);
            ?>
        </div>

        <h2 class="<?= $section ?>">Kompaniya</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php
            $f('company_id', 'Kompaniya', ['type' => 'select', 'options' => $companyOptions]);
            ?>
        </div>

        <h2 class="<?= $section ?>">Transport vositasi</h2>
        <div class="space-y-4">
            <?php $f('vehicle_mode', 'Biriktirish usuli', ['type' => 'select', 'options' => [
                'existing' => 'Ro\'yxatdagi avtopoezd',
                'new' => 'Ro\'yxatda yo\'q mashina (raqami yoziladi)',
                'none' => 'Mashina yo\'q',
            ]]); ?>
            <div data-mode="existing" class="<?= $mode === 'existing' ? '' : 'hidden' ?>">
                <?php $f('coupled_pair_id', 'Avtopoezd', ['type' => 'select', 'options' => $pairOptions]); ?>
            </div>
            <div data-mode="new" class="grid grid-cols-1 sm:grid-cols-2 gap-4 <?= $mode === 'new' ? '' : 'hidden' ?>">
                <?php
                $f('new_tractor_model', 'Tortuvchi rusumi');
                $f('new_tractor_plate', 'Tortuvchi raqami', ['format' => 'plate-tractor']);
                $f('new_trailer_model', 'Tirkama rusumi');
                $f('new_trailer_plate', 'Tirkama raqami', ['format' => 'plate-trailer']);
                ?>
            </div>
        </div>
        <?php View::partial('form_actions', ['backUrl' => $backUrl]); ?>
    </form>
</div>
<script>
document.getElementById('f_vehicle_mode').addEventListener('change', function() {
    document.querySelectorAll('[data-mode]').forEach(el => el.classList.toggle('hidden', el.dataset.mode !== this.value));
});
</script>
