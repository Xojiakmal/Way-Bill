<div class="space-y-6">

    <!-- Yuqori qism: Sarlavha, statistika va Yangi ASMAP qo'shish tugmasi -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider mb-1">
                <span><?= $company ? 'Tanlangan kompaniya ASMAP reestri' : 'Global ASMAP reestri (Barcha korxonalar)' ?></span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <?= $company ? htmlspecialchars($company['name']) : 'Xalqaro ASMAP Avtopoezdlari' ?>
                <?php if ($company): ?>
                    <form action="/companies/clear" method="POST" class="inline">
                        <button type="submit" 
                                title="Filtrni tozalash va barcha ASMAP birliklarini ko'rish"
                                class="text-slate-400 hover:text-rose-500 text-xs px-2.5 py-1 bg-slate-100 dark:bg-slate-800 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-lg transition font-normal flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Filtrni tozalash
                        </button>
                    </form>
                <?php endif; ?>
            </h1>
            <div class="flex items-center gap-4 text-xs text-slate-500 dark:text-slate-400 mt-2">
                <span>Jami: <strong class="text-slate-800 dark:text-slate-200"><?= $total ?></strong> ta avtopoezd</span>
                <span>&bull;</span>
                <span class="text-emerald-600 dark:text-emerald-400 font-medium">✅ <?= $balanceCount ?> ta balansda</span>
                <span>&bull;</span>
                <span class="text-amber-600 dark:text-amber-400 font-medium">📄 <?= $leaseCount ?> ta arendada</span>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="/asmap/create" 
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold rounded-xl text-sm shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Yangi ASMAP qo'shish</span>
            </a>
        </div>
    </div>

    <!-- Qidiruv paneli -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="text-xs text-slate-500 dark:text-slate-400">
            ASMAP raqami, Haydovchi, Mashina raqami yoki Arenda shartnomasi bo'yicha qidiruv
        </div>

        <form method="GET" action="/asmap" class="flex items-center gap-2 w-full md:w-auto">
            <div class="relative w-full md:w-80">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       name="search" 
                       value="<?= htmlspecialchars($search) ?>" 
                       placeholder="ASMAP №, haydovchi, raqam..." 
                       class="w-full pl-9 pr-8 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs sm:text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <?php if (!empty($search)): ?>
                    <a href="/asmap" 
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

    <!-- ASMAP Birliklari Jadvali -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
        <?php if (empty($units)): ?>
            <div class="py-16 px-6 text-center">
                <div class="w-16 h-16 rounded-2xl bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-1">
                    <?php if (!empty($search)): ?>
                        Qidiruv bo'yicha ASMAP birliklari topilmadi
                    <?php else: ?>
                        Hali ASMAP birligi shakllantirilmagan
                    <?php endif; ?>
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto mb-5">
                    <?php if (!empty($search)): ?>
                        Qidiruv so'zini o'zgartirib ko'ring yoki filtrni tozalang.
                    <?php else: ?>
                        Haydovchi va mashinalarni bitta ASMAP avtopoezd birligiga biriktiring.
                    <?php endif; ?>
                </p>
                <?php if (!empty($search)): ?>
                    <a href="/asmap" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-xl transition">
                        Qidiruvni bekor qilish
                    </a>
                <?php else: ?>
                    <a href="/asmap/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Birinchi ASMAP birligini qo'shish
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-800 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            <th class="py-3.5 px-6">ASMAP Raqami</th>
                            <?php if (!$company): ?>
                                <th class="py-3.5 px-6">Kompaniya</th>
                            <?php endif; ?>
                            <th class="py-3.5 px-6">Haydovchi</th>
                            <th class="py-3.5 px-6">Tortuvchi / Mashina</th>
                            <th class="py-3.5 px-6">Yarim tirkama / Tirkama</th>
                            <th class="py-3.5 px-6">Holat & Muddat</th>
                            <th class="py-3.5 px-6 text-right">Amallar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-normal text-slate-700 dark:text-slate-300">
                        <?php foreach ($units as $u): ?>
                            <?php 
                                $vLic = $u['vehicle_license_status'];
                                $vLease = $u['vehicle_lease_status'];
                                $trLic = $u['trailer_license_status'];
                                $trCust = $u['trailer_customs_status'];
                                $trLease = $u['trailer_lease_status'];
                            ?>
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                                <!-- ASMAP Raqami -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-mono font-bold text-slate-900 dark:text-white text-sm">
                                        <?= htmlspecialchars($u['asmap_number']) ?>
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold mt-1 <?= $u['status'] === 'active' ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800' : 'bg-slate-100 text-slate-600' ?>">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        <?= htmlspecialchars($u['status_label']) ?>
                                    </span>
                                </td>

                                <!-- Kompaniya (global rejimda) -->
                                <?php if (!$company): ?>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="text-xs font-semibold text-slate-800 dark:text-slate-200">
                                            <?= htmlspecialchars($u['company_name']) ?>
                                        </div>
                                        <div class="text-[11px] text-slate-400 font-mono">STIR: <?= htmlspecialchars($u['company_inn'] ?? '—') ?></div>
                                    </td>
                                <?php endif; ?>

                                <!-- Haydovchi -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-bold text-slate-900 dark:text-white text-sm">
                                        <?= htmlspecialchars($u['driver_full_name']) ?>
                                    </div>
                                    <div class="text-xs text-blue-600 dark:text-blue-400 font-medium mt-0.5">
                                        <?= htmlspecialchars($u['driver_short_name']) ?> &bull; <span class="font-mono text-slate-500 dark:text-slate-400"><?= htmlspecialchars($u['driver_passport']) ?></span>
                                    </div>
                                </td>

                                <!-- Tortuvchi / Asosiy Mashina -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono-plate font-bold text-xs px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                                            <?= htmlspecialchars($u['vehicle_plate']) ?>
                                        </span>
                                        <span class="text-xs font-medium text-slate-600 dark:text-slate-300"><?= htmlspecialchars($u['vehicle_model']) ?></span>
                                    </div>
                                    <div class="mt-1 text-[11px]">
                                        <?php if ($u['vehicle_is_balance']): ?>
                                            <span class="inline-flex items-center gap-1 text-emerald-700 dark:text-emerald-400 font-medium">
                                                <span>✅</span> Balansda
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 text-amber-700 dark:text-amber-400 font-medium" title="Arenda: <?= htmlspecialchars($u['vehicle_lease_number'] ?? '') ?> (<?= $u['vehicle_lease_end_date'] ?? '' ?> gacha)">
                                                <span>📄 Arenda:</span> <strong class="font-mono"><?= htmlspecialchars($u['vehicle_lease_number'] ?? '—') ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Yarim tirkama / Tirkama -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <?php if (!empty($u['trailer_plate'])): ?>
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono-plate font-bold text-xs px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                                                <?= htmlspecialchars($u['trailer_plate']) ?>
                                            </span>
                                            <span class="text-xs font-medium text-slate-600 dark:text-slate-300"><?= htmlspecialchars($u['trailer_model']) ?></span>
                                        </div>
                                        <div class="mt-1 text-[11px]">
                                            <?php if ($u['trailer_is_balance']): ?>
                                                <span class="inline-flex items-center gap-1 text-emerald-700 dark:text-emerald-400 font-medium">
                                                    <span>✅</span> Balansda
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1 text-amber-700 dark:text-amber-400 font-medium" title="Arenda: <?= htmlspecialchars($u['trailer_lease_number'] ?? '') ?>">
                                                    <span>📄 Arenda:</span> <strong class="font-mono"><?= htmlspecialchars($u['trailer_lease_number'] ?? '—') ?></strong>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-xs text-slate-400 italic">Mavjud emas (Faqat mashina)</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Holat & Muddatlar -->
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="space-y-1">
                                        <?php if ($vLic): ?>
                                            <div class="text-[11px] flex items-center gap-1">
                                                <span class="text-slate-400">Litsenziya:</span>
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold <?= $vLic['badge_class'] ?>">
                                                    <?= $vLic['short_label'] ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($vLease): ?>
                                            <div class="text-[11px] flex items-center gap-1">
                                                <span class="text-slate-400">Arenda:</span>
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold <?= $vLease['badge_class'] ?>">
                                                    <?= $vLease['short_label'] ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($trLic): ?>
                                            <div class="text-[11px] flex items-center gap-1">
                                                <span class="text-slate-400">Tirkama litsenziyasi:</span>
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold <?= $trLic['badge_class'] ?>">
                                                    <?= $trLic['short_label'] ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($trLease): ?>
                                            <div class="text-[11px] flex items-center gap-1">
                                                <span class="text-slate-400">Tirkama arendasi:</span>
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold <?= $trLease['badge_class'] ?>">
                                                    <?= $trLease['short_label'] ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($trCust): ?>
                                            <div class="text-[11px] flex items-center gap-1">
                                                <span class="text-slate-400">Bojxona:</span>
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold <?= $trCust['badge_class'] ?>">
                                                    <?= $trCust['short_label'] ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Amallar -->
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" 
                                                onclick="window.showAsmapDetail(<?= $u['id'] ?>)" 
                                                class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium transition"
                                                title="Batafsil ma'lumotlar">
                                            Ko'rish
                                        </button>

                                        <button type="button" 
                                                onclick="window.openEditAsmapModal(<?= $u['id'] ?>)" 
                                                class="px-3 py-1.5 rounded-lg bg-blue-50 dark:bg-blue-950/60 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-blue-700 dark:text-blue-300 text-xs font-semibold transition flex items-center gap-1"
                                                title="Biriktirilgan haydovchi, mashina yoki arendani o'zgartirish">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            O'zgartirish
                                        </button>
                                        
                                        <form action="/asmap/<?= $u['id'] ?>/delete" method="POST" onsubmit="return confirm('Haqiqatan ham bu ASMAP birligini o\'chirmoqchimisiz?');" class="inline">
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

<!-- Biriktirilganlarni o'zgartirish Modali (Reassign / Edit Modal) -->
<div id="editAsmapModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 dark:bg-black/75 backdrop-blur-sm" onclick="window.closeEditAsmapModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-slate-100 dark:border-slate-800 p-6 sm:p-7" id="editAsmapModalContent">
            <div class="text-center py-8 text-slate-400">Yuklanmoqda...</div>
        </div>
    </div>
</div>

<script>
window.closeEditAsmapModal = function() {
    document.getElementById('editAsmapModal').classList.add('hidden');
};

const asmapStatuses = <?= \App\Core\View::js(\App\Models\Asmap::STATUSES) ?>;

// Bazadagi yyyy-mm-dd sanani formadagi dd-mm-yyyy ko'rinishiga o'tkazadi
function toDisplayDate(value) {
    return value ? value.slice(0, 10).split('-').reverse().join('-') : '';
}

window.openEditAsmapModal = async function(asmapId) {
    const modal = document.getElementById('editAsmapModal');
    const container = document.getElementById('editAsmapModalContent');
    modal.classList.remove('hidden');
    container.innerHTML = '<div class="text-center py-12 text-slate-500 dark:text-slate-400 text-sm">Ma\'lumotlar yuklanmoqda...</div>';

    try {
        const res = await fetch('/asmap/' + asmapId + '/edit', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = window.escDeep(await res.json());
        if (!data.success || !data.unit) {
            container.innerHTML = '<div class="text-center text-rose-500 py-6">Ma\'lumotlarni yuklab bo\'lmadi.</div>';
            return;
        }

        const u = data.unit;
        const drivers = data.drivers || [];
        const vehicles = data.vehicles || [];
        const semiTrailers = data.semiTrailers || [];

        container.innerHTML = `
            <form id="editAsmapForm" action="/asmap/${u.id}/update" method="POST" onsubmit="window.submitEditAsmap(event, ${u.id})">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Biriktirilgan vositalarni o'zgartirish</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">ASMAP: <strong>${u.asmap_number}</strong> &bull; ${u.company_name}</p>
                    </div>
                    <button type="button" onclick="window.closeEditAsmapModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 text-sm">
                    <!-- Haydovchini almashtirish -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
                            Biriktirilgan Haydovchi <span class="text-rose-500">*</span>
                        </label>
                        <select name="driver_id" required class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            ${drivers.map(d => `
                                <option value="${d.id}" ${d.id == u.driver_id ? 'selected' : ''}>
                                    ${d.full_name} (${d.short_name}) &bull; Pasport: ${d.passport_series}
                                </option>
                            `).join('')}
                        </select>
                    </div>

                    <!-- Asosiy mashina (Tortuvchi) -->
                    <div class="p-4 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                                Asosiy Mashina <span class="text-rose-500">*</span>
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700 dark:text-slate-300">
                                <input type="checkbox" name="vehicle_is_balance" value="1" id="edit_vehicle_is_balance" ${u.vehicle_is_balance ? 'checked' : ''} onchange="window.toggleEditVehicleLease(this.checked)" class="w-4 h-4 text-blue-600 rounded">
                                <span>Korxona balansida</span>
                            </label>
                        </div>
                        <select name="vehicle_id" id="edit_vehicle_id" required class="w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            ${vehicles.map(v => `
                                <option value="${v.id}" ${v.id == u.vehicle_id ? 'selected' : ''}>
                                    [${v.type}] ${v.plate_number} — ${v.model}
                                </option>
                            `).join('')}
                        </select>

                        <!-- Arenda maydonlari -->
                        <div id="edit_vehicle_lease_box" class="${u.vehicle_is_balance ? 'hidden' : ''} grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 border-t border-slate-200 dark:border-slate-700">
                            <div>
                                <label class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">Arenda raqami:</label>
                                <input type="text" name="vehicle_lease_number" data-format="lease" value="${u.vehicle_lease_number || ''}" placeholder="Masalan: Аsh 1321517" class="w-full px-2.5 py-1.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">Olingan sana:</label>
                                <input type="text" name="vehicle_lease_start_date" data-format="date" value="${toDisplayDate(u.vehicle_lease_start_date)}" placeholder="dd-mm-yyyy" class="date-input w-full px-2.5 py-1.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">Tugash sanasi:</label>
                                <input type="text" name="vehicle_lease_end_date" data-format="date" value="${toDisplayDate(u.vehicle_lease_end_date)}" placeholder="dd-mm-yyyy" class="date-input w-full px-2.5 py-1.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                            </div>
                        </div>
                    </div>

                    <!-- Yarim tirkama -->
                    <div class="p-4 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                                Yarim tirkama
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700 dark:text-slate-300">
                                <input type="checkbox" name="trailer_is_balance" value="1" id="edit_trailer_is_balance" ${u.trailer_is_balance ? 'checked' : ''} onchange="window.toggleEditTrailerLease(this.checked)" class="w-4 h-4 text-blue-600 rounded">
                                <span>Korxona balansida</span>
                            </label>
                        </div>
                        <select name="trailer_id" id="edit_trailer_id" class="w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Tirkamasiz --</option>
                            ${semiTrailers.map(tr => `
                                <option value="${tr.id}" ${tr.id == u.trailer_id ? 'selected' : ''}>
                                    [${tr.type}] ${tr.plate_number} — ${tr.model}
                                </option>
                            `).join('')}
                        </select>

                        <!-- Tirkama arenda maydonlari -->
                        <div id="edit_trailer_lease_box" class="${u.trailer_is_balance ? 'hidden' : ''} grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 border-t border-slate-200 dark:border-slate-700">
                            <div>
                                <label class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">Arenda raqami:</label>
                                <input type="text" name="trailer_lease_number" data-format="lease" value="${u.trailer_lease_number || ''}" placeholder="Masalan: Аsh 9982314" class="w-full px-2.5 py-1.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">Olingan sana:</label>
                                <input type="text" name="trailer_lease_start_date" data-format="date" value="${toDisplayDate(u.trailer_lease_start_date)}" placeholder="dd-mm-yyyy" class="date-input w-full px-2.5 py-1.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">Tugash sanasi:</label>
                                <input type="text" name="trailer_lease_end_date" data-format="date" value="${toDisplayDate(u.trailer_lease_end_date)}" placeholder="dd-mm-yyyy" class="date-input w-full px-2.5 py-1.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                            </div>
                        </div>
                    </div>

                    <!-- Holati -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">Holati</label>
                        <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            ${Object.entries(asmapStatuses).map(([key, label]) => `<option value="${key}" ${key === u.status ? 'selected' : ''}>${window.esc(label)}</option>`).join('')}
                        </select>
                    </div>

                    <!-- Izohlar -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">Qo'shimcha izoh / Reys yo'nalishi</label>
                        <input type="text" name="notes" value="${u.notes || ''}" placeholder="Masalan: Toshkent-Almati yo'nalishi" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100">
                    </div>
                </div>

                <div id="editAsmapErrors" class="hidden mt-4 p-3 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 rounded-xl text-xs space-y-1"></div>

                <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-3">
                    <button type="button" onclick="window.closeEditAsmapModal()" class="px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-medium rounded-xl transition">
                        Bekor qilish
                    </button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                        Saqlash va Yangilash
                    </button>
                </div>
            </form>
        `;

        if (window.initInputMasks) {
            window.initInputMasks();
        }
    } catch (err) {
        container.innerHTML = '<div class="text-center text-rose-500 py-6">Xatolik yuz berdi.</div>';
    }
};

window.toggleEditVehicleLease = function(isBalance) {
    const box = document.getElementById('edit_vehicle_lease_box');
    if (box) {
        if (isBalance) box.classList.add('hidden');
        else box.classList.remove('hidden');
    }
};

window.toggleEditTrailerLease = function(isBalance) {
    const box = document.getElementById('edit_trailer_lease_box');
    if (box) {
        if (isBalance) box.classList.add('hidden');
        else box.classList.remove('hidden');
    }
};

window.submitEditAsmap = async function(e, id) {
    e.preventDefault();
    const form = document.getElementById('editAsmapForm');
    const formData = new FormData(form);

    try {
        const res = await fetch('/asmap/' + id + '/update', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        });
        const data = await res.json();
        if (data.success) {
            window.location.reload();
        } else {
            const box = document.getElementById('editAsmapErrors');
            const errors = Object.values(data.errors || {});
            box.innerHTML = (errors.length ? errors : [data.message || data.error || 'Xatolik yuz berdi'])
                .map(text => `<div>${window.esc(text)}</div>`).join('');
            box.classList.remove('hidden');
        }
    } catch (err) {
        form.submit();
    }
};
</script>
