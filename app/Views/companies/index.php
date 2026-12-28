<div class="space-y-6">
    <!-- Yuqori banner / Sarlavha qismi -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Kompaniyalar</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Yuk tashuvchi transport korxonalari va ularning yuridik/bank rekvizitlari boshqaruvi.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <!-- Qidiruv formasi -->
            <form action="/companies" method="GET" class="relative">
                <input type="text" 
                       name="search" 
                       value="<?= htmlspecialchars($search ?? '') ?>" 
                       placeholder="Nomi, STIR yoki rahbar..." 
                       class="pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 w-56 sm:w-64">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </form>

            <button type="button" 
                    onclick="window.openCompanyModal(); window.toggleAddCompanyForm(true);" 
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold rounded-xl text-xs shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Yangi kompaniya</span>
            </button>
        </div>
    </div>

    <!-- Kompaniyalar kartochkalari tarmog'i -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($companies as $comp): ?>
            <?php $isSelected = ($selectedCompany && $selectedCompany['id'] === $comp['id']); ?>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border transition-all duration-200 p-5 flex flex-col justify-between <?= $isSelected ? 'border-blue-500 ring-2 ring-blue-500/20 shadow-md' : 'border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 hover:shadow-xs' ?>">
                <div>
                    <!-- Header -->
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center font-bold text-base <?= $isSelected ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300' ?>">
                            <?= mb_substr($comp['name'], 0, 1) ?>
                        </div>
                        <?php if ($isSelected): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                Tanlangan
                            </span>
                        <?php endif; ?>
                    </div>

                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2 leading-snug">
                        <?= htmlspecialchars($comp['name']) ?>
                    </h3>

                    <!-- Rekvizitlar xulosasi -->
                    <div class="space-y-1.5 text-xs text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800/40 p-3 rounded-xl border border-slate-100 dark:border-slate-800 mb-4">
                        <div class="flex justify-between">
                            <span class="text-slate-400">STIR (INN):</span>
                            <span class="font-mono font-medium"><?= htmlspecialchars($comp['inn'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Hisobraqam:</span>
                            <span class="font-mono font-medium truncate max-w-[160px]" title="<?= htmlspecialchars($comp['bank_account'] ?? '') ?>"><?= htmlspecialchars($comp['bank_account'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Rahbar:</span>
                            <span class="font-medium truncate max-w-[160px]"><?= htmlspecialchars($comp['director_name'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Telefon:</span>
                            <span class="font-medium"><?= htmlspecialchars($comp['phone'] ?? '—') ?></span>
                        </div>
                    </div>

                    <!-- Statistik ko'rsatkichlar -->
                    <div class="flex items-center gap-4 text-xs font-medium text-slate-500 dark:text-slate-400 mb-4">
                        <span class="flex items-center gap-1 text-blue-600 dark:text-blue-400">
                            🚛 <?= $comp['vehicle_count'] ?> ta mashina
                        </span>
                        <span class="flex items-center gap-1 text-emerald-600 dark:text-emerald-400">
                            👨‍✈️ <?= $comp['driver_count'] ?? 0 ?> ta haydovchi
                        </span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                    <a href="/companies/<?= (int)$comp['id'] ?>/edit" class="block text-center mb-2 text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">Rekvizitlarni tahrirlash</a>
                    <form action="/companies/select" method="POST">
                        <input type="hidden" name="company_id" value="<?= $comp['id'] ?>">
                        <?php if ($isSelected): ?>
                            <a href="/vehicles" 
                               class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs shadow-xs transition">
                                <span>Mashinalar ro'yxatini ko'rish</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        <?php else: ?>
                            <button type="submit" 
                                    class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-slate-50 dark:bg-slate-800 hover:bg-blue-50 dark:hover:bg-slate-700 hover:text-blue-700 dark:hover:text-blue-400 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 font-medium text-xs transition">
                                <span>Shu kompaniyani tanlash</span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Yangi kompaniya qo'shish kartasi -->
        <button type="button" 
                onclick="window.openCompanyModal(); window.toggleAddCompanyForm(true);" 
                class="bg-slate-50/60 dark:bg-slate-900/40 hover:bg-blue-50/40 dark:hover:bg-slate-800/60 border-2 border-dashed border-slate-300 dark:border-slate-700 hover:border-blue-400 dark:hover:border-blue-500 rounded-2xl p-6 flex flex-col items-center justify-center text-center transition group min-h-[220px]">
            <div class="w-12 h-12 rounded-full bg-white dark:bg-slate-800 group-hover:bg-blue-600 group-hover:text-white text-blue-600 flex items-center justify-center shadow-xs transition-colors mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
            </div>
            <span class="font-bold text-slate-800 dark:text-slate-200 group-hover:text-blue-700 dark:group-hover:text-blue-400 transition-colors text-sm">Yangi kompaniya qo'shish</span>
            <span class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-[200px]">Yuridik va bank rekvizitlari bilan ro'yxatga olish</span>
        </button>
    </div>

    <!-- Sahifalash (Pagination) -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        <?php \App\Core\View::partial('pagination', [
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage
        ]); ?>
    </div>
</div>
