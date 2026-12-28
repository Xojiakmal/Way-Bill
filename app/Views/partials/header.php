<?php
use App\Models\Company;

$selectedCompanyId = $_SESSION['selected_company_id'] ?? null;
$selectedCompany = $selectedCompanyId ? Company::find((int)$selectedCompanyId) : null;
?>
<header class="h-16 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-6 flex items-center justify-between sticky top-0 z-20 shadow-xs transition-colors">
    <!-- Chap tomon: Sarlavha yoki qisqa izoh -->
    <div class="flex items-center gap-3">
        <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100">
            <?= htmlspecialchars($title ?? 'Boshqaruv paneli') ?>
        </h2>
        <?php if ($selectedCompany): ?>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 dark:bg-blue-950/80 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                <span><?= htmlspecialchars($selectedCompany['name']) ?></span>
                <form action="/companies/clear" method="POST" class="inline ml-1" title="Tanlovni bekor qilish va barcha kompaniyalarni ko'rish">
                    <button type="submit" class="text-blue-400 hover:text-rose-500 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </form>
            </div>
        <?php else: ?>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Barcha kompaniyalar (Umumiy ko'rish)
            </span>
        <?php endif; ?>
    </div>

    <!-- O'ng tomon: Rejim almashtirgich, Kompaniya tanlash va Yangi qo'shish tugmalari -->
    <div class="flex items-center gap-3">
        <!-- Tungi/Kunduzgi rejim tugmasi (Dark/Light mode toggle) -->
        <button type="button" 
                onclick="window.toggleDarkMode()" 
                class="p-2 text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 bg-slate-100 dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 transition" 
                title="Mavzuni o'zgartirish (Dark / Light)">
            <!-- Quyosh (Dark rejimda ko'rinadi) -->
            <svg id="themeIconSun" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <!-- Oy (Light rejimda ko'rinadi) -->
            <svg id="themeIconMoon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>

        <!-- Kompaniya tanlash tugmasi -->
        <button type="button" 
                onclick="window.openCompanyModal()" 
                class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-xl text-sm font-medium border transition-all duration-150 <?= $selectedCompany ? 'bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700/80 text-slate-700 dark:text-slate-200 border-slate-300 dark:border-slate-700' : 'bg-amber-50 dark:bg-amber-950/40 hover:bg-amber-100 dark:hover:bg-amber-900/50 text-amber-900 dark:text-amber-300 border-amber-300 dark:border-amber-700' ?>">
            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <div class="text-left">
                <span class="block text-[10px] leading-3 text-slate-500 dark:text-slate-400 font-normal">Kompaniya:</span>
                <span class="font-semibold text-xs text-slate-800 dark:text-slate-200">
                    <?= $selectedCompany ? htmlspecialchars($selectedCompany['name']) : 'Barchasi (Tanlash &darr;)' ?>
                </span>
            </div>
            <svg class="w-3.5 h-3.5 text-slate-400 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <!-- Haydovchi qo'shish tugmasi -->
        <a href="/drivers/create" 
           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow-xs transition-all">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            <span>+ Haydovchi</span>
        </a>

        <!-- Mashina qo'shish tugmasi -->
        <?php if ($selectedCompany): ?>
            <a href="/vehicles/create" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-semibold rounded-xl shadow-xs transition-all">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>+ Mashina</span>
            </a>
        <?php else: ?>
            <button type="button" 
                    onclick="window.openCompanyModal('Avval mashina biriktiriladigan kompaniyani tanlang yoki yangisini qo\'shing')" 
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-xs transition-all">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>+ Mashina</span>
            </button>
        <?php endif; ?>

        <!-- ASMAP qo'shish tugmasi -->
        <a href="/asmap/create" 
           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-xs font-semibold rounded-xl shadow-xs transition-all">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
            </svg>
            <span>+ ASMAP</span>
        </a>
    </div>
</header>

