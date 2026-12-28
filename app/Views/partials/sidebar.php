<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$isVehicles = str_starts_with($currentPath, '/vehicles');
$isDrivers = str_starts_with($currentPath, '/drivers');
$isAsmap = str_starts_with($currentPath, '/asmap');
$isCompanies = str_starts_with($currentPath, '/companies');
$isWaybills = str_starts_with($currentPath, '/waybills');
$isContracts = str_starts_with($currentPath, '/contracts');
$isDeadlines = str_starts_with($currentPath, '/deadlines');
$selectedCompanyId = $_SESSION['selected_company_id'] ?? null;
$urgentDeadlines = \App\Models\Deadline::urgentCount($selectedCompanyId ? (int)$selectedCompanyId : null);
?>
<aside class="w-64 bg-slate-900 dark:bg-slate-950 text-slate-300 flex flex-col flex-shrink-0 min-h-screen border-r border-slate-800 transition-colors">
    <!-- Logotip va Nomi -->
    <a href="/vehicles" class="h-16 flex items-center px-6 bg-slate-950/40 border-b border-slate-800/80 gap-3 hover:bg-slate-950/60 transition">
        <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-500/20 font-bold text-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
            </svg>
        </div>
        <div>
            <span class="text-lg font-bold text-white tracking-tight">WayBill</span>
            <span class="block text-xs text-blue-400 font-medium">Platforma</span>
        </div>
    </a>

    <!-- Menyu ro'yxati -->
    <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
        <div class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Asosiy bo'limlar
        </div>

        <!-- Yo'l varaqalari -->
        <a href="/waybills" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 <?= $isWaybills ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Yo'l varaqalari</span>
        </a>

        <!-- Shartnomalar bo'limi -->
        <a href="/contracts" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 <?= $isContracts ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l6.5-6.5a2.5 2.5 0 013.536 3.536L12.5 16.5 8 17.5 9 13zM5 21h14" />
            </svg>
            <span>Shartnomalar</span>
        </a>

        <!-- Mashinalar bo'limi -->
        <a href="/vehicles" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 <?= $isVehicles ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
            </svg>
            <span>Mashinalar</span>
        </a>

        <!-- Haydovchilar bo'limi -->
        <a href="/drivers" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 <?= $isDrivers ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Haydovchilar</span>
        </a>

        <!-- ASMAP bo'limi -->
        <a href="/asmap" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 <?= $isAsmap ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
            </svg>
            <span>ASMAP</span>
        </a>

        <!-- Hujjatlar muddati -->
        <a href="/deadlines" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 <?= $isDeadlines ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Muddatlar</span>
            <?php if ($urgentDeadlines > 0): ?>
                <span class="ml-auto px-2 py-0.5 rounded-full bg-rose-600 text-white text-[11px] font-bold" title="Tugagan va 30 kun ichida tugaydigan hujjatlar"><?= $urgentDeadlines ?></span>
            <?php endif; ?>
        </a>

        <!-- Kompaniyalar ro'yxati -->
        <a href="/companies" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 <?= $isCompanies ? 'bg-blue-600 text-white shadow-md shadow-blue-600/20' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span>Kompaniyalar</span>
        </a>
    </nav>


    <!-- Pastki qism: Holat va Versiya -->
    <div class="p-4 border-t border-slate-800/80 bg-slate-950/20 text-xs text-slate-500">
        <div class="flex items-center justify-between">
            <span class="font-medium text-slate-400">WayBill v2.0</span>
            <span class="inline-flex items-center gap-1 text-emerald-400">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Faol
            </span>
        </div>
        <?php if (\App\Core\Auth::enabled()): ?>
            <form action="/logout" method="POST" class="mt-2"><button type="submit" class="text-slate-300 hover:text-white font-medium">Chiqish</button></form>
        <?php else: ?>
            <p class="mt-1 text-[11px] text-slate-500">Haydovchilar, mashinalar va kompaniyalar</p>
        <?php endif; ?>
    </div>
</aside>
