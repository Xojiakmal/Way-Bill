<div class="space-y-6">

    <!-- Yuqori qism: Kompaniya nomi, umumiy statistika va Mashina qo'shish tugmasi -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider mb-1">
                <span><?= $company ? 'Tanlangan kompaniya' : 'Global ko\'rish rejimi' ?></span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <?= $company ? htmlspecialchars($company['name']) : 'Barcha kompaniyalardagi mashinalar' ?>
                <?php if ($company): ?>
                    <button type="button" 
                            onclick="window.openCompanyModal()" 
                            title="Boshqa kompaniyani tanlash"
                            class="text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 text-xs px-2.5 py-1 bg-slate-100 dark:bg-slate-800 hover:bg-blue-50 dark:hover:bg-slate-700 rounded-lg transition font-normal flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        Almashtirish
                    </button>
                    <form action="/companies/clear" method="POST" class="inline">
                        <button type="submit" 
                                title="Filtrni tozalash va barcha mashinalarni ko'rish"
                                class="text-slate-400 hover:text-rose-500 text-xs px-2.5 py-1 bg-slate-100 dark:bg-slate-800 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-lg transition font-normal flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Filtrni tozalash
                        </button>
                    </form>
                <?php else: ?>
                    <button type="button" 
                            onclick="window.openCompanyModal()" 
                            class="text-blue-600 dark:text-blue-400 text-xs px-2.5 py-1 bg-blue-50 dark:bg-blue-950/60 rounded-lg hover:bg-blue-100 transition font-medium flex items-center gap-1">
                        Kompaniyani tanlash &rarr;
                    </button>
                <?php endif; ?>
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                Jami: <span class="font-semibold text-slate-800 dark:text-slate-200"><?= $total ?? count($vehicles) ?></span> ta transport vositasi topildi.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <?php if ($company): ?>
                <a href="/vehicles/create" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Mashina qo'shish</span>
                </a>
            <?php else: ?>
                <button type="button" 
                        onclick="window.openCompanyModal('Avval mashina biriktiriladigan kompaniyani tanlang')" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Mashina qo'shish</span>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filtr va Qidiruv Paneli -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Turlar bo'yicha filter tugmalari -->
        <div class="flex flex-wrap items-center gap-1.5 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl">
            <a href="/vehicles<?= $currentSearch ? '?search=' . urlencode($currentSearch) : '' ?>" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition <?= empty($currentType) ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' ?>">
                Hammasi
            </a>
            <?php foreach ($vehicleTypes as $vt): ?>
                <a href="/vehicles?type=<?= urlencode($vt) ?><?= $currentSearch ? '&search=' . urlencode($currentSearch) : '' ?>" 
                   class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition <?= ($currentType === $vt) ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' ?>">
                    <?= $vt ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Mashina raqami bo'yicha qidiruv formasi -->
        <form method="GET" action="/vehicles" class="flex items-center gap-2">
            <?php if (!empty($currentType)): ?>
                <input type="hidden" name="type" value="<?= htmlspecialchars($currentType) ?>">
            <?php endif; ?>
            <div class="relative w-full md:w-64">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       name="search" 
                       value="<?= htmlspecialchars($currentSearch) ?>" 
                       placeholder="Raqami yoki rusumi..." 
                       class="w-full pl-9 pr-8 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <?php if (!empty($currentSearch)): ?>
                    <a href="/vehicles<?= $currentType ? '?type=' . urlencode($currentType) : '' ?>" 
                       title="Tozalash"
                       class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                <?php endif; ?>
            </div>
            <button type="submit" class="px-3.5 py-2 bg-slate-800 hover:bg-slate-900 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs font-semibold transition">
                Qidirish
            </button>
        </form>
    </div>

    <!-- Mashinalar jadvali -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
        <?php if (empty($vehicles)): ?>
            <div class="py-16 px-6 text-center">
                <div class="w-16 h-16 rounded-2xl bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-1">
                    <?php if (!empty($currentSearch) || !empty($currentType)): ?>
                        Filtr bo'yicha mashinalar topilmadi
                    <?php else: ?>
                        Hali mashinalar ro'yxatga olinmagan
                    <?php endif; ?>
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto mb-5">
                    <?php if (!empty($currentSearch) || !empty($currentType)): ?>
                        Qidiruv so'zini o'zgartiring yoki filtrlarni tozalang.
                    <?php else: ?>
                        Birinchi yuk transport vositasini qo'shing.
                    <?php endif; ?>
                </p>
                <?php if (!empty($currentSearch) || !empty($currentType)): ?>
                    <a href="/vehicles" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-xl transition">
                        Filtrlarni bekor qilish
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-800 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            <th class="py-3.5 px-6">Mashina raqami</th>
                            <?php if (!$company): ?>
                                <th class="py-3.5 px-6">Kompaniya</th>
                            <?php endif; ?>
                            <th class="py-3.5 px-6">Turi</th>
                            <th class="py-3.5 px-6">Rusumi</th>
                            <th class="py-3.5 px-6">Litsenziya muddati</th>
                            <th class="py-3.5 px-6">Bojxona tasdig'i</th>
                            <th class="py-3.5 px-6 text-right">Amallar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-normal text-slate-700 dark:text-slate-300">
                        <?php foreach ($vehicles as $v): ?>
                            <?php 
                                $isTractor = ($v['type'] === 'Tortuvchi');
                                $lic = $v['license_status'];
                                $cust = $v['customs_status'];
                            ?>
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                                <!-- Mashina raqami -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2 px-2.5 py-1 bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg font-mono-plate font-bold text-slate-900 dark:text-white text-sm tracking-wide shadow-2xs">
                                        <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                        <?= htmlspecialchars($v['plate_number']) ?>
                                    </div>
                                    <div class="text-[11px] text-slate-400 dark:text-slate-500 font-mono mt-0.5 ml-1">
                                        <?= htmlspecialchars($v['serial_number']) ?>
                                    </div>
                                </td>

                                <!-- Kompaniya (agar umumiy ko'rish bo'lsa) -->
                                <?php if (!$company): ?>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="text-xs font-semibold text-slate-800 dark:text-slate-200">
                                            <?= htmlspecialchars($v['company_name']) ?>
                                        </div>
                                    </td>
                                <?php endif; ?>

                                <!-- Turi -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <?php if ($v['type'] === 'Tortuvchi'): ?>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                            Tortuvchi
                                        </span>
                                    <?php elseif ($v['type'] === 'Tirkama'): ?>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                            Tirkama
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                            Yarim tirkama
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Rusumi -->
                                <td class="py-4 px-6 font-medium text-slate-900 dark:text-slate-100 whitespace-nowrap">
                                    <div><?= htmlspecialchars($v['model']) ?></div>
                                    <?php if (!empty($v['paired_plate_number'])): ?>
                                        <div class="mt-1 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-blue-50/70 dark:bg-blue-950/40 border border-blue-200/60 dark:border-blue-900/40 text-[11px] text-blue-800 dark:text-blue-300">
                                            <span>🔗</span>
                                            <span class="font-bold"><?= $v['paired_type'] === 'Tortuvchi' ? 'Tortuvchi:' : 'Tirkama:' ?></span>
                                            <span class="font-mono-plate font-bold"><?= htmlspecialchars($v['paired_plate_number']) ?></span>
                                            <span class="text-slate-400">(<?= htmlspecialchars($v['paired_model'] ?? '') ?>)</span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!$isTractor && ($v['max_weight'] || $v['max_volume'])): ?>
                                        <div class="text-[11px] text-slate-400 font-normal mt-0.5">
                                            <?= $v['max_weight'] ? $v['max_weight'] . ' t' : '' ?>
                                            <?= ($v['max_weight'] && $v['max_volume']) ? ' • ' : '' ?>
                                            <?= $v['max_volume'] ? $v['max_volume'] . ' m³' : '' ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Litsenziya tugash sanasi va Nishoni -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="text-xs font-medium text-slate-900 dark:text-slate-200">
                                        <?= htmlspecialchars(\App\Core\DateHelper::display($v['license_end_date'])) ?>
                                    </div>
                                    <div class="mt-1">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold <?= $lic['badge_class'] ?>">
                                            <?php if ($lic['status'] === 'expired'): ?>
                                                <svg class="w-3 h-3 flex-shrink-0 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                            <?php elseif ($lic['status'] === 'warning'): ?>
                                                <svg class="w-3 h-3 flex-shrink-0 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            <?php else: ?>
                                                <svg class="w-3 h-3 flex-shrink-0 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            <?php endif; ?>
                                            <?= $lic['label'] ?>
                                        </span>
                                    </div>
                                </td>

                                <!-- Bojxona tasdig'i (FAQAT Tirkama va Yarim tirkama uchun) -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <?php if ($isTractor): ?>
                                        <span class="text-xs text-slate-400 italic">Mavjud emas (Tortuvchi)</span>
                                    <?php else: ?>
                                        <div class="text-xs font-medium text-slate-900 dark:text-slate-200">
                                            <?= htmlspecialchars(\App\Core\DateHelper::display($v['customs_end_date'], 'Kiritilmagan')) ?>
                                        </div>
                                        <?php if ($cust): ?>
                                            <div class="mt-1">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold <?= $cust['badge_class'] ?>">
                                                    <?= $cust['label'] ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>

                                <!-- Amallar -->
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" 
                                                onclick="window.showVehicleDetail(<?= $v['id'] ?>)" 
                                                class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium transition"
                                                title="Batafsil ma'lumotlar">
                                            Ko'rish
                                        </button>
                                        
                                        <a href="/vehicles/<?= $v['id'] ?>/edit" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium transition">Tahrirlash</a>
                                        <form action="/vehicles/<?= $v['id'] ?>/delete" method="POST" onsubmit="return confirm('Haqiqatan ham bu mashinani o\'chirmoqchimisiz?');" class="inline">
                                            <button type="submit" 
                                                    class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition"
                                                    title="O'chirish">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Sahifalash qatori (20 tadan) -->
            <?php \App\Core\View::partial('pagination', [
                'total' => $total,
                'page' => $page,
                'perPage' => $perPage
            ]); ?>
        <?php endif; ?>
    </div>
</div>
