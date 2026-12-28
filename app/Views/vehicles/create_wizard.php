<div class="max-w-4xl mx-auto space-y-6">

    <!-- Sarlavha va Bekor qilish -->
    <div class="flex items-center justify-between bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs transition-colors">
        <div>
            <div class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider mb-1">
                <?= htmlspecialchars($company['name']) ?>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Yangi avtopoezd qo'shish</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tortuvchi va unga biriktirilgan yarim tirkamani birgalikda ro'yxatga olish</p>
        </div>
        <a href="/vehicles" onclick="sessionStorage.removeItem('waybill_paired_draft_v2')" class="px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl transition">
            Bekor qilish &times;
        </a>
    </div>

    <!-- Progress Tracker (Qadamlar ko'rsatkichi) -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs transition-colors">
        <div id="stepsProgressTrack" class="flex items-center justify-between relative">
            <!-- Dinamik chiziladigan qadamlar JS tomonidan yangilanadi -->
        </div>
    </div>

    <!-- Wizard Form Card -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-6 sm:p-8 transition-colors">
        <form id="vehicleWizardForm" action="/vehicles" method="POST" novalidate>
            <input type="hidden" name="company_id" value="<?= $company['id'] ?>">

            <!-- 1-BOSQICH: Tortuvchi ma'lumotlari -->
            <div id="step-1" class="wizard-step space-y-6">
                <div class="border-b border-slate-100 dark:border-slate-800 pb-3 flex items-center justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 text-xs font-semibold rounded-full mb-1">1-bosqich: Tortuvchi</span>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Tortuvchi mashina ma'lumotlari</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Asosiy yuk tortuvchi avtomashina (Tyagach) rekvizitlari</p>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-sky-100 dark:bg-sky-900/40 text-sky-600 dark:text-sky-400 flex items-center justify-center font-bold text-lg">🚛</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Mashina raqami -->
                    <div>
                        <label for="tractor_plate_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Mashina raqami <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="tractor_plate_number" 
                               name="tractor_plate_number" 
                               data-format="plate-tractor"
                               placeholder="40 444 JBA yoki 40 L 957 OB" 
                               maxlength="14"
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono-plate font-bold uppercase text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Format: <code>40 444 JBA</code> yoki <code>40 L 957 OB</code></p>
                        <p id="err_tractor_plate" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Rusumi -->
                    <div>
                        <label for="tractor_model" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Mashina rusumi (Model) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="tractor_model" 
                               name="tractor_model" 
                               placeholder="Masalan: MAN TGX 18.440" 
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Model va modifikatsiyasi</p>
                        <p id="err_tractor_model" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Transport seriya raqami (VIN) -->
                    <div>
                        <label for="tractor_serial_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Transport seriya raqami (VIN) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="tractor_serial_number" 
                               name="tractor_serial_number" 
                               data-format="vin"
                               placeholder="WMA06XZZ7DM606292" 
                               maxlength="25"
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono uppercase text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_tractor_serial" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Texpasport bergan organ -->
                    <div>
                        <label for="tractor_passport_issuer" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Texpasport bergan organ <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="tractor_passport_issuer" 
                               name="tractor_passport_issuer" 
                               placeholder="Masalan: Toshkent sh. IIBB YHXB" 
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_tractor_issuer" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Texpasport sanasi -->
                    <div>
                        <label for="tractor_passport_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Texpasport berilgan sana <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="tractor_passport_date" 
                                   name="tractor_passport_date" 
                                   data-format="date"
                                   placeholder="dd-mm-yyyy" 
                                   maxlength="10"
                                   required
                                   class="date-input w-full pl-3.5 pr-10 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">

                            <input type="date" id="tractor_passport_picker" tabindex="-1" class="absolute right-2 top-2.5 w-6 h-6 opacity-0 cursor-pointer">
                            <div class="absolute right-3 top-2.5 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <p id="err_tractor_pdate" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Litsenziya raqami -->
                    <div>
                        <label for="tractor_license_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Litsenziya raqami <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="tractor_license_number" 
                               name="tractor_license_number" 
                               placeholder="АТ № 9400102" 
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-semibold uppercase text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_tractor_licnum" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Litsenziya olingan sana -->
                    <div>
                        <label for="tractor_license_start_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Litsenziya olingan sana <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="tractor_license_start_date" 
                                   name="tractor_license_start_date" 
                                   placeholder="dd-mm-yyyy" 
                                   maxlength="10"
                                   required
                                   class="date-input w-full pl-3.5 pr-10 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <input type="date" id="tractor_lic_start_picker" tabindex="-1" class="absolute right-2 top-2.5 w-6 h-6 opacity-0 cursor-pointer">
                            <div class="absolute right-3 top-2.5 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <p id="err_tractor_licstart" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Litsenziya tugash sanasi -->
                    <div>
                        <label for="tractor_license_end_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Litsenziya tugash sanasi <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="tractor_license_end_date" 
                                   name="tractor_license_end_date" 
                                   placeholder="dd-mm-yyyy" 
                                   maxlength="10"
                                   required
                                   class="date-input w-full pl-3.5 pr-10 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <input type="date" id="tractor_lic_end_picker" tabindex="-1" class="absolute right-2 top-2.5 w-6 h-6 opacity-0 cursor-pointer">
                            <div class="absolute right-3 top-2.5 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <p id="err_tractor_licend" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>
                </div>
            </div>

            <!-- 2-BOSQICH: Yarim tirkama / Tirkama ma'lumotlari -->
            <div id="step-2" class="wizard-step hidden space-y-6">
                <div class="border-b border-slate-100 dark:border-slate-800 pb-3 flex items-center justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 text-xs font-semibold rounded-full mb-1">2-bosqich: Yarim tirkama</span>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Biriktiriladigan Yarim tirkama / Tirkama</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Tortuvchiga o'zaro bog'lanadigan tirkama va uning bojxona ma'lumotlari</p>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-lg">📦</span>
                </div>

                <!-- Turi tanlash -->
                <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-6">
                        <span class="text-xs font-bold uppercase text-slate-700 dark:text-slate-300">Turi:</span>
                        <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-800 dark:text-slate-200">
                            <input type="radio" name="trailer_type" value="Yarim tirkama" checked onchange="window.handleTrailerTypeChange(this.value)" class="w-4 h-4 text-blue-600 focus:ring-blue-500">
                            <span>Yarim tirkama</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-800 dark:text-slate-200">
                            <input type="radio" name="trailer_type" value="Tirkama" onchange="window.handleTrailerTypeChange(this.value)" class="w-4 h-4 text-blue-600 focus:ring-blue-500">
                            <span>Tirkama (Isuzu, Ford va hk)</span>
                        </label>
                    </div>
                    <span id="trailerTypeNote" class="text-[11px] text-slate-500 dark:text-slate-400">Mustaqil yarim tirkama parametrlari</span>
                </div>

                <!-- Tirkama (yuk qismi o'zida) tanlanganda ko'rinadigan tushuntirish paneli -->
                <div id="noticeTrailerBuiltIn" class="hidden p-4 rounded-xl bg-blue-50/80 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 text-blue-900 dark:text-blue-200 text-xs flex items-start gap-3">
                    <span class="text-2xl leading-none">🚚</span>
                    <div>
                        <p class="font-bold text-sm">Tirkama tanlandi (yuk qismi o'zida bo'lgan transport — Isuzu, Ford va h.k.)</p>
                        <p class="mt-0.5 text-blue-700 dark:text-blue-300 text-xs leading-relaxed">
                            Asosiy ma'lumotlar (mashina raqami, rusumi, VIN-kodi, texpasport va litsenziya) 1-bosqichdagi <strong>Tortuvchidan avtomatik olindi</strong>.
                            Siz faqat bojxona tasdig'i va yuk parametrlarini (og'irlik, hajm) to'ldirishingiz kifoya.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Tirkama raqami -->
                    <div>
                        <label for="trailer_plate_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5 flex items-center justify-between">
                            <span>Tirkama raqami <span class="text-rose-500">*</span></span>
                            <span id="badge_copied_plate" class="hidden text-[10px] font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950 px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">🔒 Tortuvchidan olindi</span>
                        </label>
                        <input type="text" 
                               id="trailer_plate_number" 
                               name="trailer_plate_number" 
                               data-format="plate-trailer"
                               placeholder="40 5530 BA" 
                               maxlength="14"
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono-plate font-bold uppercase text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="trailer_plate_help" class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Format: <code>40 5530 BA</code></p>
                        <p id="err_trailer_plate" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Rusumi -->
                    <div>
                        <label for="trailer_model" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5 flex items-center justify-between">
                            <span>Tirkama rusumi (Model) <span class="text-rose-500">*</span></span>
                            <span id="badge_copied_model" class="hidden text-[10px] font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950 px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">🔒 Tortuvchidan olindi</span>
                        </label>
                        <input type="text" 
                               id="trailer_model" 
                               name="trailer_model" 
                               placeholder="Masalan: Krone Cool Liner yoki Schmitz S.CS" 
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_trailer_model" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Transport seriya raqami (VIN) -->
                    <div>
                        <label for="trailer_serial_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5 flex items-center justify-between">
                            <span>Tirkama seriya raqami (VIN) <span class="text-rose-500">*</span></span>
                            <span id="badge_copied_serial" class="hidden text-[10px] font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950 px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">🔒 Tortuvchidan olindi</span>
                        </label>
                        <input type="text" 
                               id="trailer_serial_number" 
                               name="trailer_serial_number" 
                               data-format="vin"
                               placeholder="NS272WZZ5DJ001138" 
                               maxlength="25"
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono uppercase text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_trailer_serial" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Texpasport bergan organ -->
                    <div>
                        <label for="trailer_passport_issuer" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5 flex items-center justify-between">
                            <span>Texpasport bergan organ <span class="text-rose-500">*</span></span>
                            <span id="badge_copied_issuer" class="hidden text-[10px] font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950 px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">🔒 Tortuvchidan olindi</span>
                        </label>
                        <input type="text" 
                               id="trailer_passport_issuer" 
                               name="trailer_passport_issuer" 
                               placeholder="Masalan: Toshkent sh. IIBB YHXB" 
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_trailer_issuer" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Texpasport sanasi -->
                    <div>
                        <label for="trailer_passport_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5 flex items-center justify-between">
                            <span>Texpasport berilgan sana <span class="text-rose-500">*</span></span>
                            <span id="badge_copied_pdate" class="hidden text-[10px] font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950 px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">🔒 Tortuvchidan olindi</span>
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="trailer_passport_date" 
                                   name="trailer_passport_date" 
                                   data-format="date"
                                   placeholder="dd-mm-yyyy" 
                                   maxlength="10"
                                   required
                                   class="date-input w-full pl-3.5 pr-10 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">

                            <input type="date" id="trailer_passport_picker" tabindex="-1" class="absolute right-2 top-2.5 w-6 h-6 opacity-0 cursor-pointer">
                            <div class="absolute right-3 top-2.5 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <p id="err_trailer_pdate" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Litsenziya raqami -->
                    <div>
                        <label for="trailer_license_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5 flex items-center justify-between">
                            <span>Litsenziya raqami <span class="text-rose-500">*</span></span>
                            <span id="badge_copied_licnum" class="hidden text-[10px] font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950 px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">🔒 Tortuvchidan olindi</span>
                        </label>
                        <input type="text" 
                               id="trailer_license_number" 
                               name="trailer_license_number" 
                               placeholder="АТ № 9400103" 
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-semibold uppercase text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_trailer_licnum" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Litsenziya olingan sana -->
                    <div>
                        <label for="trailer_license_start_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5 flex items-center justify-between">
                            <span>Litsenziya olingan sana <span class="text-rose-500">*</span></span>
                            <span id="badge_copied_licstart" class="hidden text-[10px] font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950 px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">🔒 Tortuvchidan olindi</span>
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="trailer_license_start_date" 
                                   name="trailer_license_start_date" 
                                   placeholder="dd-mm-yyyy" 
                                   maxlength="10"
                                   required
                                   class="date-input w-full pl-3.5 pr-10 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <input type="date" id="trailer_lic_start_picker" tabindex="-1" class="absolute right-2 top-2.5 w-6 h-6 opacity-0 cursor-pointer">
                            <div class="absolute right-3 top-2.5 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <p id="err_trailer_licstart" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Litsenziya tugash sanasi -->
                    <div>
                        <label for="trailer_license_end_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5 flex items-center justify-between">
                            <span>Litsenziya tugash sanasi <span class="text-rose-500">*</span></span>
                            <span id="badge_copied_licend" class="hidden text-[10px] font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950 px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-800">🔒 Tortuvchidan olindi</span>
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="trailer_license_end_date" 
                                   name="trailer_license_end_date" 
                                   placeholder="dd-mm-yyyy" 
                                   maxlength="10"
                                   required
                                   class="date-input w-full pl-3.5 pr-10 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <input type="date" id="trailer_lic_end_picker" tabindex="-1" class="absolute right-2 top-2.5 w-6 h-6 opacity-0 cursor-pointer">
                            <div class="absolute right-3 top-2.5 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <p id="err_trailer_licend" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Bojxona tasdiq raqami -->
                    <div>
                        <label for="trailer_customs_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Bojxona tasdiq raqami <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               id="trailer_customs_number" 
                               name="trailer_customs_number" 
                               placeholder="Masalan: BOJX-UZ-9981" 
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-semibold uppercase text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_trailer_custnum" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Bojxona tugash sanasi -->
                    <div>
                        <label for="trailer_customs_end_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Bojxona tugash sanasi <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="trailer_customs_end_date" 
                                   name="trailer_customs_end_date" 
                                   placeholder="dd-mm-yyyy" 
                                   maxlength="10"
                                   required
                                   class="date-input w-full pl-3.5 pr-10 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-mono text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <input type="date" id="trailer_cust_end_picker" tabindex="-1" class="absolute right-2 top-2.5 w-6 h-6 opacity-0 cursor-pointer">
                            <div class="absolute right-3 top-2.5 pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <input type="hidden" id="trailer_customs_start_date" name="trailer_customs_start_date" value="">
                        <p id="err_trailer_custend" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Maksimal og'irlik -->
                    <div>
                        <label for="trailer_max_weight" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Maksimal yuk og'irligi (tonna) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               data-format="decimal"
                               id="trailer_max_weight" 
                               name="trailer_max_weight" 
                               placeholder="Masalan: 28.5" 
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <p id="err_trailer_weight" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>

                    <!-- Maksimal sig'im -->
                    <div>
                        <label for="trailer_max_volume" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Maksimal yuk sig'imi (m³) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               data-format="decimal"
                               id="trailer_max_volume" 
                               name="trailer_max_volume" 
                               placeholder="Masalan: 88.0" 
                               required
                               class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">

                        <p id="err_trailer_volume" class="text-[11px] text-rose-600 mt-1 hidden"></p>
                    </div>
                </div>
            </div>

            <!-- 3-BOSQICH: Tasdiqlash (Review) -->
            <div id="step-3" class="wizard-step hidden space-y-6">
                <div class="border-b border-slate-100 dark:border-slate-800 pb-3">
                    <span class="inline-block px-3 py-1 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 text-xs font-semibold rounded-full mb-1">Yakuniy bosqich</span>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Avtopoezd ma'lumotlarini tasdiqlash</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Tortuvchi va yarim tirkama quyidagi parametrlar bilan saqlanadi va o'zaro bog'lanadi</p>
                </div>

                <div id="summaryCardsContainer" class="space-y-4">
                    <!-- Dinamik ravishda JS to'ldiradi -->
                </div>
            </div>

            <!-- Navigatsiya tugmalari (Pastki panel) -->
            <div class="mt-8 pt-5 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <button type="button" 
                            id="btnPrev" 
                            onclick="window.wizardPrev()" 
                            class="hidden px-5 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl transition flex items-center gap-1.5">
                        &larr; <span>Orqaga</span>
                    </button>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" 
                            id="btnNext" 
                            onclick="window.wizardNext()" 
                            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-semibold rounded-xl shadow-sm transition flex items-center gap-1.5">
                        <span>Keyingi</span> &rarr;
                    </button>

                    <button type="button" 
                            id="btnSubmit" 
                            onclick="window.submitVehicleForm()" 
                            class="hidden px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow-sm transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Tasdiqlash va Saqlash</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Wizard holati
let currentStepIndex = 1;
const STORAGE_KEY = 'waybill_paired_draft_v2';

const steps = [
    { id: 'step-1', num: 1, label: 'Tortuvchi' },
    { id: 'step-2', num: 2, label: 'Tirkama / Yarim tirkama' },
    { id: 'step-3', num: 3, label: 'Tasdiqlash' }
];

function renderProgressTracker() {
    const container = document.getElementById('stepsProgressTrack');
    container.innerHTML = '';

    const trackLine = document.createElement('div');
    trackLine.className = 'absolute top-1/2 left-0 right-0 -translate-y-1/2 h-1 bg-slate-200 dark:bg-slate-800 -z-0';
    container.appendChild(trackLine);

    steps.forEach((step, idx) => {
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
    } else if (index === 2) {
        btnPrev.classList.remove('hidden');
        btnNext.classList.remove('hidden');
        btnSubmit.classList.add('hidden');
        // 2-bosqichga o'tganda agar Tirkama tanlangan bo'lsa, tortuvchi ma'lumotlarini sinxronlashtiramiz
        const curType = document.querySelector('input[name="trailer_type"]:checked')?.value || 'Yarim tirkama';
        if (curType === 'Tirkama') {
            window.handleTrailerTypeChange('Tirkama');
        }
    } else if (index === 3) {
        btnPrev.classList.remove('hidden');
        btnNext.classList.add('hidden');
        btnSubmit.classList.remove('hidden');
        buildSummary();
    }

    renderProgressTracker();
}

window.syncTractorDataToTrailer = function() {
    const syncFields = [
        { tr: 'trailer_plate_number', tc: 'tractor_plate_number' },
        { tr: 'trailer_model', tc: 'tractor_model' },
        { tr: 'trailer_serial_number', tc: 'tractor_serial_number' },
        { tr: 'trailer_passport_issuer', tc: 'tractor_passport_issuer' },
        { tr: 'trailer_passport_date', tc: 'tractor_passport_date' },
        { tr: 'trailer_license_number', tc: 'tractor_license_number' },
        { tr: 'trailer_license_start_date', tc: 'tractor_license_start_date' },
        { tr: 'trailer_license_end_date', tc: 'tractor_license_end_date' }
    ];

    syncFields.forEach(f => {
        const trInput = document.getElementById(f.tr);
        const tcInput = document.getElementById(f.tc);
        if (trInput && tcInput) {
            trInput.value = tcInput.value;
        }
    });
};

window.handleTrailerTypeChange = function(type) {
    const isBuiltIn = (type === 'Tirkama');
    const notice = document.getElementById('noticeTrailerBuiltIn');
    const note = document.getElementById('trailerTypeNote');
    const plateHelp = document.getElementById('trailer_plate_help');

    if (notice) notice.classList.toggle('hidden', !isBuiltIn);
    if (note) note.textContent = isBuiltIn ? "Yuk qismi o'zida bo'lgan avtotransport (Isuzu, Ford va hk)" : "Mustaqil yarim tirkama parametrlari";
    if (plateHelp) plateHelp.innerHTML = isBuiltIn ? "Tortuvchi mashina raqami bilan bir xil" : "Format: <code>40 5530 BA</code>";

    const syncFields = [
        { tr: 'trailer_plate_number', tc: 'tractor_plate_number', badge: 'badge_copied_plate' },
        { tr: 'trailer_model', tc: 'tractor_model', badge: 'badge_copied_model' },
        { tr: 'trailer_serial_number', tc: 'tractor_serial_number', badge: 'badge_copied_serial' },
        { tr: 'trailer_passport_issuer', tc: 'tractor_passport_issuer', badge: 'badge_copied_issuer' },
        { tr: 'trailer_passport_date', tc: 'tractor_passport_date', badge: 'badge_copied_pdate' },
        { tr: 'trailer_license_number', tc: 'tractor_license_number', badge: 'badge_copied_licnum' },
        { tr: 'trailer_license_start_date', tc: 'tractor_license_start_date', badge: 'badge_copied_licstart' },
        { tr: 'trailer_license_end_date', tc: 'tractor_license_end_date', badge: 'badge_copied_licend' }
    ];

    syncFields.forEach(f => {
        const trInput = document.getElementById(f.tr);
        const tcInput = document.getElementById(f.tc);
        const badge = document.getElementById(f.badge);

        if (trInput && tcInput) {
            if (isBuiltIn) {
                trInput.value = tcInput.value;
                trInput.readOnly = true;
                trInput.classList.add('bg-slate-100', 'dark:bg-slate-800/60', 'text-slate-500', 'dark:text-slate-400', 'cursor-not-allowed');
                trInput.classList.remove('bg-slate-50', 'dark:bg-slate-800', 'text-slate-900', 'dark:text-white');
                if (badge) badge.classList.remove('hidden');
                if (f.tr === 'trailer_plate_number') {
                    trInput.dataset.format = 'plate-tractor';
                }
            } else {
                trInput.readOnly = false;
                trInput.classList.remove('bg-slate-100', 'dark:bg-slate-800/60', 'text-slate-500', 'dark:text-slate-400', 'cursor-not-allowed');
                trInput.classList.add('bg-slate-50', 'dark:bg-slate-800', 'text-slate-900', 'dark:text-white');
                if (badge) badge.classList.add('hidden');
                if (f.tr === 'trailer_plate_number') {
                    trInput.dataset.format = 'plate-trailer';
                }
                // Agar qiymat tortuvchi bilan aynan bir xil bo'lsa, tozalab beramiz
                if (trInput.value === tcInput.value) {
                    trInput.value = '';
                }
            }
        }
    });

    // Date picker tugmalarini o'chirish / yoqish
    ['trailer_passport_picker', 'trailer_lic_start_picker', 'trailer_lic_end_picker'].forEach(id => {
        const picker = document.getElementById(id);
        if (picker && picker.parentElement) {
            picker.parentElement.classList.toggle('pointer-events-none', isBuiltIn);
            picker.parentElement.classList.toggle('opacity-40', isBuiltIn);
        }
    });
};

window.wizardNext = function() {
    if (!validateCurrentStep()) return;
    if (currentStepIndex < 3) {
        showStep(currentStepIndex + 1);
    }
};

window.wizardPrev = function() {
    if (currentStepIndex > 1) {
        showStep(currentStepIndex - 1);
    }
};

function validateCurrentStep() {
    let isValid = true;
    clearErrors();

    if (currentStepIndex === 1) {
        const plate = document.getElementById('tractor_plate_number').value.trim();
        const model = document.getElementById('tractor_model').value.trim();
        const serial = document.getElementById('tractor_serial_number').value.trim();
        const issuer = document.getElementById('tractor_passport_issuer').value.trim();
        const pdate = document.getElementById('tractor_passport_date').value.trim();
        const licnum = document.getElementById('tractor_license_number').value.trim();
        const licstart = document.getElementById('tractor_license_start_date').value.trim();
        const licend = document.getElementById('tractor_license_end_date').value.trim();

        if (!plate) { showError('err_tractor_plate', 'Tortuvchi mashina raqamini kiriting'); isValid = false; }
        if (!model) { showError('err_tractor_model', 'Tortuvchi rusumini kiriting'); isValid = false; }
        if (!serial || serial.length < 8) { showError('err_tractor_serial', 'Seriya raqami kamida 8 ta belgidan iborat bo\'lsin'); isValid = false; }
        if (!issuer) { showError('err_tractor_issuer', 'Texpasport bergan organni kiriting'); isValid = false; }
        if (!pdate) { showError('err_tractor_pdate', 'Texpasport berilgan sanani kiriting'); isValid = false; }
        if (!licnum) { showError('err_tractor_licnum', 'Litsenziya raqamini kiriting'); isValid = false; }
        if (!licstart) { showError('err_tractor_licstart', 'Litsenziya olingan sanani kiriting'); isValid = false; }
        if (!licend) { showError('err_tractor_licend', 'Litsenziya tugash sanasini kiriting'); isValid = false; }
    } else if (currentStepIndex === 2) {
        const trailerType = document.querySelector('input[name="trailer_type"]:checked')?.value || 'Yarim tirkama';
        const isBuiltIn = (trailerType === 'Tirkama');

        if (isBuiltIn) {
            window.syncTractorDataToTrailer();
        }

        const plate = document.getElementById('trailer_plate_number').value.trim();
        const model = document.getElementById('trailer_model').value.trim();
        const serial = document.getElementById('trailer_serial_number').value.trim();
        const issuer = document.getElementById('trailer_passport_issuer').value.trim();
        const pdate = document.getElementById('trailer_passport_date').value.trim();
        const licnum = document.getElementById('trailer_license_number').value.trim();
        const licstart = document.getElementById('trailer_license_start_date').value.trim();
        const licend = document.getElementById('trailer_license_end_date').value.trim();
        const custnum = document.getElementById('trailer_customs_number').value.trim();
        const custend = document.getElementById('trailer_customs_end_date').value.trim();
        const weight = parseFloat(document.getElementById('trailer_max_weight').value);
        const volume = parseFloat(document.getElementById('trailer_max_volume').value);

        if (!plate) { showError('err_trailer_plate', isBuiltIn ? 'Tortuvchi raqamini 1-bosqichda to\'ldiring' : 'Tirkama raqamini kiriting'); isValid = false; }
        if (!model) { showError('err_trailer_model', isBuiltIn ? 'Tortuvchi rusumini 1-bosqichda to\'ldiring' : 'Tirkama rusumini kiriting'); isValid = false; }
        if (!serial || serial.length < 8) { showError('err_trailer_serial', 'Seriya raqami kamida 8 ta belgidan iborat bo\'lsin'); isValid = false; }
        if (!issuer) { showError('err_trailer_issuer', 'Texpasport bergan organni kiriting'); isValid = false; }
        if (!pdate) { showError('err_trailer_pdate', 'Texpasport sanasini kiriting'); isValid = false; }
        if (!licnum) { showError('err_trailer_licnum', 'Litsenziya raqamini kiriting'); isValid = false; }
        if (!licstart) { showError('err_trailer_licstart', 'Litsenziya olingan sanani kiriting'); isValid = false; }
        if (!licend) { showError('err_trailer_licend', 'Litsenziya tugash sanasini kiriting'); isValid = false; }
        if (!custnum) { showError('err_trailer_custnum', 'Bojxona tasdiq raqamini kiriting'); isValid = false; }
        if (!custend) { showError('err_trailer_custend', 'Bojxona tugash sanasini kiriting'); isValid = false; }
        if (isNaN(weight) || weight <= 0) { showError('err_trailer_weight', 'Maksimal og\'irlik musbat son bo\'lsin'); isValid = false; }
        if (isNaN(volume) || volume <= 0) { showError('err_trailer_volume', 'Maksimal sig\'im musbat son bo\'lsin'); isValid = false; }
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
    const container = document.getElementById('summaryCardsContainer');
    const form = document.getElementById('vehicleWizardForm');

    const tPlate = window.esc(form.querySelector('[name="tractor_plate_number"]').value);
    const tModel = window.esc(form.querySelector('[name="tractor_model"]').value);
    const tSerial = window.esc(form.querySelector('[name="tractor_serial_number"]').value);
    const tLic = window.esc(form.querySelector('[name="tractor_license_number"]').value);
    const tLicEnd = window.esc(form.querySelector('[name="tractor_license_end_date"]').value);

    const trType = window.esc(form.querySelector('[name="trailer_type"]:checked').value);
    const isBuiltIn = (trType === 'Tirkama');
    const trPlate = window.esc(form.querySelector('[name="trailer_plate_number"]').value);
    const trModel = window.esc(form.querySelector('[name="trailer_model"]').value);
    const trCust = window.esc(form.querySelector('[name="trailer_customs_number"]').value);
    const trCustEnd = window.esc(form.querySelector('[name="trailer_customs_end_date"]').value);
    const trWeight = window.esc(form.querySelector('[name="trailer_max_weight"]').value);
    const trVolume = window.esc(form.querySelector('[name="trailer_max_volume"]').value);

    const aggregateTitle = isBuiltIn 
        ? "Yagona avtotransport (Yuk qismi o'zida — Isuzu, Ford va hk)"
        : "Bog'langan avtopoezd agregati";
    const aggregateDesc = isBuiltIn
        ? `Mashina (${tPlate}) asosiy tortuvchi va tirkama (yuk qismi) sifatida bitta transport bo'lib bog'lanadi.`
        : `Quyidagi Tortuvchi va ${trType} o'zaro bog'langan holda saqlanadi.`;

    container.innerHTML = `
        <div class="p-4 bg-blue-50/50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-900 rounded-xl mb-4 flex items-center gap-3">
            <span class="text-2xl">${isBuiltIn ? '🚚' : '🔗'}</span>
            <div>
                <span class="text-xs font-bold text-blue-900 dark:text-blue-200 uppercase tracking-wide block">${aggregateTitle}</span>
                <span class="text-xs text-blue-700 dark:text-blue-300">${aggregateDesc}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Tortuvchi xulosasi -->
            <div class="p-4 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-2">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-2">
                    <span class="text-xs font-bold text-sky-600 dark:text-sky-400 uppercase">1. Tortuvchi / Mashina</span>
                    <button type="button" onclick="showStep(1)" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">Tahrirlash</button>
                </div>
                <div class="text-xs space-y-1 text-slate-700 dark:text-slate-300">
                    <div><span class="text-slate-400">Raqami:</span> <strong class="font-mono-plate text-slate-900 dark:text-white font-bold">${tPlate}</strong></div>
                    <div><span class="text-slate-400">Rusumi:</span> <strong>${tModel}</strong></div>
                    <div><span class="text-slate-400">VIN:</span> <code class="text-[11px]">${tSerial}</code></div>
                    <div><span class="text-slate-400">Litsenziya:</span> <strong>${tLic}</strong> (tugash: ${tLicEnd})</div>
                </div>
            </div>

            <!-- Tirkama / Yarim tirkama xulosasi -->
            <div class="p-4 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-2">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-2">
                    <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase">2. ${isBuiltIn ? "Tirkama (Yuk qismi o'zida)" : trType}</span>
                    <button type="button" onclick="showStep(2)" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">Tahrirlash</button>
                </div>
                <div class="text-xs space-y-1 text-slate-700 dark:text-slate-300">
                    <div><span class="text-slate-400">Raqami:</span> <strong class="font-mono-plate text-slate-900 dark:text-white font-bold">${trPlate}</strong> ${isBuiltIn ? '<span class="text-[10px] text-blue-600 dark:text-blue-400">(Tortuvchidan)</span>' : ''}</div>
                    <div><span class="text-slate-400">Rusumi:</span> <strong>${trModel}</strong></div>
                    <div><span class="text-slate-400">Bojxona tasdig'i:</span> <strong>${trCust}</strong> (tugash: ${trCustEnd})</div>
                    <div><span class="text-slate-400">Sig'im va og'irlik:</span> <strong>${trWeight} t / ${trVolume} m³</strong></div>
                </div>
            </div>
        </div>
    `;
}

window.submitVehicleForm = function() {
    document.getElementById('vehicleWizardForm').submit();
};

// Date picker va formatlash sozlamalari
function setupDatePickers() {
    const pairs = [
        { textId: 'tractor_passport_date', pickerId: 'tractor_passport_picker' },
        { textId: 'tractor_license_start_date', pickerId: 'tractor_lic_start_picker' },
        { textId: 'tractor_license_end_date', pickerId: 'tractor_lic_end_picker' },
        { textId: 'trailer_passport_date', pickerId: 'trailer_passport_picker' },
        { textId: 'trailer_license_start_date', pickerId: 'trailer_lic_start_picker' },
        { textId: 'trailer_license_end_date', pickerId: 'trailer_lic_end_picker' },
        { textId: 'trailer_customs_end_date', pickerId: 'trailer_cust_end_picker' }
    ];

    pairs.forEach(p => {
        const text = document.getElementById(p.textId);
        const picker = document.getElementById(p.pickerId);
        if (text && picker) {
            picker.addEventListener('change', function() {
                if (this.value) {
                    const parts = this.value.split('-');
                    if (parts.length === 3) {
                        text.value = parts[2] + '-' + parts[1] + '-' + parts[0];
                    }
                }
            });

            text.addEventListener('paste', function(e) {
                e.preventDefault();
                const pasted = (e.clipboardData || window.clipboardData).getData('text').trim();
                let formatted = pasted;
                const mIso = pasted.match(/^(\d{4})[-.\/](\d{1,2})[-.\/](\d{1,2})$/);
                if (mIso) {
                    formatted = mIso[3].padStart(2, '0') + '-' + mIso[2].padStart(2, '0') + '-' + mIso[1];
                } else {
                    const mDmy = pasted.match(/^(\d{1,2})[-.\/](\d{1,2})[-.\/](\d{4})$/);
                    if (mDmy) {
                        formatted = mDmy[1].padStart(2, '0') + '-' + mDmy[2].padStart(2, '0') + '-' + mDmy[3];
                    }
                }
                text.value = formatted;
            });
        }
    });
}

// Enter navigatsiyasi
document.getElementById('vehicleWizardForm').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        const target = e.target;
        if (target.tagName === 'INPUT') {
            e.preventDefault();
            const currentStepEl = document.getElementById('step-' + currentStepIndex);
            const inputs = Array.from(currentStepEl.querySelectorAll('input:not([type="hidden"]):not([tabindex="-1"])'))
                .filter(el => !el.disabled && el.offsetParent !== null);
            
            const index = inputs.indexOf(target);
            if (index > -1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            } else if (index === inputs.length - 1) {
                window.wizardNext();
            }
        }
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const oldInput = <?= \App\Core\View::js($old ?? null) ?>;
    if (oldInput) {
        window.restoreForm(document.getElementById('vehicleWizardForm'), oldInput);
        window.handleTrailerTypeChange(oldInput.trailer_type || 'Yarim tirkama');
    }
    showStep(1);
    setupDatePickers();
});
</script>
