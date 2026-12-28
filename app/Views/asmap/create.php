<?php
// Combobox uchun JSON ma'lumotlar
$driversJson = array_map(fn($d) => [
    'id' => $d['id'],
    'label' => "{$d['full_name']} ({$d['short_name']})",
    'sub' => "Pasport: {$d['passport_series']} • {$d['region']}"
], $drivers);

$vehiclesJson = array_map(fn($v) => [
    'id' => $v['id'],
    'label' => "[{$v['type']}] {$v['plate_number']} — {$v['model']}",
    'sub' => "Turi: {$v['type']}" . (!empty($v['paired_vehicle_id']) ? ' (Avtopoezd jufti mavjud)' : ''),
    'type' => $v['type'],
    'paired_id' => $v['paired_vehicle_id'] ?? null
], $vehicles);

$semiTrailersJson = array_map(fn($tr) => [
    'id' => $tr['id'],
    'label' => "[{$tr['type']}] {$tr['plate_number']} — {$tr['model']}",
    'sub' => "Turi: {$tr['type']}"
], $semiTrailers);
?>
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Sarlavha va Bekor qilish paneli -->
    <div class="flex items-center justify-between bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs transition-colors">
        <div>
            <div class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider mb-1">
                <?= htmlspecialchars($company['name']) ?>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Yangi ASMAP birligi qo'shish</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Haydovchi, tortuvchi va yarim tirkamani balans/arenda holati bilan yaxlit avtopoezdga biriktirish</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-500 dark:text-slate-400 hidden sm:inline">Guvohnoma №:</span>
            <span class="px-3 py-1.5 bg-indigo-50 dark:bg-indigo-950/80 text-indigo-700 dark:text-indigo-300 font-bold font-mono text-sm rounded-xl border border-indigo-200 dark:border-indigo-800">
                <?= htmlspecialchars($nextAsmapNumber) ?>
            </span>
            <a href="/asmap" class="px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl transition">
                Bekor qilish &times;
            </a>
        </div>
    </div>

    <!-- Progress Tracker (1, 2, 3 bosqichlar) -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs transition-colors">
        <div id="stepsProgressTrack" class="flex items-center justify-between relative">
            <!-- Dinamik chiziladi -->
        </div>
    </div>

    <!-- Wizard Form Card -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-6 sm:p-8 transition-colors">
        <form id="asmapWizardForm" action="/asmap" method="POST" novalidate>
            <input type="hidden" name="company_id" value="<?= $company['id'] ?>">
            <input type="hidden" name="asmap_number" value="<?= htmlspecialchars($nextAsmapNumber) ?>">

            <!-- 1-BOSQICH: Haydovchi tanlash -->
            <div id="step-1" class="wizard-step space-y-6">
                <div class="border-b border-slate-100 dark:border-slate-800 pb-3 flex items-center justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 text-xs font-semibold rounded-full mb-1">1-bosqich: Haydovchi</span>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Ekipaj haydovchisini tanlang</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Ushbu xalqaro reysga mas'ul bo'lgan rasmiy haydovchi</p>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-lg">👨‍✈️</span>
                </div>

                <!-- Haydovchi Searchable Combobox -->
                <div class="space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                        Haydovchini qidiring va tanlang <span class="text-rose-500">*</span>
                    </label>

                    <div class="searchable-combobox relative" id="driverCombobox">
                        <input type="hidden" name="driver_id" id="driver_id_input" value="">
                        
                        <!-- Tanlangan nishon -->
                        <div class="selected-badge hidden items-center justify-between p-3 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 rounded-xl">
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-full bg-blue-600"></span>
                                <div>
                                    <span class="selected-text font-bold text-sm text-blue-900 dark:text-blue-200 block"></span>
                                    <span class="selected-sub text-xs text-slate-500 dark:text-slate-400"></span>
                                </div>
                            </div>
                            <button type="button" class="clear-btn text-blue-400 hover:text-rose-500 p-1.5 rounded-lg hover:bg-white dark:hover:bg-slate-800">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <!-- Qidiruv inputi -->
                        <div class="search-input-box relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" 
                                   class="combobox-search-input w-full pl-10 pr-16 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="Haydovchi F.I.SH yoki pasportini yozing...">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[11px] font-semibold text-slate-400">
                                <kbd class="px-2 py-0.5 bg-slate-200 dark:bg-slate-700 rounded">Enter</kbd>
                            </div>
                        </div>

                        <!-- Dropdown -->
                        <div class="combobox-dropdown hidden absolute left-0 right-0 top-full mt-1.5 max-h-56 overflow-y-auto bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl z-40 divide-y divide-slate-100 dark:divide-slate-700/60"></div>
                    </div>
                    <p id="err_driver" class="text-xs text-rose-600 hidden"></p>
                </div>

                <!-- Haydovchi topilmasa tezkor ko'rsatma -->
                <div class="p-4 bg-slate-50 dark:bg-slate-800/40 rounded-xl border border-slate-200 dark:border-slate-700 text-xs text-slate-500 dark:text-slate-400 flex items-center justify-between">
                    <span>Kerakli haydovchi ro'yxatda yo'qmi?</span>
                    <a href="/drivers/create" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline font-semibold flex items-center gap-1">
                        <span>+ Yangi haydovchi qo'shish</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>

            <!-- 2-BOSQICH: Transport vositalari & Balansda / Arenda holati -->
            <div id="step-2" class="wizard-step hidden space-y-6">
                <div class="border-b border-slate-100 dark:border-slate-800 pb-3 flex items-center justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 text-xs font-semibold rounded-full mb-1">2-bosqich: Mashinalar & Arenda</span>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Transport vositasi va Balans / Arenda holati</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Tortuvchi yoki Tirkamani tanlang, Balansda bo'lmasa arenda shartnomasini kiriting</p>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-lg">🚛</span>
                </div>

                <!-- 1. ASOSIY MASHINA (Tortuvchi yoki Tirkama) -->
                <div class="p-5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-200 dark:border-slate-700 space-y-4">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                            Asosiy Mashinani tanlang (Tortuvchi yoki Tirkama) <span class="text-rose-500">*</span>
                        </label>

                        <!-- Balansda checkbox -->
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white dark:bg-slate-800 px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-600 shadow-2xs">
                            <input type="checkbox" name="vehicle_is_balance" value="1" id="vehicle_is_balance" checked onchange="window.toggleVehicleLease(this.checked)" class="w-4 h-4 text-blue-600 rounded">
                            <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Korxona balansida</span>
                        </label>
                    </div>

                    <!-- Mashina Combobox -->
                    <div class="searchable-combobox relative" id="vehicleCombobox">
                        <input type="hidden" name="vehicle_id" id="vehicle_id_input" value="">
                        
                        <div class="selected-badge hidden items-center justify-between p-3 bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-800 rounded-xl">
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-full bg-indigo-600"></span>
                                <div>
                                    <span class="selected-text font-bold text-sm text-indigo-900 dark:text-indigo-200 block"></span>
                                    <span class="selected-sub text-xs text-slate-500 dark:text-slate-400"></span>
                                </div>
                            </div>
                            <button type="button" class="clear-btn text-indigo-400 hover:text-rose-500 p-1.5 rounded-lg hover:bg-white dark:hover:bg-slate-800">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="search-input-box relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" 
                                   class="combobox-search-input w-full pl-10 pr-16 py-3 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                   placeholder="Mashina raqami yoki rusumini yozing...">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[11px] font-semibold text-slate-400">
                                <kbd class="px-2 py-0.5 bg-slate-200 dark:bg-slate-700 rounded">Enter</kbd>
                            </div>
                        </div>

                        <div class="combobox-dropdown hidden absolute left-0 right-0 top-full mt-1.5 max-h-56 overflow-y-auto bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl z-40 divide-y divide-slate-100 dark:divide-slate-700/60"></div>
                    </div>
                    <p id="err_vehicle" class="text-xs text-rose-600 hidden"></p>

                    <!-- Agar Balansda = FALSE bo'lsa ochiladigan Arenda bloki -->
                    <div id="boxVehicleLease" class="hidden p-4 bg-amber-50/70 dark:bg-amber-950/30 rounded-xl border border-amber-200 dark:border-amber-800/60 space-y-3">
                        <div class="flex items-center gap-2 text-xs font-bold text-amber-800 dark:text-amber-300 uppercase">
                            <span>📄</span>
                            <span>Mashina Ijara (Arenda) Shartnomasi Rekvizitlari</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Arenda raqami <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       name="vehicle_lease_number" 
                                       id="vehicle_lease_number"
                                       data-format="lease"
                                       placeholder="Masalan: Аsh 1321517" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-slate-900 dark:text-white">
                                <p class="text-[10px] text-slate-400 mt-1">Misol: <code>Аsh 1321517</code></p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Olingan sana <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       name="vehicle_lease_start_date" 
                                       id="vehicle_lease_start_date"
                                       data-format="date"
                                       placeholder="dd-mm-yyyy" 
                                       class="date-input w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-mono text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Tugash sanasi <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       name="vehicle_lease_end_date" 
                                       id="vehicle_lease_end_date"
                                       data-format="date"
                                       placeholder="dd-mm-yyyy" 
                                       class="date-input w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-mono text-slate-900 dark:text-white">
                            </div>
                        </div>
                        <p id="err_vehicle_lease" class="text-xs text-rose-600 hidden"></p>
                    </div>
                </div>

                <!-- 2. AGAR TANLANGANI TORTUVCHI BO'LSA: YARIM TIRKAMA TANLASH QISMI -->
                <div id="boxSemiTrailerSection" class="hidden p-5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-200 dark:border-slate-700 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-purple-100 dark:bg-purple-950/60 text-purple-800 dark:text-purple-300 mb-1">Avtopoezd qismi</span>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Biriktiriladigan Yarim Tirkama <span class="text-rose-500">*</span></h3>
                        </div>

                        <!-- Tirkama Balansda checkbox -->
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white dark:bg-slate-800 px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-600 shadow-2xs">
                            <input type="checkbox" name="trailer_is_balance" value="1" id="trailer_is_balance" checked onchange="window.toggleTrailerLease(this.checked)" class="w-4 h-4 text-purple-600 rounded">
                            <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Tirkama balansda</span>
                        </label>
                    </div>

                    <!-- Tirkama Combobox -->
                    <div class="searchable-combobox relative" id="trailerCombobox">
                        <input type="hidden" name="trailer_id" id="trailer_id_input" value="">
                        
                        <div class="selected-badge hidden items-center justify-between p-3 bg-purple-50 dark:bg-purple-950/60 border border-purple-200 dark:border-purple-800 rounded-xl">
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-full bg-purple-600"></span>
                                <div>
                                    <span class="selected-text font-bold text-sm text-purple-900 dark:text-purple-200 block"></span>
                                    <span class="selected-sub text-xs text-slate-500 dark:text-slate-400"></span>
                                </div>
                            </div>
                            <button type="button" class="clear-btn text-purple-400 hover:text-rose-500 p-1.5 rounded-lg hover:bg-white dark:hover:bg-slate-800">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="search-input-box relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" 
                                   class="combobox-search-input w-full pl-10 pr-16 py-3 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                   placeholder="Yarim tirkama raqami yoki rusumini yozing...">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[11px] font-semibold text-slate-400">
                                <kbd class="px-2 py-0.5 bg-slate-200 dark:bg-slate-700 rounded">Enter</kbd>
                            </div>
                        </div>

                        <div class="combobox-dropdown hidden absolute left-0 right-0 top-full mt-1.5 max-h-56 overflow-y-auto bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl z-40 divide-y divide-slate-100 dark:divide-slate-700/60"></div>
                    </div>
                    <p id="err_trailer" class="text-xs text-rose-600 hidden"></p>

                    <!-- Tirkama Arenda bloki -->
                    <div id="boxTrailerLease" class="hidden p-4 bg-amber-50/70 dark:bg-amber-950/30 rounded-xl border border-amber-200 dark:border-amber-800/60 space-y-3">
                        <div class="flex items-center gap-2 text-xs font-bold text-amber-800 dark:text-amber-300 uppercase">
                            <span>📄</span>
                            <span>Yarim Tirkama Ijara (Arenda) Rekvizitlari</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Arenda raqami <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       name="trailer_lease_number" 
                                       id="trailer_lease_number"
                                       data-format="lease"
                                       placeholder="Masalan: Аsh 9982314" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Olingan sana <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       name="trailer_lease_start_date" 
                                       id="trailer_lease_start_date"
                                       data-format="date"
                                       placeholder="dd-mm-yyyy" 
                                       class="date-input w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-mono text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Tugash sanasi <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       name="trailer_lease_end_date" 
                                       id="trailer_lease_end_date"
                                       data-format="date"
                                       placeholder="dd-mm-yyyy" 
                                       class="date-input w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-mono text-slate-900 dark:text-white">
                            </div>
                        </div>
                        <p id="err_trailer_lease" class="text-xs text-rose-600 hidden"></p>
                    </div>
                </div>

                <!-- Izohlar -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                        Qo'shimcha izoh yoki Xalqaro Reys yo'nalishi
                    </label>
                    <input type="text" 
                           name="notes" 
                           id="notes_input"
                           placeholder="Masalan: Toshkent-Almati yoki O'zbekiston-Turkiya yo'nalishida doimiy xizmatda" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- 3-BOSQICH: Yakuniy Tasdiqlash -->
            <div id="step-3" class="wizard-step hidden space-y-6">
                <div class="border-b border-slate-100 dark:border-slate-800 pb-3">
                    <span class="inline-block px-3 py-1 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-xs font-semibold rounded-full mb-1">Yakuniy bosqich</span>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">ASMAP avtopoezd ma'lumotlarini tasdiqlash</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Quyidagi haydovchi va transport vositalari yagona xalqaro ASMAP birligiga biriktiriladi</p>
                </div>

                <div id="asmapSummaryContainer" class="space-y-4">
                    <!-- Dinamik ravishda JS to'ldiradi -->
                </div>
            </div>

            <!-- Navigatsiya tugmalari (Pastki panel) -->
            <div class="mt-8 pt-5 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <button type="button" 
                            id="btnPrev" 
                            onclick="window.asmapWizardPrev()" 
                            class="hidden px-5 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl transition flex items-center gap-1.5">
                        &larr; <span>Orqaga</span>
                    </button>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" 
                            id="btnNext" 
                            onclick="window.asmapWizardNext()" 
                            class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-xs font-semibold rounded-xl shadow-sm transition flex items-center gap-1.5">
                        <span>Keyingi</span> &rarr;
                    </button>

                    <button type="button" 
                            id="btnSubmit" 
                            onclick="window.submitAsmapForm()" 
                            class="hidden px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow-sm transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Tasdiqlash va Saqlash</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Combobox modulini yuklash -->
<?php \App\Core\View::partial('combobox_script'); ?>

<script>
let currentStepIndex = 1;
const oldInput = <?= \App\Core\View::js($old ?? null) ?>;
const driversList = <?= \App\Core\View::js($driversJson) ?>;
const vehiclesList = <?= \App\Core\View::js($vehiclesJson) ?>;
const semiTrailersList = <?= \App\Core\View::js($semiTrailersJson) ?>;

let driverCombobox = null;
let vehicleCombobox = null;
let trailerCombobox = null;

const asmapSteps = [
    { id: 'step-1', num: 1, label: 'Haydovchi' },
    { id: 'step-2', num: 2, label: 'Mashinalar & Arenda' },
    { id: 'step-3', num: 3, label: 'Tasdiqlash' }
];

function renderProgressTracker() {
    const container = document.getElementById('stepsProgressTrack');
    container.innerHTML = '';

    const trackLine = document.createElement('div');
    trackLine.className = 'absolute top-1/2 left-0 right-0 -translate-y-1/2 h-1 bg-slate-200 dark:bg-slate-800 -z-0';
    container.appendChild(trackLine);

    asmapSteps.forEach((step, idx) => {
        const stepNum = idx + 1;
        const isCurrent = (currentStepIndex === stepNum);
        const isCompleted = (stepNum < currentStepIndex);

        const stepEl = document.createElement('div');
        stepEl.className = 'flex flex-col items-center relative z-10';

        let badgeBg = 'bg-slate-200 dark:bg-slate-800 text-slate-500 dark:text-slate-400';
        let textClass = 'text-slate-400 dark:text-slate-500';

        if (isCurrent) {
            badgeBg = 'bg-indigo-600 text-white ring-4 ring-indigo-500/20 shadow-md';
            textClass = 'text-indigo-600 dark:text-indigo-400 font-bold';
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
    asmapSteps.forEach((s, idx) => {
        const el = document.getElementById(s.id);
        if (idx + 1 === index) {
            el.classList.remove('hidden');
        } else {
            el.classList.add('hidden');
        }
    });

    renderProgressTracker();

    const btnPrev = document.getElementById('btnPrev');
    const btnNext = document.getElementById('btnNext');
    const btnSubmit = document.getElementById('btnSubmit');

    if (index === 1) {
        btnPrev.classList.add('hidden');
        btnNext.classList.remove('hidden');
        btnSubmit.classList.add('hidden');
    } else if (index === 2) {
        btnPrev.classList.remove('hidden');
        btnNext.classList.remove('hidden');
        btnSubmit.classList.add('hidden');
    } else if (index === 3) {
        btnPrev.classList.remove('hidden');
        btnNext.classList.add('hidden');
        btnSubmit.classList.remove('hidden');
        renderSummaryReview();
    }
}

window.asmapWizardNext = function() {
    if (currentStepIndex === 1) {
        const driverId = document.getElementById('driver_id_input').value;
        const errDriver = document.getElementById('err_driver');
        if (!driverId) {
            errDriver.textContent = 'Iltimos, haydovchini tanlang.';
            errDriver.classList.remove('hidden');
            return;
        }
        errDriver.classList.add('hidden');
        showStep(2);
    } else if (currentStepIndex === 2) {
        const vehicleId = document.getElementById('vehicle_id_input').value;
        const errVehicle = document.getElementById('err_vehicle');
        if (!vehicleId) {
            errVehicle.textContent = 'Iltimos, asosiy mashinani tanlang.';
            errVehicle.classList.remove('hidden');
            return;
        }
        errVehicle.classList.add('hidden');

        // Mashina arenda tekshiruvi
        const vIsBalance = document.getElementById('vehicle_is_balance').checked;
        const errVLease = document.getElementById('err_vehicle_lease');
        if (!vIsBalance) {
            const vLeaseNum = document.getElementById('vehicle_lease_number').value.trim();
            const vStart = document.getElementById('vehicle_lease_start_date').value.trim();
            const vEnd = document.getElementById('vehicle_lease_end_date').value.trim();

            if (!vLeaseNum || !vStart || !vEnd) {
                errVLease.textContent = 'Mashina arenda raqami va sanalarini to\'liq kiriting.';
                errVLease.classList.remove('hidden');
                return;
            }
        }
        errVLease.classList.add('hidden');

        // Agar Tortuvchi bo'lsa -> Yarim tirkama majburiy
        const selectedVehicle = vehiclesList.find(v => String(v.id) === String(vehicleId));
        if (selectedVehicle && selectedVehicle.type === 'Tortuvchi') {
            const trailerId = document.getElementById('trailer_id_input').value;
            const errTrailer = document.getElementById('err_trailer');
            if (!trailerId) {
                errTrailer.textContent = 'Tortuvchi mashina uchun biriktiriladigan Yarim tirkamani tanlang.';
                errTrailer.classList.remove('hidden');
                return;
            }
            errTrailer.classList.add('hidden');

            // Tirkama arenda tekshiruvi
            const trIsBalance = document.getElementById('trailer_is_balance').checked;
            const errTrLease = document.getElementById('err_trailer_lease');
            if (!trIsBalance) {
                const trLeaseNum = document.getElementById('trailer_lease_number').value.trim();
                const trStart = document.getElementById('trailer_lease_start_date').value.trim();
                const trEnd = document.getElementById('trailer_lease_end_date').value.trim();

                if (!trLeaseNum || !trStart || !trEnd) {
                    errTrLease.textContent = 'Tirkama arenda raqami va sanalarini to\'liq kiriting.';
                    errTrLease.classList.remove('hidden');
                    return;
                }
            }
            errTrLease.classList.add('hidden');
        }

        showStep(3);
    }
};

window.asmapWizardPrev = function() {
    if (currentStepIndex > 1) {
        showStep(currentStepIndex - 1);
    }
};

window.toggleVehicleLease = function(isBalance) {
    const box = document.getElementById('boxVehicleLease');
    if (isBalance) {
        box.classList.add('hidden');
    } else {
        box.classList.remove('hidden');
        document.getElementById('vehicle_lease_number').focus();
    }
};

window.toggleTrailerLease = function(isBalance) {
    const box = document.getElementById('boxTrailerLease');
    if (isBalance) {
        box.classList.add('hidden');
    } else {
        box.classList.remove('hidden');
        document.getElementById('trailer_lease_number').focus();
    }
};

function renderSummaryReview() {
    const container = document.getElementById('asmapSummaryContainer');
    const driverId = document.getElementById('driver_id_input').value;
    const vehicleId = document.getElementById('vehicle_id_input').value;
    const trailerId = document.getElementById('trailer_id_input').value;

    const d = window.escDeep(driversList.find(x => String(x.id) === String(driverId)));
    const v = window.escDeep(vehiclesList.find(x => String(x.id) === String(vehicleId)));
    const tr = window.escDeep(semiTrailersList.find(x => String(x.id) === String(trailerId)));

    const vIsBalance = document.getElementById('vehicle_is_balance').checked;
    const vLeaseNum = window.esc(document.getElementById('vehicle_lease_number').value.trim());
    const vStart = window.esc(document.getElementById('vehicle_lease_start_date').value.trim());
    const vEnd = window.esc(document.getElementById('vehicle_lease_end_date').value.trim());

    const trIsBalance = document.getElementById('trailer_is_balance').checked;
    const trLeaseNum = window.esc(document.getElementById('trailer_lease_number').value.trim());
    const trStart = window.esc(document.getElementById('trailer_lease_start_date').value.trim());
    const trEnd = window.esc(document.getElementById('trailer_lease_end_date').value.trim());

    const notes = window.esc(document.getElementById('notes_input').value.trim());

    container.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Haydovchi kartasi -->
            <div class="bg-slate-50 dark:bg-slate-800/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-700">
                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 block mb-2">1. Ekipaj Haydovchisi</span>
                <h4 class="font-bold text-base text-slate-900 dark:text-white">${d ? d.label : 'Tanlanmagan'}</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">${d ? d.sub : ''}</p>
            </div>

            <!-- Asosiy mashina kartasi -->
            <div class="bg-slate-50 dark:bg-slate-800/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-700">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">2. Asosiy Transport</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold ${vIsBalance ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300'}">
                        ${vIsBalance ? '✅ Korxona balansida' : '📄 Ijarada'}
                    </span>
                </div>
                <h4 class="font-bold text-base text-slate-900 dark:text-white font-mono-plate">${v ? v.label : 'Tanlanmagan'}</h4>
                ${!vIsBalance ? `
                    <div class="mt-2 text-xs text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 p-2.5 rounded-lg border border-amber-200 dark:border-amber-800">
                        <div>Arenda №: <strong>${vLeaseNum || '—'}</strong></div>
                        <div class="text-[11px] mt-0.5">${vStart || '—'} dan ${vEnd || '—'} gacha</div>
                    </div>
                ` : ''}
            </div>

            <!-- Yarim tirkama kartasi (agar bor bo'lsa) -->
            ${tr ? `
                <div class="bg-slate-50 dark:bg-slate-800/60 p-5 rounded-2xl border border-slate-200 dark:border-slate-700 md:col-span-2">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-purple-600 dark:text-purple-400">3. Biriktirilgan Yarim Tirkama</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold ${trIsBalance ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300'}">
                            ${trIsBalance ? '✅ Korxona balansida' : '📄 Ijarada'}
                        </span>
                    </div>
                    <h4 class="font-bold text-base text-slate-900 dark:text-white font-mono-plate">${tr.label}</h4>
                    ${!trIsBalance ? `
                        <div class="mt-2 text-xs text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 p-2.5 rounded-lg border border-amber-200 dark:border-amber-800">
                            <div>Tirkama arenda №: <strong>${trLeaseNum || '—'}</strong></div>
                            <div class="text-[11px] mt-0.5">${trStart || '—'} dan ${trEnd || '—'} gacha</div>
                        </div>
                    ` : ''}
                </div>
            ` : ''}
        </div>

        ${notes ? `
            <div class="p-3 bg-blue-50 dark:bg-blue-950/40 rounded-xl border border-blue-200 dark:border-blue-800 text-xs text-blue-900 dark:text-blue-200">
                <strong>Izoh / Reys yo'nalishi:</strong> ${notes}
            </div>
        ` : ''}
    `;
}

window.submitAsmapForm = function() {
    const form = document.getElementById('asmapWizardForm');
    form.submit();
};

document.addEventListener('DOMContentLoaded', function() {
    renderProgressTracker();
    showStep(1);

    // Comboboxlarni initsializatsiya qilish
    driverCombobox = window.initSearchableCombobox({
        containerId: 'driverCombobox',
        items: driversList
    });

    vehicleCombobox = window.initSearchableCombobox({
        containerId: 'vehicleCombobox',
        items: vehiclesList,
        onSelect: function(item) {
            const semiBox = document.getElementById('boxSemiTrailerSection');
            if (item.type === 'Tortuvchi') {
                semiBox.classList.remove('hidden');
                // Agar avvaldan biriktirilgan jufti bo'lsa, avtomatik tanlab beramiz
                if (item.paired_id && trailerCombobox) {
                    trailerCombobox.setValue(item.paired_id);
                }
            } else {
                semiBox.classList.add('hidden');
                if (trailerCombobox) trailerCombobox.setValue('');
            }
        },
        onClear: function() {
            document.getElementById('boxSemiTrailerSection').classList.add('hidden');
            if (trailerCombobox) trailerCombobox.setValue('');
        }
    });

    trailerCombobox = window.initSearchableCombobox({
        containerId: 'trailerCombobox',
        items: semiTrailersList
    });

    if (oldInput) {
        window.restoreForm(document.getElementById('asmapWizardForm'), oldInput);
        driverCombobox.setValue(oldInput.driver_id || '');
        vehicleCombobox.setValue(oldInput.vehicle_id || '');
        if (oldInput.trailer_id) trailerCombobox.setValue(oldInput.trailer_id);
        window.toggleVehicleLease(document.getElementById('vehicle_is_balance').checked);
        window.toggleTrailerLease(document.getElementById('trailer_is_balance').checked);
        // Tanlovlar tiklangach xatolar odatda arenda qismida bo'ladi
        showStep(oldInput.driver_id ? 2 : 1);
    }
});
</script>
