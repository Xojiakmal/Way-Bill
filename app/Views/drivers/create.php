<?php
$old = $oldInput ?? [];
$regionsList = [
    'Toshkent shahri',
    'Toshkent viloyati',
    'Andijon viloyati',
    'Buxoro viloyati',
    'Farg\'ona viloyati',
    'Jizzax viloyati',
    'Xorazm viloyati',
    'Namangan viloyati',
    'Navoiy viloyati',
    'Qashqadaryo viloyati',
    'Qoraqalpog\'iston Respublikasi',
    'Samarqand viloyati',
    'Sirdaryo viloyati',
    'Surxondaryo viloyati'
];

// Combobox lar uchun JSON formatdagi ma'lumotlar
$regionsJson = array_map(fn($r) => ['id' => $r, 'label' => $r], $regionsList);
$companiesJson = array_map(fn($c) => ['id' => $c['id'], 'label' => $c['name'], 'sub' => 'STIR: ' . ($c['inn'] ?? '—')], $companies);
$pairsJson = array_map(fn($p) => [
    'id' => $p['tractor_id'],
    'label' => "{$p['tractor_plate']} ({$p['tractor_model']}) + {$p['trailer_plate']} ({$p['trailer_model']})",
    'sub' => "Korxona: {$p['company_name']}"
], $coupledPairs);
?>
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Sarlavha va Bekor qilish paneli (Mashina qo'shish bilan bir xil) -->
    <div class="flex items-center justify-between bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs transition-colors">
        <div>
            <div class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider mb-1">
                <?= $selectedCompany ? htmlspecialchars($selectedCompany['name']) : 'Barcha kompaniyalar uchun' ?>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Yangi haydovchi qo'shish</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Haydovchining shaxsiy ma'lumotlari, shartnomalari va transport vositasini ro'yxatga olish</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/drivers" class="px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl transition">
                Bekor qilish &times;
            </a>
        </div>
    </div>

    <!-- Progress Tracker (Mashina qo'shish bilan bir xil) -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs transition-colors">
        <div id="stepsProgressTrack" class="flex items-center justify-between relative">
            <!-- Dinamik chiziladigan qadamlar JS tomonidan yangilanadi -->
        </div>
    </div>

    <!-- Wizard Form Card (Mashina qo'shish bilan bir xil) -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-6 sm:p-8 transition-colors">
        <form id="driverWizardForm" action="/drivers" method="POST" novalidate>
            <!-- 1-BOSQICH: Shaxsiy va Pasport ma'lumotlari -->
            <div id="step-1" class="wizard-step space-y-6">
                <div class="border-b border-slate-100 dark:border-slate-800 pb-3 flex items-center justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 text-xs font-semibold rounded-full mb-1">1-bosqich: Shaxsiy ma'lumotlar</span>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Haydovchining shaxsiy va pasport rekvizitlari</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Haydovchining pasporti, yashash manzili va shartnoma raqamlari</p>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-lg">👨‍✈️</span>
                </div>

                <!-- F.I.SH va Qisqacha ism -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="md:col-span-2">
                        <label for="fullNameInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            To'liq F.I.SH <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="fullNameInput" 
                               name="full_name" 
                               required 
                               value="<?= htmlspecialchars($old['full_name'] ?? '') ?>"
                               placeholder="Masalan: Abdullayev Rustam Shavkatovich"
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_full_name" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <div>
                        <label for="shortNameInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Qisqacha ism (P. Palonchi) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="shortNameInput" 
                               name="short_name" 
                               required 
                               value="<?= htmlspecialchars($old['short_name'] ?? '') ?>"
                               placeholder="R. Abdullayev"
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-semibold text-blue-600 dark:text-blue-400 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p class="text-[10px] text-slate-400 mt-1">F.I.SH yozilganda avtomatik to'ldiriladi</p>
                        <p id="err_short_name" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>
                </div>

                <!-- Pasport seriya, sana va organ -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label for="passportSeriesInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Pasport seriya va raqam <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="passportSeriesInput" 
                               name="passport_series" 
                               required 
                               maxlength="10"
                               data-format="passport"
                               value="<?= htmlspecialchars($old['passport_series'] ?? '') ?>"
                               placeholder="AA 1234567"
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono font-bold uppercase text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_passport_series" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <div>
                        <label for="passportDateInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Pasport berilgan sana <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="passportDateInput" 
                                   name="passport_date" 
                                   required 
                                   data-format="date"
                                   placeholder="dd-mm-yyyy"
                                   maxlength="10"
                                   value="<?= htmlspecialchars($old['passport_date'] ?? '') ?>"
                                   class="date-input w-full pl-3.5 pr-10 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <input type="date" id="passportDatePicker" tabindex="-1" class="absolute right-2 top-2.5 w-6 h-6 opacity-0 cursor-pointer">
                            <div class="absolute right-3 top-2.5 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <p id="err_passport_date" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <div>
                        <label for="passportIssuerInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Pasport bergan organ <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="passportIssuerInput" 
                               name="passport_issuer" 
                               required 
                               value="<?= htmlspecialchars($old['passport_issuer'] ?? '') ?>"
                               placeholder="Masalan: Chilonzor tumani IIB"
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_passport_issuer" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>
                </div>

                <!-- Yashash manzili: Qidiruvli Combobox bilan -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2">
                    <!-- Viloyat (Qidiruvli Combobox - Enter bilan!) -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Viloyat <span class="text-rose-500">*</span>
                        </label>
                        <div class="searchable-combobox relative" id="regionCombobox">
                            <input type="hidden" name="region" id="region_value" value="<?= htmlspecialchars($old['region'] ?? '') ?>">
                            
                            <!-- Tanlangan nishon -->
                            <div class="selected-badge hidden items-center justify-between p-2.5 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 rounded-xl">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                    <span class="selected-text font-semibold text-xs text-blue-900 dark:text-blue-200"></span>
                                </div>
                                <button type="button" class="clear-btn text-blue-400 hover:text-rose-500 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <!-- Qidiruv inputi -->
                            <div class="search-input-box relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <input type="text" 
                                       class="combobox-search-input w-full pl-9 pr-14 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Viloyatni yozing...">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center gap-1 pointer-events-none text-[10px] font-semibold text-slate-400">
                                    <kbd class="px-1.5 py-0.5 bg-slate-200 dark:bg-slate-700 rounded text-[9px]">Enter</kbd>
                                </div>
                            </div>

                            <!-- Natijalar ro'yxati -->
                            <div class="combobox-dropdown hidden absolute left-0 right-0 top-full mt-1.5 max-h-48 overflow-y-auto bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl z-40 divide-y divide-slate-100 dark:divide-slate-700/60"></div>
                        </div>
                        <p id="err_region" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <div>
                        <label for="districtInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Tuman / Shahar <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="districtInput" 
                               name="district" 
                               required 
                               value="<?= htmlspecialchars($old['district'] ?? '') ?>"
                               placeholder="Masalan: Chilonzor tumani"
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_district" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <div>
                        <label for="addressInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Mahalla, ko'cha, uy <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="addressInput" 
                               name="address" 
                               required 
                               value="<?= htmlspecialchars($old['address'] ?? '') ?>"
                               placeholder="Masalan: Do'mbirobod MFY, 15-uy"
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_address" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>
                </div>

                <!-- Kompaniya (Qidiruvli Combobox - Enter bilan!) va Ijara shartnomasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2 border-t border-slate-100 dark:border-slate-800">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Biriktiriladigan korxona
                        </label>
                        <div class="searchable-combobox relative" id="companyCombobox">
                            <input type="hidden" name="company_id" id="company_value" value="<?= htmlspecialchars((string)($old['company_id'] ?? ($selectedCompany['id'] ?? ''))) ?>">
                            
                            <div class="selected-badge hidden items-center justify-between p-2.5 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 rounded-xl">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                    <span class="selected-text font-semibold text-xs text-blue-900 dark:text-blue-200"></span>
                                </div>
                                <button type="button" class="clear-btn text-blue-400 hover:text-rose-500 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <div class="search-input-box relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <input type="text" 
                                       class="combobox-search-input w-full pl-9 pr-14 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Kompaniya nomini yozing...">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center gap-1 pointer-events-none text-[10px] font-semibold text-slate-400">
                                    <kbd class="px-1.5 py-0.5 bg-slate-200 dark:bg-slate-700 rounded text-[9px]">Enter</kbd>
                                </div>
                            </div>

                            <div class="combobox-dropdown hidden absolute left-0 right-0 top-full mt-1.5 max-h-48 overflow-y-auto bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl z-40 divide-y divide-slate-100 dark:divide-slate-700/60"></div>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-1">Tanlanmasa: barcha kompaniyalar uchun ochiq qoladi</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="birthDateInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Tug'ilgan sana</label>
                            <input type="text" id="birthDateInput" name="birth_date" data-format="date" maxlength="10" placeholder="dd-mm-yyyy" value="<?= htmlspecialchars($old['birth_date'] ?? '') ?>" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <p class="text-[10px] text-slate-400 mt-1">ECTP blanki uchun kerak</p>
                        </div>
                        <div>
                            <label for="licenseNumberInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Guvohnoma</label>
                            <input type="text" id="licenseNumberInput" name="license_number" placeholder="AF 1234567" value="<?= htmlspecialchars($old['license_number'] ?? '') ?>" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2-BOSQICH: Transport vositasi biriktirish -->
            <div id="step-2" class="wizard-step hidden space-y-6">
                <div class="border-b border-slate-100 dark:border-slate-800 pb-3 flex items-center justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 text-xs font-semibold rounded-full mb-1">2-bosqich: Transport vositasi</span>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Haydovchiga transport vositasi biriktirish</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Mavjud bog'langan avtopoezdni tanlang, yangi mashina kiriting yoki mashinasiz saqlang</p>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-lg">🚛</span>
                </div>

                <!-- 3 ta Katta Tanlov Kartochkalari (Mashina qo'shish bilan bir xil dizayn) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <!-- 1: Mavjud avtopoezd -->
                    <label class="vehicle-choice-card cursor-pointer block border-2 border-slate-200 dark:border-slate-700 hover:border-blue-500 rounded-2xl p-5 text-center transition-all duration-200 bg-slate-50/60 dark:bg-slate-800/40 relative">
                        <input type="radio" name="vehicle_mode" value="existing" checked class="sr-only" onchange="window.switchVehicleMode('existing')">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center mx-auto mb-3 font-bold text-xl">
                            🔗
                        </div>
                        <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 mb-1">Mavjud avtopoezd</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Bazadagi bog'langan Tortuvchi va Tirkamani biriktirish</p>
                        <div class="mt-3 inline-block text-[11px] font-semibold text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-950/40 px-2.5 py-0.5 rounded-full mode-indicator">
                            Tanlangan &bull;
                        </div>
                    </label>

                    <!-- 2: Yangi kiritish -->
                    <label class="vehicle-choice-card cursor-pointer block border-2 border-slate-200 dark:border-slate-700 hover:border-blue-500 rounded-2xl p-5 text-center transition-all duration-200 bg-slate-50/60 dark:bg-slate-800/40 relative">
                        <input type="radio" name="vehicle_mode" value="new" class="sr-only" onchange="window.switchVehicleMode('new')">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mx-auto mb-3 font-bold text-xl">
                            ➕
                        </div>
                        <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 mb-1">Yangi mashinalar</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Tortuvchi va Tirkama raqamlarini to'g'ridan-to'g'ri kiritish</p>
                        <div class="mt-3 inline-block text-[11px] font-semibold text-slate-500 border border-slate-200 dark:border-slate-700 px-2.5 py-0.5 rounded-full mode-indicator">
                            Tanlash &rarr;
                        </div>
                    </label>

                    <!-- 3: Mashina yo'q -->
                    <label class="vehicle-choice-card cursor-pointer block border-2 border-slate-200 dark:border-slate-700 hover:border-blue-500 rounded-2xl p-5 text-center transition-all duration-200 bg-slate-50/60 dark:bg-slate-800/40 relative">
                        <input type="radio" name="vehicle_mode" value="none" class="sr-only" onchange="window.switchVehicleMode('none')">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center mx-auto mb-3 font-bold text-xl">
                            🚫
                        </div>
                        <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 mb-1">Mashina yo'q</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Haydovchini mashinasiz ro'yxatga olish</p>
                        <div class="mt-3 inline-block text-[11px] font-semibold text-slate-500 border border-slate-200 dark:border-slate-700 px-2.5 py-0.5 rounded-full mode-indicator">
                            Tanlash &rarr;
                        </div>
                    </label>
                </div>

                <input type="hidden" name="has_no_vehicle" id="has_no_vehicle_input" value="0">
                <input type="hidden" name="new_vehicle_mode" id="new_vehicle_mode_input" value="0">

                <!-- 1-VARIANT: Mavjud bog'langan juftlikni tanlash (Qidiruvli Combobox - Enter bilan!) -->
                <div id="boxExistingPair" class="p-5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-200 dark:border-slate-700 space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                        Bog'langan Avtopoezdni tanlash <span class="text-rose-500">*</span>
                    </label>

                    <div class="searchable-combobox relative" id="pairCombobox">
                        <input type="hidden" name="coupled_pair_id" id="coupled_pair_value" value="<?= htmlspecialchars((string)($old['coupled_pair_id'] ?? '')) ?>">
                        
                        <div class="selected-badge hidden items-center justify-between p-3 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 rounded-xl">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                <span class="selected-text font-bold text-xs text-blue-900 dark:text-blue-200"></span>
                            </div>
                            <button type="button" class="clear-btn text-blue-400 hover:text-rose-500 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="search-input-box relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" 
                                   class="combobox-search-input w-full pl-10 pr-16 py-2.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="Mashina raqami yoki rusumini yozib Enter bosing...">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center gap-1 pointer-events-none text-[10px] font-semibold text-slate-400">
                                <kbd class="px-1.5 py-0.5 bg-slate-200 dark:bg-slate-700 rounded text-[9px]">Enter</kbd>
                            </div>
                        </div>

                        <div class="combobox-dropdown hidden absolute left-0 right-0 top-full mt-1.5 max-h-52 overflow-y-auto bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl z-40 divide-y divide-slate-100 dark:divide-slate-700/60"></div>
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Enter bosilganda o'xshash avtopoezdlar chiqadi (Tortuvchi va Yarim tirkama birgalikda biriktiriladi)</p>
                    <p id="err_pair" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                </div>

                <!-- 2-VARIANT: Yangi mashinalarni kiritish -->
                <div id="boxNewVehicle" class="hidden p-5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-200 dark:border-slate-700 space-y-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 block">Yangi transport vositalarini kiritish</span>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700 space-y-3">
                            <span class="text-xs font-bold text-sky-600 dark:text-sky-400 uppercase block">1. Tortuvchi</span>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Rusumi</label>
                                <input type="text" name="new_tractor_model" placeholder="MAN TGX 18.440" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Raqami</label>
                                <input type="text" name="new_tractor_plate" data-format="plate-tractor" placeholder="40 444 JBA" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-sm font-mono-plate font-bold uppercase text-slate-900 dark:text-white">
                            </div>
                        </div>

                        <div class="p-4 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700 space-y-3">
                            <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase block">2. Tirkama / Yarim tirkama</span>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Rusumi</label>
                                <input type="text" name="new_trailer_model" placeholder="Krone Cool Liner" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Raqami</label>
                                <input type="text" name="new_trailer_plate" data-format="plate-trailer" placeholder="40 5530 BA" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-sm font-mono-plate font-bold uppercase text-slate-900 dark:text-white">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3-VARIANT: Mashina yo'q xabarnomasi -->
                <div id="boxNoVehicleNotice" class="hidden p-4 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-300 text-xs flex items-center gap-3">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><strong>"Mashina yo'q" rejimi tanlandi.</strong> Haydovchi transport vositalarisiz saqlanadi. Keyinchalik istalgan vaqtda haydovchiga avtopoezd biriktirishingiz mumkin.</span>
                </div>
            </div>

            <!-- 3-BOSQICH: Yakuniy Tasdiqlash (Mashina qo'shish bilan bir xil) -->
            <div id="step-3" class="wizard-step hidden space-y-6">
                <div class="border-b border-slate-100 dark:border-slate-800 pb-3">
                    <span class="inline-block px-3 py-1 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-xs font-semibold rounded-full mb-1">Yakuniy bosqich</span>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Haydovchi ma'lumotlarini tasdiqlash</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Iltimos, kiritilgan barcha rekvizitlarni tekshirib chiqing va tasdiqlang</p>
                </div>

                <div id="driverSummaryContainer" class="space-y-4">
                    <!-- Dinamik ravishda JS to'ldiradi -->
                </div>
            </div>

            <!-- Navigatsiya tugmalari (Mashina qo'shish bilan bir xil) -->
            <div class="mt-8 pt-5 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <button type="button" 
                            id="btnPrev" 
                            onclick="window.driverWizardPrev()" 
                            class="hidden px-5 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl transition flex items-center gap-1.5">
                        &larr; <span>Orqaga</span>
                    </button>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" 
                            id="btnNext" 
                            onclick="window.driverWizardNext()" 
                            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-semibold rounded-xl shadow-sm transition flex items-center gap-1.5">
                        <span>Keyingi</span> &rarr;
                    </button>

                    <label id="makeContract" class="hidden flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300">
                        <input type="checkbox" name="make_contract" value="1" checked class="w-4 h-4 accent-blue-600">
                        Keyin shartnoma tuzish
                    </label>

                    <button type="button" 
                            id="btnSubmit" 
                            onclick="window.submitDriverForm()" 
                            class="hidden px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow-sm transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Tasdiqlash va Saqlash</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Searchable Combobox JS moduli yuklash -->
<?php \App\Core\View::partial('combobox_script'); ?>

<script>
let currentStepIndex = 1;
let currentVehicleMode = 'existing';

const driverSteps = [
    { id: 'step-1', num: 1, label: 'Shaxsiy ma\'lumotlar' },
    { id: 'step-2', num: 2, label: 'Transport vositasi' },
    { id: 'step-3', num: 3, label: 'Tasdiqlash' }
];

function renderProgressTracker() {
    const container = document.getElementById('stepsProgressTrack');
    container.innerHTML = '';

    const trackLine = document.createElement('div');
    trackLine.className = 'absolute top-1/2 left-0 right-0 -translate-y-1/2 h-1 bg-slate-200 dark:bg-slate-800 -z-0';
    container.appendChild(trackLine);

    driverSteps.forEach((step, idx) => {
        const stepNum = idx + 1;
        const isCurrent = (currentStepIndex === stepNum);
        const isCompleted = (stepNum < currentStepIndex);

        const stepEl = document.createElement('div');
        stepEl.className = 'flex flex-col items-center relative z-10';

        let badgeBg = 'bg-slate-200 dark:bg-slate-800 text-slate-500 dark:text-slate-400';
        let textClass = 'text-slate-400 dark:text-slate-500';

        if (isCurrent) {
            badgeBg = 'bg-blue-600 text-white ring-4 ring-blue-500/20 shadow-md';
            textClass = 'text-blue-600 dark:text-blue-400 font-bold';
        } else if (isCompleted) {
            badgeBg = 'bg-emerald-600 text-white shadow-sm';
            textClass = 'text-emerald-700 dark:text-emerald-400 font-semibold';
        }

        stepEl.innerHTML = `
            <div class="w-9 h-9 rounded-full ${badgeBg} flex items-center justify-center font-bold text-xs transition-all duration-200">
                ${isCompleted ? '&#10003;' : stepNum}
            </div>
            <span class="text-[11px] mt-1.5 ${textClass} whitespace-nowrap">${step.label}</span>
        `;
        container.appendChild(stepEl);
    });
}

function showStep(index) {
    currentStepIndex = index;

    document.querySelectorAll('.wizard-step').forEach(el => el.classList.add('hidden'));
    const target = document.getElementById('step-' + index);
    if (target) target.classList.remove('hidden');

    const btnPrev = document.getElementById('btnPrev');
    const btnNext = document.getElementById('btnNext');
    const btnSubmit = document.getElementById('btnSubmit');

    if (index === 1) {
        btnPrev.classList.add('hidden');
        btnNext.classList.remove('hidden');
        btnSubmit.classList.add('hidden');
        document.getElementById('makeContract').classList.add('hidden');
    } else if (index === 2) {
        btnPrev.classList.remove('hidden');
        btnNext.classList.remove('hidden');
        btnSubmit.classList.add('hidden');
        document.getElementById('makeContract').classList.add('hidden');
    } else if (index === 3) {
        btnPrev.classList.remove('hidden');
        btnNext.classList.add('hidden');
        btnSubmit.classList.remove('hidden');
        document.getElementById('makeContract').classList.remove('hidden');
        buildSummary();
    }

    renderProgressTracker();
}

window.driverWizardNext = function() {
    if (!validateCurrentStep()) return;
    if (currentStepIndex < 3) {
        showStep(currentStepIndex + 1);
    }
};

window.driverWizardPrev = function() {
    if (currentStepIndex > 1) {
        showStep(currentStepIndex - 1);
    }
};

window.switchVehicleMode = function(mode) {
    currentVehicleMode = mode;
    const hasNoVehInput = document.getElementById('has_no_vehicle_input');
    const newVehInput = document.getElementById('new_vehicle_mode_input');

    const boxExisting = document.getElementById('boxExistingPair');
    const boxNew = document.getElementById('boxNewVehicle');
    const boxNone = document.getElementById('boxNoVehicleNotice');

    document.querySelectorAll('.vehicle-choice-card').forEach(card => {
        card.classList.remove('border-blue-500', 'ring-2', 'ring-blue-500/20');
        const ind = card.querySelector('.mode-indicator');
        if (ind) {
            ind.className = 'mt-3 inline-block text-[11px] font-semibold text-slate-500 border border-slate-200 dark:border-slate-700 px-2.5 py-0.5 rounded-full mode-indicator';
            ind.innerHTML = 'Tanlash &rarr;';
        }
    });

    const activeRadio = document.querySelector(`input[name="vehicle_mode"][value="${mode}"]`);
    if (activeRadio) {
        const card = activeRadio.closest('.vehicle-choice-card');
        card.classList.add('border-blue-500', 'ring-2', 'ring-blue-500/20');
        const ind = card.querySelector('.mode-indicator');
        if (ind) {
            ind.className = 'mt-3 inline-block text-[11px] font-semibold text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-950/40 px-2.5 py-0.5 rounded-full mode-indicator';
            ind.innerHTML = 'Tanlangan &bull;';
        }
    }

    if (mode === 'none') {
        hasNoVehInput.value = '1';
        newVehInput.value = '0';
        boxExisting.classList.add('hidden');
        boxNew.classList.add('hidden');
        boxNone.classList.remove('hidden');
    } else if (mode === 'new') {
        hasNoVehInput.value = '0';
        newVehInput.value = '1';
        boxExisting.classList.add('hidden');
        boxNew.classList.remove('hidden');
        boxNone.classList.add('hidden');
    } else {
        hasNoVehInput.value = '0';
        newVehInput.value = '0';
        boxExisting.classList.remove('hidden');
        boxNew.classList.add('hidden');
        boxNone.classList.add('hidden');
    }
};

function validateCurrentStep() {
    let isValid = true;
    clearErrors();

    if (currentStepIndex === 1) {
        const fullName = document.getElementById('fullNameInput').value.trim();
        const shortName = document.getElementById('shortNameInput').value.trim();
        const passportSeries = document.getElementById('passportSeriesInput').value.trim();
        const passportDate = document.getElementById('passportDateInput').value.trim();
        const passportIssuer = document.getElementById('passportIssuerInput').value.trim();
        const region = document.getElementById('region_value').value.trim();
        const district = document.getElementById('districtInput').value.trim();
        const address = document.getElementById('addressInput').value.trim();

        if (!fullName || fullName.length < 3) { showError('err_full_name', 'Haydovchining to\'liq F.I.SH sini kiriting (kamida 3 harf)'); isValid = false; }
        if (!shortName) { showError('err_short_name', 'Qisqacha ism kiritilishi shart'); isValid = false; }
        if (!passportSeries) { showError('err_passport_series', 'Pasport seriya va raqamini kiriting'); isValid = false; }
        if (!passportDate) { showError('err_passport_date', 'Pasport berilgan sanasini kiriting'); isValid = false; }
        if (!passportIssuer) { showError('err_passport_issuer', 'Pasport bergan organni kiriting'); isValid = false; }
        if (!region) { showError('err_region', 'Viloyatni tanlang (so\'z yozib Enter bosing)'); isValid = false; }
        if (!district) { showError('err_district', 'Tuman yoki shaharni kiriting'); isValid = false; }
        if (!address) { showError('err_address', 'Mahalla va ko\'cha manzilini kiriting'); isValid = false; }
    } else if (currentStepIndex === 2) {
        if (currentVehicleMode === 'existing') {
            const pairId = document.getElementById('coupled_pair_value').value.trim();
            if (!pairId) {
                showError('err_pair', 'Iltimos, avtopoezdni tanlang yoki "Mashina yo\'q"ni belgilang');
                isValid = false;
            }
        }
    }

    return isValid;
}

function showError(id, msg) {
    const el = document.getElementById(id);
    if (el) {
        el.textContent = msg;
        el.classList.remove('hidden');
    }
}

function clearErrors() {
    document.querySelectorAll('[id^="err_"]').forEach(el => {
        el.classList.add('hidden');
        el.textContent = '';
    });
}

function buildSummary() {
    const container = document.getElementById('driverSummaryContainer');
    const form = document.getElementById('driverWizardForm');

    const fullName = window.esc(form.querySelector('[name="full_name"]').value);
    const shortName = window.esc(form.querySelector('[name="short_name"]').value);
    const passportSeries = window.esc(form.querySelector('[name="passport_series"]').value);
    const passportDate = window.esc(form.querySelector('[name="passport_date"]').value);
    const passportIssuer = window.esc(form.querySelector('[name="passport_issuer"]').value);
    const region = window.esc(document.getElementById('region_value').value);
    const district = window.esc(form.querySelector('[name="district"]').value);
    const address = window.esc(form.querySelector('[name="address"]').value);

    let vehSummary = '';
    if (currentVehicleMode === 'none') {
        vehSummary = `
            <div class="p-3 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-xl text-amber-800 dark:text-amber-200 text-xs">
                🚫 <strong>Mashina biriktirilmagan</strong> (Haydovchi mashinasiz saqlanadi).
            </div>
        `;
    } else if (currentVehicleMode === 'new') {
        const tPlate = window.esc(form.querySelector('[name="new_tractor_plate"]').value);
        const tModel = window.esc(form.querySelector('[name="new_tractor_model"]').value);
        const trPlate = window.esc(form.querySelector('[name="new_trailer_plate"]').value);
        const trModel = window.esc(form.querySelector('[name="new_trailer_model"]').value);
        vehSummary = `
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700">
                    <span class="text-[11px] font-bold text-sky-600 block mb-1">TORTUVCHI:</span>
                    <strong class="font-mono-plate">${tPlate || '—'}</strong> (${tModel || '—'})
                </div>
                <div class="p-3 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700">
                    <span class="text-[11px] font-bold text-indigo-600 block mb-1">TIRKAMA:</span>
                    <strong class="font-mono-plate">${trPlate || '—'}</strong> (${trModel || '—'})
                </div>
            </div>
        `;
    } else {
        const pairBadgeText = window.esc(document.querySelector('#pairCombobox .selected-text')?.textContent || 'Tanlangan');
        vehSummary = `
            <div class="p-3 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 rounded-xl text-blue-900 dark:text-blue-200 text-xs font-semibold">
                🔗 ${pairBadgeText}
            </div>
        `;
    }

    container.innerHTML = `
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Shaxsiy rekvizitlar -->
            <div class="p-4 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-2">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-2">
                    <span class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase">1. Shaxsiy ma'lumotlar</span>
                    <button type="button" onclick="showStep(1)" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">Tahrirlash</button>
                </div>
                <div class="text-xs space-y-1 text-slate-700 dark:text-slate-300">
                    <div><span class="text-slate-400">F.I.SH:</span> <strong>${fullName}</strong></div>
                    <div><span class="text-slate-400">Qisqacha:</span> <strong class="text-blue-600">${shortName}</strong></div>
                    <div><span class="text-slate-400">Pasport:</span> <strong class="font-mono">${passportSeries}</strong> (${passportDate})</div>
                    <div><span class="text-slate-400">Organ:</span> ${passportIssuer}</div>
                    <div><span class="text-slate-400">Manzil:</span> ${region}, ${district}, ${address}</div>
                </div>
            </div>

            <!-- Shartnoma va Mashina -->
            <div class="p-4 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-2">
                    <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase">2. Mashina</span>
                    <button type="button" onclick="showStep(2)" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">Tahrirlash</button>
                </div>
                <div class="pt-2 border-t border-slate-200 dark:border-slate-700">
                    <span class="text-[11px] text-slate-400 block mb-1 font-semibold">Biriktirilgan transport vositasi:</span>
                    ${vehSummary}
                </div>
            </div>
        </div>
    `;
}

window.submitDriverForm = function() {
    document.getElementById('driverWizardForm').submit();
};

// 1. F.I.SH yozilganda Qisqacha ism (P. Palonchi) ni avtomatik shakllantirish
const fullNameInput = document.getElementById('fullNameInput');
const shortNameInput = document.getElementById('shortNameInput');

fullNameInput.addEventListener('input', function() {
    const val = this.value.trim();
    if (!val) return;
    const parts = val.split(/\s+/);
    if (parts.length >= 2) {
        const w1 = parts[0];
        const w2 = parts[1];
        const lower1 = w1.toLowerCase();
        
        if (lower1.endsWith('ov') || lower1.endsWith('ova') || 
            lower1.endsWith('ev') || lower1.endsWith('eva') || 
            lower1.endsWith('iy') || lower1.endsWith('zoda')) {
            const initial = w2.charAt(0).toUpperCase();
            shortNameInput.value = initial + '. ' + w1;
        } else {
            const initial = w1.charAt(0).toUpperCase();
            shortNameInput.value = initial + '. ' + w2;
        }
    } else if (parts.length === 1) {
        shortNameInput.value = parts[0];
    }
});

// 2. Pasport seriyani avtomatik formatlash (AA 1234567)
const passportInput = document.getElementById('passportSeriesInput');
passportInput.addEventListener('input', function() {
    let raw = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    if (raw.length > 2) {
        this.value = raw.slice(0, 2) + ' ' + raw.slice(2, 9);
    } else {
        this.value = raw;
    }
});

// 3. Sana maydoni (Ctrl+V paste va date picker)
const dateInput = document.getElementById('passportDateInput');
const datePicker = document.getElementById('passportDatePicker');

if (dateInput && datePicker) {
    datePicker.addEventListener('change', function() {
        if (this.value) {
            const parts = this.value.split('-');
            if (parts.length === 3) {
                dateInput.value = parts[2] + '-' + parts[1] + '-' + parts[0];
            }
        }
    });

    dateInput.addEventListener('paste', function(e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text').trim();
        let formatted = text;
        const isoMatch = text.match(/^(\d{4})[-.\/](\d{1,2})[-.\/](\d{1,2})$/);
        if (isoMatch) {
            formatted = isoMatch[3].padStart(2, '0') + '-' + isoMatch[2].padStart(2, '0') + '-' + isoMatch[1];
        } else {
            const dmyMatch = text.match(/^(\d{1,2})[-.\/](\d{1,2})[-.\/](\d{4})$/);
            if (dmyMatch) {
                formatted = dmyMatch[1].padStart(2, '0') + '-' + dmyMatch[2].padStart(2, '0') + '-' + dmyMatch[3];
            }
        }
        dateInput.value = formatted;
    });
}

// 4. Enter navigatsiyasi
document.getElementById('driverWizardForm').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        const target = e.target;
        // Agar combobox ichidagi qidiruv inputida bo'lsa, comboboxning o'zi Enter bilan qidiradi
        if (target.classList.contains('combobox-search-input')) {
            return;
        }

        if (target.tagName === 'INPUT') {
            e.preventDefault();
            const currentStepEl = document.getElementById('step-' + currentStepIndex);
            const inputs = Array.from(currentStepEl.querySelectorAll('input:not([type="hidden"]):not([tabindex="-1"])'))
                .filter(el => !el.disabled && el.offsetParent !== null);
            
            const index = inputs.indexOf(target);
            if (index > -1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            } else if (index === inputs.length - 1) {
                window.driverWizardNext();
            }
        }
    }
});

// Comboboxlarni initsializatsiya qilish
document.addEventListener('DOMContentLoaded', function() {
    showStep(1);

    // Viloyat comboboxi (Enter bilan qidiruv)
    window.initSearchableCombobox({
        containerId: 'regionCombobox',
        items: <?= \App\Core\View::js($regionsJson) ?>,
        initialValue: <?= \App\Core\View::js($old['region'] ?? '') ?>
    });

    // Kompaniya comboboxi (Enter bilan qidiruv)
    window.initSearchableCombobox({
        containerId: 'companyCombobox',
        items: <?= \App\Core\View::js($companiesJson) ?>,
        initialValue: <?= \App\Core\View::js((string)($old['company_id'] ?? ($selectedCompany['id'] ?? ''))) ?>
    });

    // Avtopoezd comboboxi (Enter bilan qidiruv)
    window.initSearchableCombobox({
        containerId: 'pairCombobox',
        items: <?= \App\Core\View::js($pairsJson) ?>,
        initialValue: <?= \App\Core\View::js((string)($old['coupled_pair_id'] ?? '')) ?>
    });

    const oldInput = <?= \App\Core\View::js($old ?: null) ?>;
    if (oldInput) {
        window.restoreForm(document.getElementById('driverWizardForm'), oldInput);
    }
    window.switchVehicleMode(oldInput?.vehicle_mode || 'existing');
});
</script>
