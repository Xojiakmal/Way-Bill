<?php
use App\Core\View;

$backUrl = $contract ? "/contracts/{$contract['id']}" : ($previous ? "/contracts/{$previous['id']}" : '/contracts');
$field = fn(string $name, string $label, array $extra = []) => View::partial('field', $extra + ['name' => $name, 'label' => $label, 'value' => $values[$name] ?? '']);
// Ruscha va inglizcha qiymat yonma-yon turadi
$pair = function (string $name, string $label, array $extra = []) use ($field) {
    $field("{$name}_ru", "{$label} (RU)", $extra);
    $field("{$name}_en", "{$label} (EN)", ['required' => false] + $extra);
};
$heading = 'text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 border-b border-slate-200 dark:border-slate-800 pb-2';
$grid = 'grid grid-cols-1 sm:grid-cols-2 gap-4';
$companyOptions = ['' => 'Tanlang'] + array_column($formOptions['companies'], 'label', 'id');
$driverOptions = ['' => 'Tanlang'] + array_column($formOptions['drivers'], 'label', 'id');
$vehicles = fn(bool $tractor) => ['' => 'Ro\'yxatda yo\'q (raqami yoziladi)'] + array_column(array_filter($formOptions['vehicles'], fn($v) => $tractor ? $v['type'] !== 'Yarim tirkama' : $v['type'] !== 'Tortuvchi'), 'label', 'id');
?>
<div class="max-w-4xl mx-auto space-y-6">
    <?php View::partial('form_header', [
        'heading' => $contract ? "Shartnoma № {$contract['full_number']}" : ($previous ? "Uzaytirish: № {$previous['full_number']} o'rniga yangi shartnoma" : 'Yangi shartnoma'),
        'subtitle' => 'Bitta shartnomadan ishonchnoma, ECTP blanki, mehnat va ijara shartnomasi chiqadi.',
        'backUrl' => $backUrl
    ]); ?>

    <form action="<?= $contract ? "/contracts/{$contract['id']}/update" : '/contracts' ?>" method="POST" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs p-6 space-y-8">
        <section class="space-y-4">
            <h2 class="<?= $heading ?>">Haydovchi va kompaniya</h2>
            <div class="<?= $grid ?>">
                <?php
                View::partial('field', ['name' => 'driver_search', 'label' => 'Haydovchini qidirish', 'placeholder' => 'Ism yoki pasport raqami', 'value' => '']);
                $field('driver_id', 'Haydovchi', ['type' => 'select', 'options' => $driverOptions, 'required' => true, 'hint' => 'Tanlansa, pasport, manzil, kompaniya va mashina o\'zi to\'ladi.']);
                $field('company_id', 'Kompaniya', ['type' => 'select', 'options' => $companyOptions, 'required' => true, 'class' => 'sm:col-span-2']);
                ?>
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="<?= $heading ?>">Raqam va muddat</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <?php
                $field('number', 'Raqam', $contract
                    ? ['required' => true]
                    : ['placeholder' => (string)$nextNumber, 'hint' => "Bo'sh qoldirilsa, № {$nextNumber} beriladi."]);
                $field('suffix', 'Qo\'shimcha', ['hint' => 'Raqamdan keyin "/" bilan yoziladi.']);
                $field('contract_date', 'Sana', ['format' => 'date', 'required' => true]);
                $field('valid_until', 'Amal qiladi', ['format' => 'date', 'required' => true]);
                ?>
            </div>
            <div class="<?= $grid ?>">
                <?php
                $field('rent_amount', 'Oylik ijara haqi (so\'m)', ['required' => true]);
                echo '<div class="hidden sm:block"></div>';
                $pair('place', 'Tuzilgan joy');
                ?>
            </div>
        </section>

        <p class="text-xs text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-800/60 rounded-xl p-4">Quyidagi qiymatlar hujjatlarda aynan shunday chiqadi. Ikkinchi til avtomatik o'girilgan, tekshirib tuzating. Bittasi bo'sh qoldirilsa, ikkinchi tildan o'zi to'ladi.</p>

        <section class="space-y-4">
            <h2 class="<?= $heading ?>">Haydovchi rekvizitlari</h2>
            <div class="<?= $grid ?>">
                <?php
                $field('driver_name', 'F.I.Sh. (pasportdagidek)', ['required' => true]);
                $field('driver_short_name', 'Qisqacha ism (imzo uchun)');
                $field('passport_number', 'Pasport', ['format' => 'passport', 'placeholder' => 'AA 1234567']);
                $field('passport_date', 'Pasport berilgan sana', ['format' => 'date']);
                $pair('passport_issuer', 'Pasport bergan organ');
                $pair('driver_address', 'Yashash manzili');
                $field('birth_date', 'Tug\'ilgan sana', ['format' => 'date', 'hint' => 'ECTP blanki uchun kerak.']);
                $field('license_number', 'Haydovchilik guvohnomasi');
                ?>
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="<?= $heading ?>">Mashina</h2>
            <div class="<?= $grid ?>">
                <?php
                $field('tractor_id', 'Tortuvchi', ['type' => 'select', 'options' => $vehicles(true)]);
                $field('trailer_id', 'Tirkama', ['type' => 'select', 'options' => $vehicles(false)]);
                ?>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <?php
                $field('tractor_model', 'Tortuvchi rusumi');
                $field('tractor_plate', 'Tortuvchi raqami');
                $field('trailer_model', 'Tirkama rusumi');
                $field('trailer_plate', 'Tirkama raqami');
                ?>
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="<?= $heading ?>">Kompaniya rekvizitlari</h2>
            <div class="<?= $grid ?>">
                <?php
                $pair('company_name', 'Nomi');
                $pair('director', 'Direktor');
                $pair('company_address', 'Yuridik manzili');
                $pair('bank_name', 'Bank');
                $field('company_inn', 'STIR (INN)', ['format' => 'inn']);
                $field('bank_account', 'Hisobraqam', ['format' => 'account']);
                $field('mfo', 'MFO', ['format' => 'mfo']);
                $field('company_phone', 'Telefon', ['format' => 'phone']);
                $field('company_email', 'Email', ['type' => 'email']);
                ?>
            </div>
        </section>

        <?php View::partial('form_actions', ['backUrl' => $backUrl, 'submitLabel' => $contract ? 'O\'zgarishlarni saqlash' : 'Shartnomani saqlash']); ?>
    </form>
</div>

<script>
(() => {
    const options = <?= View::js($formOptions) ?>;
    const autofill = <?= !empty($values['autofill']) ? 'true' : 'false' ?>;
    const el = name => document.getElementById('f_' + name);
    const byId = (rows, id) => rows.find(row => String(row.id) === String(id));
    const put = fields => Object.entries(fields).forEach(([name, value]) => {
        const input = el(name);
        if (input) input.value = value ?? '';
    });

    function fillCompany() {
        const company = byId(options.companies, el('company_id').value);
        if (company) put(company.fields);
    }

    el('company_id').addEventListener('change', fillCompany);
    el('driver_id').addEventListener('change', () => {
        const driver = byId(options.drivers, el('driver_id').value);
        if (!driver) return;
        put(driver.fields);
        if (driver.company_id) {
            el('company_id').value = driver.company_id;
            fillCompany();
        }
    });
    ['tractor', 'trailer'].forEach(kind => el(kind + '_id').addEventListener('change', () => {
        const vehicle = byId(options.vehicles, el(kind + '_id').value);
        el(kind + '_model').value = vehicle?.model ?? '';
        el(kind + '_plate').value = vehicle?.plate_number ?? '';
    }));

    // Qidiruv maydoni ro'yxatni toraytiradi, tanlangan haydovchi ro'yxatda qoladi
    const search = el('driver_search');
    search.removeAttribute('name');
    const plain = text => text.toLowerCase().replace(/\s+/g, '');
    function filterDrivers() {
        const select = el('driver_id'), current = select.value, query = plain(search.value);
        select.length = 1;
        options.drivers
            .filter(row => String(row.id) === current || plain(row.label).includes(query))
            .forEach(row => select.add(new Option(row.label, row.id)));
        select.value = current;
    }
    search.addEventListener('input', filterDrivers);
    search.addEventListener('keydown', event => {
        if (event.key !== 'Enter') return;
        event.preventDefault();
        const query = plain(search.value);
        const match = query && options.drivers.find(row => plain(row.label).includes(query));
        if (match) {
            el('driver_id').value = match.id;
            el('driver_id').dispatchEvent(new Event('change'));
        }
    });

    if (autofill) {
        fillCompany();
        el('driver_id').dispatchEvent(new Event('change'));
    }
})();
</script>
