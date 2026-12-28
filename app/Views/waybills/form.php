<?php
use App\Core\View;
use App\Models\Waybill;

$backUrl = $waybill ? "/waybills/{$waybill['id']}" : '/waybills';
$field = fn(string $name, string $label, array $options = []) => View::partial('field', $options + ['name' => $name, 'label' => $label, 'value' => $values[$name] ?? '']);
// Bazadagi "Y-m-d H:i" ni datetime-local maydoni uchun "Y-m-dTH:i" qilamiz
$dateTime = fn(string $name) => ['type' => 'datetime-local', 'value' => str_replace(' ', 'T', (string)($values[$name] ?? ''))];
$heading = 'text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 border-b border-slate-200 dark:border-slate-800 pb-2';
$grid = 'grid grid-cols-1 sm:grid-cols-2 gap-4';
?>
<div class="max-w-4xl mx-auto space-y-6">
    <?php View::partial('form_header', [
        'heading' => $waybill ? "Qoralama {$waybill['number']}" : 'Yangi yo\'l varaqasi',
        'subtitle' => 'Avval qoralama saqlanadi, keyin tekshirib haydovchiga beriladi.',
        'backUrl' => $backUrl
    ]); ?>

    <form action="<?= $waybill ? "/waybills/{$waybill['id']}/update" : '/waybills' ?>" method="POST" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs p-6 space-y-8">
        <section class="space-y-4">
            <h2 class="<?= $heading ?>">Haydovchi va transport</h2>
            <div class="<?= $grid ?>">
                <?php
                $field('company_id', 'Kompaniya', ['type' => 'select', 'options' => $companyOptions, 'required' => true]);
                $field('asmap_unit_id', 'ASMAP birligi', ['type' => 'select', 'options' => ['' => 'Tanlanmagan'], 'hint' => 'Tanlansa, haydovchi va transport o\'zi to\'ladi.']);
                $field('driver_id', 'Haydovchi', ['type' => 'select', 'options' => ['' => 'Tanlang'], 'required' => true]);
                $field('vehicle_id', 'Mashina', ['type' => 'select', 'options' => ['' => 'Tanlang'], 'required' => true]);
                $field('trailer_id', 'Tirkama', ['type' => 'select', 'options' => ['' => 'Tirkamasiz']]);
                $field('trip_type', 'Tashuv turi', ['type' => 'select', 'options' => Waybill::TRIP_TYPES]);
                ?>
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="<?= $heading ?>">Sana va amal muddati</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <?php
                $field('issue_date', 'Varaqa sanasi', ['format' => 'date', 'required' => true]);
                $field('valid_from', 'Amal boshlanishi', ['format' => 'date', 'required' => true]);
                $field('valid_to', 'Amal tugashi', ['format' => 'date', 'required' => true]);
                ?>
            </div>
            <div class="<?= $grid ?>">
                <?php
                $field('planned_departure', 'Reja bo\'yicha chiqish', $dateTime('planned_departure'));
                $field('planned_return', 'Reja bo\'yicha qaytish', $dateTime('planned_return'));
                ?>
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="<?= $heading ?>">Yo'nalish va yuk</h2>
            <div class="<?= $grid ?>">
                <?php
                $field('route_from', 'Qayerdan', ['required' => true, 'placeholder' => 'Farg\'ona']);
                $field('route_to', 'Qayerga', ['required' => true, 'placeholder' => 'Toshkent']);
                $field('customer', 'Buyurtmachi');
                $field('planned_distance', 'Masofa (km)');
                $field('cargo_name', 'Yuk nomi');
                $field('cargo_weight', 'Yuk og\'irligi (tonna)');
                $field('cmr_number', 'CMR raqami', ['hint' => 'Xalqaro tashuv uchun.']);
                ?>
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="<?= $heading ?>">Chiqishdagi ko'rsatkichlar</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <?php
                $field('odometer_start', 'Spidometr (km)', ['hint' => 'Oxirgi yopilgan varaqadan o\'zi to\'ladi.']);
                $field('fuel_start', 'Yoqilg\'i qoldig\'i (l)');
                $field('fuel_issued', 'Berilgan yoqilg\'i (l)');
                ?>
            </div>
            <?php $field('notes', 'Izoh', ['type' => 'textarea']); ?>
        </section>

        <?php View::partial('form_actions', ['backUrl' => $backUrl, 'submitLabel' => 'Qoralamani saqlash']); ?>
    </form>
</div>

<script>
(() => {
    const options = <?= View::js($formOptions) ?>;
    const readings = <?= View::js((object)$lastReadings) ?>;
    const initial = <?= View::js(array_intersect_key($values, array_flip(['driver_id', 'vehicle_id', 'trailer_id', 'asmap_unit_id']))) ?>;
    const el = name => document.getElementById('f_' + name);

    // Ro'yxatda faqat tanlangan kompaniyaning yozuvlari qoladi
    function fill(name, rows, selected) {
        const select = el(name);
        select.length = 1;
        rows.forEach(row => select.add(new Option(row.label, row.id)));
        select.value = selected ?? '';
        if (select.selectedIndex < 0) select.value = '';
    }

    function fillAll(selected) {
        const company = el('company_id').value;
        const own = row => String(row.company_id) === company;
        fill('asmap_unit_id', options.units.filter(own), selected.asmap_unit_id);
        fill('driver_id', options.drivers.filter(row => !row.company_id || own(row)), selected.driver_id);
        fill('vehicle_id', options.vehicles.filter(row => own(row) && row.type !== 'Yarim tirkama'), selected.vehicle_id);
        fill('trailer_id', options.vehicles.filter(row => own(row) && row.type !== 'Tortuvchi'), selected.trailer_id);
    }

    // Mashina almashsa, oldingi mashinadan avtomatik olingan qiymatlar ham almashadi. Qo'lda yozilgani qoladi.
    const autofilled = {};
    function fillReadings() {
        const last = readings[el('vehicle_id').value] || {};
        [['odometer_start', last.odometer], ['fuel_start', last.fuel]].forEach(([name, value]) => {
            const input = el(name);
            if (input.value === '' || input.value === autofilled[name]) {
                input.value = value ?? '';
                autofilled[name] = input.value;
            }
        });
    }

    el('company_id').addEventListener('change', () => { fillAll({}); fillReadings(); });
    el('asmap_unit_id').addEventListener('change', () => {
        const unit = options.units.find(row => String(row.id) === el('asmap_unit_id').value);
        if (!unit) return;
        el('driver_id').value = unit.driver_id;
        el('vehicle_id').value = unit.vehicle_id;
        el('trailer_id').value = unit.trailer_id ?? '';
        fillReadings();
    });
    el('vehicle_id').addEventListener('change', fillReadings);

    fillAll(initial);
})();
</script>
