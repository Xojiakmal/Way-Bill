<?php $f = fn(string $name, string $label, array $extra = []) => \App\Core\View::partial('field', ['name' => $name, 'label' => $label, 'value' => $values[$name] ?? ''] + $extra); ?>
<div class="max-w-4xl mx-auto space-y-6">
    <?php \App\Core\View::partial('form_header', ['heading' => 'Kompaniyani tahrirlash', 'subtitle' => $company['name'], 'backUrl' => $backUrl]); ?>
    <form action="/companies/<?= (int)$company['id'] ?>/update" method="POST" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-6 space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php
            $f('name', 'Kompaniya nomi', ['required' => true, 'class' => 'sm:col-span-2']);
            $f('inn', 'STIR (INN)', ['format' => 'inn', 'hint' => '9 ta raqam']);
            $f('director_name', 'Rahbar F.I.SH');
            $f('bank_account', 'Bank hisobraqami', ['format' => 'account', 'hint' => '20 ta raqam']);
            $f('mfo', 'MFO', ['format' => 'mfo', 'hint' => '5 ta raqam']);
            $f('bank_name', 'Bank nomi');
            $f('contact_person', 'Mas\'ul shaxs');
            $f('phone', 'Telefon', ['format' => 'phone']);
            $f('email', 'Email', ['type' => 'email']);
            $f('address', 'Yuridik manzili', ['class' => 'sm:col-span-2', 'hint' => 'Shartnoma va ishonchnomalarda chiqadi.']);
            ?>
        </div>
        <?php \App\Core\View::partial('form_actions', ['backUrl' => $backUrl]); ?>
    </form>
</div>
