<?php
use App\Models\Company;

$allCompanies = Company::all();
$currentSelectedId = $_SESSION['selected_company_id'] ?? null;
?>
<!-- Kompaniya tanlash va qo'shish Modali -->
<div id="companyModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop overlay -->
    <div class="fixed inset-0 bg-slate-900/60 dark:bg-black/75 backdrop-blur-sm transition-opacity" onclick="window.closeCompanyModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-slate-100 dark:border-slate-800">
            
            <!-- Modal Header -->
            <div class="bg-slate-50 dark:bg-slate-800/80 px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-slate-800 dark:text-slate-100" id="companyModalTitle">Kompaniyani tanlang</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5" id="companyModalSubtitle">Mashinalar va haydovchilarni filtrlash uchun kompaniya tanlang</p>
                </div>
                <button type="button" onclick="window.closeCompanyModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-lg hover:bg-slate-200/60 dark:hover:bg-slate-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6">
                <!-- Qidiruv inputi va Barcha kompaniyalar tugmasi -->
                <div class="flex items-center gap-2 mb-4">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" 
                               id="companySearchInput" 
                               oninput="window.filterCompanies(this.value)"
                               placeholder="Kompaniya nomi yoki STIR..." 
                               class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    <!-- Barcha kompaniyalarni tanlash (filterni bekor qilish) -->
                    <form action="/companies/clear" method="POST">
                        <button type="submit" 
                                class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition-all whitespace-nowrap <?= empty($currentSelectedId) ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700' ?>">
                            Barcha kompaniyalar
                        </button>
                    </form>
                </div>

                <!-- Kompaniyalar ro'yxati -->
                <div class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2 px-1">
                    Mavjud kompaniyalar
                </div>
                <div id="companyListContainer" class="max-h-56 overflow-y-auto space-y-2 pr-1">
                    <?php if (empty($allCompanies)): ?>
                        <div class="text-center py-6 text-slate-400 text-sm" id="emptyCompanyMsg">
                            Hech qanday kompaniya topilmadi.
                        </div>
                    <?php else: ?>
                        <?php foreach ($allCompanies as $comp): ?>
                            <?php $isSelected = ($currentSelectedId == $comp['id']); ?>
                            <form action="/companies/select" method="POST" class="company-item block" data-name="<?= htmlspecialchars(strtolower($comp['name'] . ' ' . ($comp['inn'] ?? ''))) ?>">
                                <input type="hidden" name="company_id" value="<?= $comp['id'] ?>">
                                <button type="submit" 
                                        class="w-full flex items-center justify-between p-3 rounded-xl border text-left transition-all duration-150 <?= $isSelected ? 'bg-blue-50 dark:bg-blue-950/60 border-blue-200 dark:border-blue-800 text-blue-900 dark:text-blue-100 ring-1 ring-blue-500/20' : 'bg-white dark:bg-slate-800/80 hover:bg-slate-50 dark:hover:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200' ?>">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm <?= $isSelected ? 'bg-blue-600 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300' ?>">
                                            <?= mb_substr($comp['name'], 0, 1) ?>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-sm text-slate-900 dark:text-slate-100"><?= htmlspecialchars($comp['name']) ?></div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-2 mt-0.5">
                                                <span>🚛 <?= $comp['vehicle_count'] ?> mashina</span>
                                                <span>&bull;</span>
                                                <span>👨‍✈️ <?= $comp['driver_count'] ?? 0 ?> haydovchi</span>
                                                <?php if (!empty($comp['inn'])): ?>
                                                    <span>&bull;</span>
                                                    <span>STIR: <?= htmlspecialchars($comp['inn']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <?php if ($isSelected): ?>
                                        <span class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 dark:text-blue-400 bg-white dark:bg-slate-900 px-2.5 py-1 rounded-md border border-blue-200 dark:border-blue-800 shadow-xs">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Tanlangan
                                        </span>
                                    <?php else: ?>
                                        <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 group-hover:text-blue-600">
                                            Tanlash &rarr;
                                        </span>
                                    <?php endif; ?>
                                </button>
                            </form>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Qidiruv natijasi bo'sh bo'lganda ko'rinadigan xabar -->
                <div id="noMatchMsg" class="hidden text-center py-6 text-slate-400 text-sm">
                    Kiritilgan so'rov bo'yicha kompaniya topilmadi.
                </div>

                <!-- Yangi kompaniya qo'shish qismi (Tugma va To'liq Forma) -->
                <div class="mt-5 pt-4 border-t border-slate-200 dark:border-slate-800">
                    <div id="addCompanyToggleBox">
                        <button type="button" 
                                onclick="window.toggleAddCompanyForm(true)" 
                                class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-dashed border-blue-400 dark:border-blue-600 bg-blue-50/50 dark:bg-blue-950/30 hover:bg-blue-50 dark:hover:bg-blue-950/50 text-blue-700 dark:text-blue-300 font-medium text-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>+ Yangi kompaniya qo'shish (to'liq rekvizitlar)</span>
                        </button>
                    </div>

                    <!-- Yangi kompaniya formasi -->
                    <form id="newCompanyForm" action="/companies" method="POST" class="hidden space-y-4 bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-200">Yangi korxona ma'lumotlari</span>
                            <button type="button" onclick="window.toggleAddCompanyForm(false)" class="text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
                                Yopish
                            </button>
                        </div>

                        <!-- 1-qator: Nomi va STIR -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="sm:col-span-2">
                                <label for="companyNameInput" class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    Korxona nomi <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       id="companyNameInput" 
                                       name="name" 
                                       required 
                                       placeholder="Masalan: Silk Road Logistics MCHJ" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    Tashkilot STIRi (INN)
                                </label>
                                <input type="text" 
                                       name="inn" 
                                       maxlength="9"
                                       data-format="inn"
                                       pattern="[0-9]{9}"
                                       placeholder="301234567" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-sm font-mono text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <!-- 2-qator: Bank nomi, Hisobraqam va MFO -->
                        <div class="grid grid-cols-1 sm:grid-cols-6 gap-3">
                            <div class="sm:col-span-3">
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    Bank hisobraqami (20 xonali)
                                </label>
                                <input type="text" 
                                       name="bank_account" 
                                       maxlength="20"
                                       data-format="account"
                                       placeholder="20208000900123456001" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-sm font-mono text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    Bank nomi
                                </label>
                                <input type="text" 
                                       name="bank_name" 
                                       placeholder="SQB Yunusobod filiali" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="sm:col-span-1">
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    MFO kodi
                                </label>
                                <input type="text" 
                                       name="mfo" 
                                       maxlength="5"
                                       data-format="mfo"
                                       placeholder="00440" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-sm font-mono text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <div>
                            <label for="companyAddressInput" class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Yuridik manzili
                            </label>
                            <input type="text" 
                                   id="companyAddressInput" 
                                   name="address" 
                                   placeholder="Farg'ona viloyati, Quva tumani, Navoiy ko'chasi 15-uy" 
                                   class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- 3-qator: Rahbar va Mas'ul shaxs -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    Rahbar (F.I.Sh)
                                </label>
                                <input type="text" 
                                       name="director_name" 
                                       placeholder="Aliyev Valijon Rustamovich" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    Mas'ul shaxs (F.I.Sh)
                                </label>
                                <input type="text" 
                                       name="contact_person" 
                                       placeholder="Usmonov Jamshid Akmalovich" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <!-- 4-qator: Telefon va Email -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    Korxona telefon raqami
                                </label>
                                <input type="text" 
                                       name="phone" 
                                       data-format="phone"
                                       placeholder="+998 90 123 45 67" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    Korxona emaili
                                </label>
                                <input type="email" 
                                       name="email" 
                                       placeholder="info@logistics.uz" 
                                       class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-200 dark:border-slate-700">
                            <button type="button" onclick="window.toggleAddCompanyForm(false)" class="px-3 py-1.5 text-xs font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg transition">
                                Bekor qilish
                            </button>
                            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">
                                Saqlash va Tanlash
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
window.openCompanyModal = function(customNotice) {
    const modal = document.getElementById('companyModal');
    modal.classList.remove('hidden');
    if (customNotice) {
        document.getElementById('companyModalSubtitle').textContent = customNotice;
    }
    setTimeout(() => {
        const search = document.getElementById('companySearchInput');
        if (search) search.focus();
    }, 100);
};

window.closeCompanyModal = function() {
    document.getElementById('companyModal').classList.add('hidden');
    window.toggleAddCompanyForm(false);
};

window.toggleAddCompanyForm = function(show) {
    const form = document.getElementById('newCompanyForm');
    const toggleBox = document.getElementById('addCompanyToggleBox');
    if (show) {
        form.classList.remove('hidden');
        toggleBox.classList.add('hidden');
        document.getElementById('companyNameInput').focus();
    } else {
        form.classList.add('hidden');
        toggleBox.classList.remove('hidden');
    }
};

window.filterCompanies = function(query) {
    const q = query.trim().toLowerCase();
    const items = document.querySelectorAll('.company-item');
    let visibleCount = 0;

    items.forEach(el => {
        const name = el.getAttribute('data-name') || '';
        if (!q || name.includes(q)) {
            el.classList.remove('hidden');
            visibleCount++;
        } else {
            el.classList.add('hidden');
        }
    });

    const noMatch = document.getElementById('noMatchMsg');
    if (noMatch) {
        if (visibleCount === 0 && items.length > 0) {
            noMatch.classList.remove('hidden');
        } else {
            noMatch.classList.add('hidden');
        }
    }
};
</script>
