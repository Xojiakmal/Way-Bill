<!DOCTYPE html>
<html lang="uz" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'WayBill Platform') ?> — Yuk tashish va chegara nazorati</title>
    <!-- Dark Mode erta yuklash (FOUC oldini olish) -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .font-mono-plate {
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: 0.05em;
        }
        /* Maxsus aylantirish panellari */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(241, 245, 249, 0.5);
        }
        .dark ::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.5);
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .dark ::-webkit-scrollbar-thumb {
            background: #334155;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="h-full antialiased text-slate-800 dark:text-slate-100 bg-slate-100 dark:bg-slate-950 flex overflow-hidden transition-colors">

    <!-- Chap tomonda Sidebar -->
    <?php \App\Core\View::partial('sidebar'); ?>

    <!-- O'ng tomonda Asosiy Kontent hududi -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Yuqori Header -->
        <?php \App\Core\View::partial('header', ['title' => $title ?? 'Boshqaruv paneli']); ?>
        <?php if (!\App\Core\Auth::enabled()): ?>
            <div class="px-6 py-2.5 bg-rose-600 text-white text-sm font-medium" role="alert">Parol o'rnatilmagan: tarmoqdagi har kim bu ma'lumotlarni ko'ra oladi. O'rnatish: <code>docker exec -it waybill_platform php bin/set_password.php</code></div>
        <?php endif; ?>

        <!-- Flash xabarlar (Alerts) -->
        <div class="px-8 pt-4">
            <?php if (!empty($flashSuccess)): ?>
                <div class="mb-3 flex items-center gap-3 p-4 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 rounded-xl text-sm shadow-xs animate-fade-in">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1 font-medium"><?= \App\Core\View::flashHtml($flashSuccess) ?></div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            <?php endif; ?>

            <?php if (!empty($flashError)): ?>
                <div class="mb-3 flex items-center gap-3 p-4 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 rounded-xl text-sm shadow-xs">
                    <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1 font-medium"><?= \App\Core\View::flashHtml($flashError) ?></div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            <?php endif; ?>

            <?php if (!empty($flashInfo)): ?>
                <div class="mb-3 flex items-center gap-3 p-4 bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800 text-blue-800 dark:text-blue-200 rounded-xl text-sm shadow-xs">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1 font-medium"><?= \App\Core\View::flashHtml($flashInfo) ?></div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-blue-500 hover:text-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Asosiy sahifa kontenti -->
        <main class="flex-1 overflow-y-auto px-8 py-6">
            <div class="max-w-7xl mx-auto">
                <?= $content ?>
            </div>
        </main>
    </div>

    <!-- Kompaniya tanlash modali -->
    <?php \App\Core\View::partial('company_modal'); ?>

    <!-- Mashina ma'lumotlarini batafsil ko'rish modali -->
    <div id="vehicleDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 dark:bg-black/70 backdrop-blur-sm" onclick="window.closeVehicleDetailModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-slate-100 dark:border-slate-800 p-6" id="vehicleDetailContent">
                <div class="text-center py-8 text-slate-400">Yuklanmoqda...</div>
            </div>
        </div>
    </div>

    <!-- Haydovchi ma'lumotlarini batafsil ko'rish modali -->
    <div id="driverDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 dark:bg-black/70 backdrop-blur-sm" onclick="window.closeDriverDetailModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-slate-100 dark:border-slate-800 p-6" id="driverDetailContent">
                <div class="text-center py-8 text-slate-400">Yuklanmoqda...</div>
            </div>
        </div>
    </div>

    <!-- ASMAP birligi ma'lumotlarini batafsil ko'rish modali -->
    <div id="asmapDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 dark:bg-black/70 backdrop-blur-sm" onclick="window.closeAsmapDetailModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-slate-100 dark:border-slate-800 p-6 sm:p-7" id="asmapDetailContent">
                <div class="text-center py-8 text-slate-400">Yuklanmoqda...</div>
            </div>
        </div>
    </div>

    <script>
    // innerHTML ga qo'yiladigan har qanday ma'lumot shu funksiyalardan o'tadi
    window.esc = function(value) {
        return String(value ?? '').replace(/[&<>"']/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]));
    };
    window.escDeep = function(value) {
        if (typeof value === 'string') return window.esc(value);
        if (Array.isArray(value)) return value.map(window.escDeep);
        if (value && typeof value === 'object') {
            return Object.fromEntries(Object.entries(value).map(([k, v]) => [k, window.escDeep(v)]));
        }
        return value;
    };

    // Xatodan keyin formani oldingi qiymatlar bilan to'ldiradi (hidden maydonlar va comboboxlar alohida tiklanadi)
    window.restoreForm = function(form, old) {
        if (!form || !old) return;
        Array.from(form.elements).forEach(el => {
            if (!el.name || el.type === 'hidden' || el.type === 'file') return;
            if (el.type === 'checkbox') {
                el.checked = el.name in old;
            } else if (el.type === 'radio') {
                if (el.name in old) el.checked = (el.value === String(old[el.name]));
            } else if (el.name in old) {
                el.value = old[el.name] ?? '';
            }
        });
    };

    // Dark mode boshqaruvi
    window.toggleDarkMode = function() {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.theme = isDark ? 'dark' : 'light';
        updateThemeIcons();
    };

    function updateThemeIcons() {
        const isDark = document.documentElement.classList.contains('dark');
        const sun = document.getElementById('themeIconSun');
        const moon = document.getElementById('themeIconMoon');
        if (sun && moon) {
            if (isDark) {
                sun.classList.remove('hidden');
                moon.classList.add('hidden');
            } else {
                sun.classList.add('hidden');
                moon.classList.remove('hidden');
            }
        }
    }
    document.addEventListener('DOMContentLoaded', updateThemeIcons);

    // Mashina modali
    window.closeVehicleDetailModal = function() {
        document.getElementById('vehicleDetailModal').classList.add('hidden');
    };

    window.showVehicleDetail = async function(vehicleId) {
        const modal = document.getElementById('vehicleDetailModal');
        const container = document.getElementById('vehicleDetailContent');
        modal.classList.remove('hidden');
        container.innerHTML = '<div class="text-center py-12 text-slate-500 dark:text-slate-400 text-sm">Ma\'lumotlar yuklanmoqda...</div>';

        try {
            const res = await fetch('/vehicles/' + vehicleId);
            const data = await res.json();
            if (!data.success || !data.vehicle) {
                container.innerHTML = '<div class="text-center text-rose-500 py-6">Mashina ma\'lumotlarini yuklab bo\'lmadi.</div>';
                return;
            }

            const v = window.escDeep(data.vehicle);
            const isTractor = (v.type === 'Tortuvchi');

            container.innerHTML = `
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4 mb-4">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-300 mb-1">${v.type}</span>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white font-mono-plate">${v.plate_number}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">${v.company_name} — ${v.model}</p>
                    </div>
                    <button type="button" onclick="window.closeVehicleDetailModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 text-sm">
                    <div class="bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">1. Asosiy ma'lumotlar</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Rusumi:</span><span class="font-medium text-slate-800 dark:text-slate-200">${v.model}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Transport seriya raqami (VIN):</span><span class="font-mono text-xs font-medium text-slate-800 dark:text-slate-200">${v.serial_number}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Texpasport bergan organ:</span><span class="font-medium text-slate-800 dark:text-slate-200">${v.passport_issuer}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Texpasport berilgan sana:</span><span class="font-medium text-slate-800 dark:text-slate-200">${v.passport_date}</span></div>
                        </div>
                    </div>

                    <div class="bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">2. Litsenziya ma'lumotlari</h4>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold ${v.license_status ? v.license_status.badge_class : ''}">
                                ${v.license_status ? v.license_status.label : ''}
                            </span>
                        </div>
                        <div class="grid grid-cols-3 gap-3">
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Litsenziya raqami:</span><span class="font-medium text-slate-800 dark:text-slate-200">${v.license_number}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Olingan sana:</span><span class="font-medium text-slate-800 dark:text-slate-200">${v.license_start_date}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Tugash sanasi:</span><span class="font-medium text-slate-800 dark:text-slate-200">${v.license_end_date}</span></div>
                        </div>
                    </div>

                    ${!isTractor ? `
                        <div class="bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">3. Bojxona tasdig'i</h4>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold ${v.customs_status ? v.customs_status.badge_class : ''}">
                                    ${v.customs_status ? v.customs_status.label : ''}
                                </span>
                            </div>
                            <div class="grid grid-cols-3 gap-3">
                                <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Tasdiq raqami:</span><span class="font-medium text-slate-800 dark:text-slate-200">${v.customs_number || '—'}</span></div>
                                <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Olingan sana:</span><span class="font-medium text-slate-800 dark:text-slate-200">${v.customs_start_date || '—'}</span></div>
                                <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Tugash sanasi:</span><span class="font-medium text-slate-800 dark:text-slate-200">${v.customs_end_date || '—'}</span></div>
                            </div>
                        </div>

                        <div class="bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">4. Tirkama parametrlari</h4>
                            <div class="grid grid-cols-2 gap-3">
                                <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Maksimal yuk og'irligi:</span><span class="font-bold text-slate-800 dark:text-slate-200">${v.max_weight} tonna</span></div>
                                <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Maksimal yuk sig'imi:</span><span class="font-bold text-slate-800 dark:text-slate-200">${v.max_volume} m³</span></div>
                            </div>
                        </div>
                    ` : ''}
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="button" onclick="window.closeVehicleDetailModal()" class="px-5 py-2 bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-medium rounded-xl text-sm transition">
                        Yopish
                    </button>
                </div>
            `;
        } catch (err) {
            container.innerHTML = '<div class="text-center text-rose-500 py-6">Xatolik yuz berdi.</div>';
        }
    };

    // Haydovchi modali
    window.closeDriverDetailModal = function() {
        document.getElementById('driverDetailModal').classList.add('hidden');
    };

    window.showDriverDetail = async function(driverId) {
        const modal = document.getElementById('driverDetailModal');
        const container = document.getElementById('driverDetailContent');
        modal.classList.remove('hidden');
        container.innerHTML = '<div class="text-center py-12 text-slate-500 dark:text-slate-400 text-sm">Ma\'lumotlar yuklanmoqda...</div>';

        try {
            const res = await fetch('/drivers/' + driverId);
            const data = await res.json();
            if (!data.success || !data.driver) {
                container.innerHTML = '<div class="text-center text-rose-500 py-6">Haydovchi ma\'lumotlarini yuklab bo\'lmadi.</div>';
                return;
            }

            const d = window.escDeep(data.driver);

            container.innerHTML = `
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-blue-600/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-lg">
                            ${d.short_name ? d.short_name.substring(0, 2) : 'H'}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">${d.full_name}</h3>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-mono">${Number(d.contract_seq_number) ? '№ ' + d.contract_seq_number : 'Shartnoma yo\'q'}</span>
                            </div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">${d.company_name ? d.company_name : 'Mustaqil / Barcha kompaniyalar'} &bull; Qisqacha: <strong>${d.short_name}</strong></p>
                        </div>
                    </div>
                    <button type="button" onclick="window.closeDriverDetailModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 text-sm">
                    <!-- Pasport ma'lumotlari -->
                    <div class="bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">1. Shaxsiy va Pasport ma'lumotlari</h4>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Pasport seriya va raqam:</span><span class="font-mono font-bold text-slate-900 dark:text-white">${d.passport_series}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Berilgan sana:</span><span class="font-medium text-slate-800 dark:text-slate-200">${d.passport_date}</span></div>
                            <div class="sm:col-span-1"><span class="text-slate-500 dark:text-slate-400 text-xs block">Bergan organ:</span><span class="font-medium text-slate-800 dark:text-slate-200">${d.passport_issuer}</span></div>
                            <div class="sm:col-span-3"><span class="text-slate-500 dark:text-slate-400 text-xs block">Yashash manzili:</span><span class="font-medium text-slate-800 dark:text-slate-200">${d.region}, ${d.district}, ${d.address}</span></div>
                        </div>
                    </div>

                    <!-- Biriktirilgan transport vositalari -->
                    <div class="bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">2. Biriktirilgan transport vositalari</h4>
                        ${d.has_no_vehicle ? `
                            <div class="p-3 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 rounded-lg text-amber-800 dark:text-amber-200 text-xs flex items-center gap-2">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>Ushbu haydovchiga transport vositasi biriktirilmagan (Mashinasiz kiritilgan).</span>
                            </div>
                        ` : `
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="p-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl">
                                    <span class="text-[11px] font-bold text-blue-600 dark:text-blue-400 block mb-1">TORTUVCHI:</span>
                                    <div class="font-mono-plate text-sm font-bold text-slate-900 dark:text-white">${d.tractor_plate || 'Kiritilmagan'}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">${d.tractor_model || '—'}</div>
                                </div>
                                <div class="p-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl">
                                    <span class="text-[11px] font-bold text-emerald-600 dark:text-emerald-400 block mb-1">TIRKAMA / YARIM TIRKAMA:</span>
                                    <div class="font-mono-plate text-sm font-bold text-slate-900 dark:text-white">${d.trailer_plate || 'Kiritilmagan'}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">${d.trailer_model || '—'}</div>
                                </div>
                            </div>
                        `}
                    </div>

                    <!-- Shartnoma ma'lumotlari -->
                    <div class="bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">3. Shartnoma ma'lumotlari</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Mehnat shartnomasi tartib raqami:</span><span class="font-bold text-blue-600 dark:text-blue-400 text-base">${Number(d.contract_seq_number) ? '№ ' + d.contract_seq_number : 'Shartnoma yo\'q'}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 text-xs block">Ijara shartnomasi raqami:</span><span class="font-medium text-slate-800 dark:text-slate-200">${d.lease_contract_number || '—'}</span></div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="button" onclick="window.closeDriverDetailModal()" class="px-5 py-2 bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-medium rounded-xl text-sm transition">
                        Yopish
                    </button>
                </div>
            `;
        } catch (err) {
            container.innerHTML = '<div class="text-center text-rose-500 py-6">Xatolik yuz berdi.</div>';
        }
    };

    // ASMAP modali
    window.closeAsmapDetailModal = function() {
        document.getElementById('asmapDetailModal').classList.add('hidden');
    };

    window.showAsmapDetail = async function(asmapId) {
        const modal = document.getElementById('asmapDetailModal');
        const container = document.getElementById('asmapDetailContent');
        modal.classList.remove('hidden');
        container.innerHTML = '<div class="text-center py-12 text-slate-500 dark:text-slate-400 text-sm">Ma\'lumotlar yuklanmoqda...</div>';

        try {
            const res = await fetch('/asmap/' + asmapId);
            const data = await res.json();
            if (!data.success || !data.unit) {
                container.innerHTML = '<div class="text-center text-rose-500 py-6">ASMAP ma\'lumotlarini yuklab bo\'lmadi.</div>';
                return;
            }

            const u = window.escDeep(data.unit);
            const hasTrailer = !!u.trailer_id;

            container.innerHTML = `
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-600/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-lg">
                            🌐
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white font-mono">${u.asmap_number}</h3>
                                <span class="text-xs px-2.5 py-0.5 rounded-full ${u.status === 'active' ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300' : 'bg-slate-100 dark:bg-slate-800 text-slate-600'} font-semibold">
                                    ${u.status_label || u.status}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">${u.company_name} (STIR: ${u.company_inn || '—'})</p>
                        </div>
                    </div>
                    <button type="button" onclick="window.closeAsmapDetailModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 text-sm">
                    <!-- 1. Haydovchi bloki -->
                    <div class="bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">1. Biriktirilgan Haydovchi</h4>
                            <span class="text-xs font-bold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 px-2 py-0.5 rounded-md">Shartnoma № ${u.driver_contract_seq || '—'}</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div><span class="text-slate-400 text-xs block">F.I.SH:</span><span class="font-bold text-slate-900 dark:text-white">${u.driver_full_name} (${u.driver_short_name})</span></div>
                            <div><span class="text-slate-400 text-xs block">Pasport seriya va raqam:</span><span class="font-mono font-semibold text-slate-800 dark:text-slate-200">${u.driver_passport}</span></div>
                            <div><span class="text-slate-400 text-xs block">Yashash viloyati:</span><span class="font-medium text-slate-800 dark:text-slate-200">${u.driver_region || '—'}</span></div>
                        </div>
                    </div>

                    <!-- 2. Asosiy transport (Tortuvchi / Tirkama) -->
                    <div class="bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">2. Asosiy Transport vositasi (${u.vehicle_type})</h4>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full ${u.vehicle_is_balance ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300'}">
                                ${u.vehicle_is_balance ? '✅ Korxona balansida' : '📄 Ijarada (Arenda)'}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div><span class="text-slate-400 text-xs block">Davlat raqami:</span><span class="font-mono-plate font-bold text-slate-900 dark:text-white">${u.vehicle_plate}</span></div>
                            <div><span class="text-slate-400 text-xs block">Rusumi (Model):</span><span class="font-medium text-slate-800 dark:text-slate-200">${u.vehicle_model}</span></div>
                            <div><span class="text-slate-400 text-xs block">Litsenziya muddati:</span><span class="font-medium text-slate-800 dark:text-slate-200">${u.vehicle_license_end_date || '—'}</span></div>
                            ${!u.vehicle_is_balance ? `
                                <div class="col-span-2 sm:col-span-3 pt-2 mt-1 border-t border-slate-200/80 dark:border-slate-700 flex flex-wrap gap-4 text-xs">
                                    <div><span class="text-slate-400 block">Arenda shartnoma raqami:</span><span class="font-bold text-amber-700 dark:text-amber-300">${u.vehicle_lease_number || '—'}</span></div>
                                    <div><span class="text-slate-400 block">Arenda olingan sana:</span><span class="font-medium">${u.vehicle_lease_start_date || '—'}</span></div>
                                    <div><span class="text-slate-400 block">Arenda tugash sanasi:</span><span class="font-medium">${u.vehicle_lease_end_date || '—'}</span></div>
                                </div>
                            ` : ''}
                        </div>
                    </div>

                    <!-- 3. Yarim tirkama (agar mavjud bo'lsa) -->
                    ${hasTrailer ? `
                        <div class="bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">3. Biriktirilgan Yarim tirkama</h4>
                                <span class="text-xs font-bold px-2 py-0.5 rounded-full ${u.trailer_is_balance ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300'}">
                                    ${u.trailer_is_balance ? '✅ Korxona balansida' : '📄 Ijarada (Arenda)'}
                                </span>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <div><span class="text-slate-400 text-xs block">Davlat raqami:</span><span class="font-mono-plate font-bold text-slate-900 dark:text-white">${u.trailer_plate}</span></div>
                                <div><span class="text-slate-400 text-xs block">Rusumi (Model):</span><span class="font-medium text-slate-800 dark:text-slate-200">${u.trailer_model}</span></div>
                                <div><span class="text-slate-400 text-xs block">Bojxona tasdig'i:</span><span class="font-medium text-slate-800 dark:text-slate-200">${u.trailer_customs_number || '—'} (${u.trailer_customs_end_date || '—'})</span></div>
                                ${!u.trailer_is_balance ? `
                                    <div class="col-span-2 sm:col-span-3 pt-2 mt-1 border-t border-slate-200/80 dark:border-slate-700 flex flex-wrap gap-4 text-xs">
                                        <div><span class="text-slate-400 block">Tirkama arenda raqami:</span><span class="font-bold text-amber-700 dark:text-amber-300">${u.trailer_lease_number || '—'}</span></div>
                                        <div><span class="text-slate-400 block">Arenda olingan sana:</span><span class="font-medium">${u.trailer_lease_start_date || '—'}</span></div>
                                        <div><span class="text-slate-400 block">Arenda tugash sanasi:</span><span class="font-medium">${u.trailer_lease_end_date || '—'}</span></div>
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    ` : ''}

                    ${u.notes ? `
                        <div class="p-3 bg-blue-50/50 dark:bg-blue-950/30 rounded-xl border border-blue-200/60 dark:border-blue-900/40 text-xs text-blue-900 dark:text-blue-200">
                            <strong>Izoh:</strong> ${u.notes}
                        </div>
                    ` : ''}
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="button" onclick="window.closeAsmapDetailModal()" class="px-5 py-2 bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-medium rounded-xl text-sm transition">
                        Yopish
                    </button>
                </div>
            `;
        } catch (err) {
            container.innerHTML = '<div class="text-center text-rose-500 py-6">Xatolik yuz berdi.</div>';
        }
    };
    </script>

    <!-- Global qat'iy Input Mask va formatlash skripti -->
    <?php \App\Core\View::partial('input_masks'); ?>
</body>
</html>

