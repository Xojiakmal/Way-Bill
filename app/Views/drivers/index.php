<div class="space-y-6">

    <!-- Yuqori qism: Sarlavha, statistika va Yangi haydovchi qo'shish tugmasi -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider mb-1">
                <span><?= $company ? 'Tanlangan kompaniya haydovchilari' : 'Global ko\'rish rejimi' ?></span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <?= $company ? htmlspecialchars($company['name']) : 'Barcha kompaniyalardagi haydovchilar' ?>
                <?php if ($company): ?>
                    <form action="/companies/clear" method="POST" class="inline">
                        <button type="submit" 
                                title="Filtrni tozalash va barcha haydovchilarni ko'rish"
                                class="text-slate-400 hover:text-rose-500 text-xs px-2.5 py-1 bg-slate-100 dark:bg-slate-800 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-lg transition font-normal flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Filtrni tozalash
                        </button>
                    </form>
                <?php endif; ?>
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                Jami: <span class="font-semibold text-slate-800 dark:text-slate-200"><?= $total ?></span> nafar haydovchi ro'yxatga olingan.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="/drivers/create" 
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span>Yangi haydovchi qo'shish</span>
            </a>
        </div>
    </div>

    <!-- Qidiruv paneli -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="text-xs text-slate-500 dark:text-slate-400">
            F.I.SH, pasport, mashina raqami yoki shartnoma raqami bo'yicha qidiruv
        </div>

        <form method="GET" action="/drivers" class="flex items-center gap-2 w-full md:w-auto">
            <div class="relative w-full md:w-80">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       name="search" 
                       value="<?= htmlspecialchars($search) ?>" 
                       placeholder="F.I.SH, pasport, mashina raqami..." 
                       class="w-full pl-9 pr-8 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <?php if (!empty($search)): ?>
                    <a href="/drivers" 
                       title="Tozalash"
                       class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                <?php endif; ?>
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs font-semibold transition">
                Qidirish
            </button>
        </form>
    </div>

    <!-- Haydovchilar jadvali -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
        <?php if (empty($drivers)): ?>
            <div class="py-16 px-6 text-center">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-1">
                    <?php if (!empty($search)): ?>
                        Qidiruv bo'yicha haydovchilar topilmadi
                    <?php else: ?>
                        Hali hech qanday haydovchi qo'shilmagan
                    <?php endif; ?>
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto mb-5">
                    <?php if (!empty($search)): ?>
                        Qidiruv so'zini o'zgartirib ko'ring yoki filtrni tozalang.
                    <?php else: ?>
                        Tizimga yangi haydovchi ma'lumotlarini kiritishni boshlang.
                    <?php endif; ?>
                </p>
                <?php if (!empty($search)): ?>
                    <a href="/drivers" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-xl transition">
                        Qidiruvni bekor qilish
                    </a>
                <?php else: ?>
                    <a href="/drivers/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Birinchi haydovchini qo'shish
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-800 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            <th class="py-3.5 px-6">Haydovchi (F.I.SH)</th>
                            <?php if (!$company): ?>
                                <th class="py-3.5 px-6">Kompaniya</th>
                            <?php endif; ?>
                            <th class="py-3.5 px-6">Pasport ma'lumotlari</th>
                            <th class="py-3.5 px-6">Yashash manzili</th>
                            <th class="py-3.5 px-6">Biriktirilgan mashina</th>
                            <th class="py-3.5 px-6">Shartnomalar</th>
                            <th class="py-3.5 px-6 text-right">Amallar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-normal text-slate-700 dark:text-slate-300">
                        <?php foreach ($drivers as $d): ?>
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                                <!-- Haydovchi F.I.SH va Qisqacha ism -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-bold text-slate-900 dark:text-white text-sm">
                                        <?= htmlspecialchars($d['full_name']) ?>
                                    </div>
                                    <div class="inline-flex items-center gap-1.5 mt-0.5 text-xs text-blue-600 dark:text-blue-400 font-semibold bg-blue-50 dark:bg-blue-950/60 px-2 py-0.5 rounded-md border border-blue-100 dark:border-blue-900">
                                        <span><?= htmlspecialchars($d['short_name']) ?></span>
                                    </div>
                                </td>

                                <!-- Kompaniya (agar umumiy ro'yxat bo'lsa) -->
                                <?php if (!$company): ?>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="text-xs font-semibold text-slate-800 dark:text-slate-200">
                                            <?= htmlspecialchars($d['company_name'] ?? 'Mustaqil') ?>
                                        </div>
                                    </td>
                                <?php endif; ?>

                                <!-- Pasport ma'lumotlari -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-mono font-bold text-xs text-slate-900 dark:text-slate-200">
                                        <?= htmlspecialchars($d['passport_series']) ?>
                                    </div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                        <?= htmlspecialchars(\App\Core\DateHelper::display($d['passport_date'])) ?> &bull; <?= htmlspecialchars(mb_substr($d['passport_issuer'], 0, 20)) ?>...
                                    </div>
                                </td>

                                <!-- Yashash manzili -->
                                <td class="py-4 px-6">
                                    <div class="text-xs font-medium text-slate-800 dark:text-slate-200">
                                        <?= htmlspecialchars(implode(', ', array_filter([$d['region'], $d['district']]))) ?>
                                    </div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-xs" title="<?= htmlspecialchars($d['address']) ?>">
                                        <?= htmlspecialchars($d['address']) ?>
                                    </div>
                                </td>

                                <!-- Biriktirilgan mashina -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <?php if ($d['has_no_vehicle']): ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Mashina biriktirilmagan
                                        </span>
                                    <?php else: ?>
                                        <div class="space-y-1">
                                            <?php if (!empty($d['tractor_plate'])): ?>
                                                <div class="flex items-center gap-1.5 text-xs">
                                                    <span class="text-[10px] font-bold text-sky-600 dark:text-sky-400 uppercase">Tortuvchi:</span>
                                                    <span class="font-mono-plate font-bold text-slate-900 dark:text-white px-1.5 py-0.5 bg-slate-100 dark:bg-slate-800 rounded border border-slate-200 dark:border-slate-700 text-[11px]"><?= htmlspecialchars($d['tractor_plate']) ?></span>
                                                    <span class="text-slate-400 text-[11px]"><?= htmlspecialchars($d['tractor_model'] ?? '') ?></span>
                                                </div>
                                            <?php endif; ?>
                                            <?php if (!empty($d['trailer_plate'])): ?>
                                                <div class="flex items-center gap-1.5 text-xs">
                                                    <span class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 uppercase">Tirkama:</span>
                                                    <span class="font-mono-plate font-bold text-slate-900 dark:text-white px-1.5 py-0.5 bg-slate-100 dark:bg-slate-800 rounded border border-slate-200 dark:border-slate-700 text-[11px]"><?= htmlspecialchars($d['trailer_plate']) ?></span>
                                                    <span class="text-slate-400 text-[11px]"><?= htmlspecialchars($d['trailer_model'] ?? '') ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Shartnomalar -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="text-xs">
                                        <span class="text-slate-400">Mehnat shartnomasi:</span>
                                        <span class="font-bold text-blue-600 dark:text-blue-400 ml-1"><?= $d['contract_seq_number'] ? '№ ' . (int)$d['contract_seq_number'] : 'yo\'q' ?></span>
                                    </div>
                                    <?php if (!empty($d['lease_contract_number'])): ?>
                                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                            <span>Ijara:</span> <span class="font-mono font-medium"><?= htmlspecialchars($d['lease_contract_number']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <a href="<?= $d['contract_seq_number'] ? "/contracts?company=0&driver={$d['id']}" : "/contracts/create?driver={$d['id']}" ?>" class="text-[11px] text-blue-600 dark:text-blue-400 hover:underline"><?= $d['contract_seq_number'] ? 'Shartnomalarni ko\'rish' : '+ Shartnoma tuzish' ?></a>
                                </td>

                                <!-- Amallar -->
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" 
                                                onclick="window.showDriverDetail(<?= $d['id'] ?>)" 
                                                class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium transition"
                                                title="Batafsil ma'lumotlar">
                                            Ko'rish
                                        </button>
                                        
                                        <a href="/drivers/<?= $d['id'] ?>/edit" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium transition">Tahrirlash</a>
                                        <form action="/drivers/<?= $d['id'] ?>/delete" method="POST" onsubmit="return confirm('Haqiqatan ham bu haydovchini tizimdan o\'chirmoqchimisiz?');" class="inline">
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

            <!-- Sahifalash (Pagination) -->
            <?php \App\Core\View::partial('pagination', [
                'total' => $total,
                'page' => $page,
                'perPage' => $perPage
            ]); ?>
        <?php endif; ?>
    </div>
</div>
