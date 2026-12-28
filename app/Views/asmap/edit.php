<div class="max-w-4xl mx-auto space-y-6">
    <!-- Yuqori qism / Orqaga qaytish -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="/asmap" class="p-2 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span>ASMAP birligini tahrirlash</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-mono bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                        <?= htmlspecialchars($unit['asmap_number']) ?>
                    </span>
                </h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Korxona: <strong><?= htmlspecialchars($unit['company_name']) ?></strong> &bull; Biriktirilgan vositalarni qayta taqsimlash
                </p>
            </div>
        </div>
    </div>

    <!-- Tahrirlash formasi -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-6">
        <form action="/asmap/<?= $unit['id'] ?>/update" method="POST" class="space-y-6">
            <input type="hidden" name="redirect" value="<?= htmlspecialchars(\App\Core\Response::internalPath((string)($_GET['return'] ?? ''), '/asmap')) ?>">
            <!-- 1. Haydovchi tanlash -->
            <div class="p-4 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-2">
                <label for="driver_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                    Biriktirilgan Haydovchi <span class="text-rose-500">*</span>
                </label>
                <select name="driver_id" id="driver_id" required class="w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <?php foreach ($drivers as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= $d['id'] == $unit['driver_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['full_name']) ?> (<?= htmlspecialchars($d['short_name']) ?>) &bull; Pasport: <?= htmlspecialchars($d['passport_series']) ?> &bull; <?= htmlspecialchars($d['region'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 2. Asosiy transport vositasi (Tortuvchi yoki Tirkama) -->
            <div class="p-5 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 dark:border-slate-700 pb-3">
                    <div>
                        <label for="vehicle_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                            Asosiy Transport vositasi <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Tortuvchi yoki Tirkamani tanlang</p>
                    </div>

                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700">
                        <input type="checkbox" name="vehicle_is_balance" value="1" id="vehicle_is_balance" <?= !empty($unit['vehicle_is_balance']) ? 'checked' : '' ?> onchange="toggleVehicleLease(this.checked)" class="w-4 h-4 text-blue-600 rounded">
                        <span>Korxona balansida</span>
                    </label>
                </div>

                <select name="vehicle_id" id="vehicle_id" required onchange="handleVehicleChange(this)" class="w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <?php foreach ($vehicles as $v): ?>
                        <option value="<?= $v['id'] ?>" data-type="<?= htmlspecialchars($v['type']) ?>" data-paired="<?= htmlspecialchars((string)($v['paired_vehicle_id'] ?? '')) ?>" <?= $v['id'] == $unit['vehicle_id'] ? 'selected' : '' ?>>
                            [<?= htmlspecialchars($v['type']) ?>] <?= htmlspecialchars($v['plate_number']) ?> &bull; <?= htmlspecialchars($v['model']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Asosiy transport arenda bloki -->
                <div id="vehicleLeaseBox" class="<?= !empty($unit['vehicle_is_balance']) ? 'hidden' : '' ?> p-4 bg-amber-50/60 dark:bg-amber-950/30 rounded-xl border border-amber-200 dark:border-amber-800/80 space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400 block">
                        Asosiy mashina ijara (arenda) shartnomasi
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Arenda raqami <span class="text-rose-500">*</span></label>
                            <input type="text" name="vehicle_lease_number" data-format="lease" value="<?= htmlspecialchars($unit['vehicle_lease_number'] ?? '') ?>" placeholder="Аsh 1321517" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Olingan sana <span class="text-rose-500">*</span></label>
                            <input type="text" name="vehicle_lease_start_date" data-format="date" value="<?= !empty($unit['vehicle_lease_start_date']) ? date('d-m-Y', strtotime($unit['vehicle_lease_start_date'])) : '' ?>" placeholder="dd-mm-yyyy" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Tugash sanasi <span class="text-rose-500">*</span></label>
                            <input type="text" name="vehicle_lease_end_date" data-format="date" value="<?= !empty($unit['vehicle_lease_end_date']) ? date('d-m-Y', strtotime($unit['vehicle_lease_end_date'])) : '' ?>" placeholder="dd-mm-yyyy" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Yarim tirkama (Tortuvchi tanlanganda ko'rinadi) -->
            <div id="semiTrailerBox" class="p-5 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 dark:border-slate-700 pb-3">
                    <div>
                        <label for="trailer_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                            Biriktirilgan Yarim tirkama <span class="text-rose-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Tortuvchiga ulanadigan yarim tirkama</p>
                    </div>

                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700">
                        <input type="checkbox" name="trailer_is_balance" value="1" id="trailer_is_balance" <?= !empty($unit['trailer_is_balance']) ? 'checked' : '' ?> onchange="toggleTrailerLease(this.checked)" class="w-4 h-4 text-blue-600 rounded">
                        <span>Korxona balansida</span>
                    </label>
                </div>

                <select name="trailer_id" id="trailer_id" class="w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Yarim tirkamani tanlang --</option>
                    <?php foreach ($semiTrailers as $st): ?>
                        <option value="<?= $st['id'] ?>" <?= $st['id'] == ($unit['trailer_id'] ?? '') ? 'selected' : '' ?>>
                            [<?= htmlspecialchars($st['type']) ?>] <?= htmlspecialchars($st['plate_number']) ?> &bull; <?= htmlspecialchars($st['model']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Yarim tirkama arenda bloki -->
                <div id="trailerLeaseBox" class="<?= !empty($unit['trailer_is_balance']) ? 'hidden' : '' ?> p-4 bg-amber-50/60 dark:bg-amber-950/30 rounded-xl border border-amber-200 dark:border-amber-800/80 space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400 block">
                        Yarim tirkama ijara (arenda) shartnomasi
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Arenda raqami <span class="text-rose-500">*</span></label>
                            <input type="text" name="trailer_lease_number" data-format="lease" value="<?= htmlspecialchars($unit['trailer_lease_number'] ?? '') ?>" placeholder="Аsh 9982314" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Olingan sana <span class="text-rose-500">*</span></label>
                            <input type="text" name="trailer_lease_start_date" data-format="date" value="<?= !empty($unit['trailer_lease_start_date']) ? date('d-m-Y', strtotime($unit['trailer_lease_start_date'])) : '' ?>" placeholder="dd-mm-yyyy" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Tugash sanasi <span class="text-rose-500">*</span></label>
                            <input type="text" name="trailer_lease_end_date" data-format="date" value="<?= !empty($unit['trailer_lease_end_date']) ? date('d-m-Y', strtotime($unit['trailer_lease_end_date'])) : '' ?>" placeholder="dd-mm-yyyy" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg text-xs font-mono">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Holati va Izoh -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-slate-200 dark:border-slate-700">
                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                        Operatsion holati
                    </label>
                    <select name="status" id="status" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100">
                        <?php foreach (\App\Models\Asmap::STATUSES as $key => $label): ?>
                            <option value="<?= $key ?>" <?= $unit['status'] === $key ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                        Qo'shimcha izoh
                    </label>
                    <input type="text" name="notes" id="notes" value="<?= htmlspecialchars($unit['notes'] ?? '') ?>" placeholder="Masalan: Toshkent-Moskva yo'nalishida" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-slate-100">
                </div>
            </div>

            <!-- Tugmalar -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-700">
                <a href="/asmap" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    Bekor qilish
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-semibold shadow-sm transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>O'zgarishlarni saqlash</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleVehicleLease(isBalance) {
    const box = document.getElementById('vehicleLeaseBox');
    if (box) box.classList.toggle('hidden', isBalance);
}

function toggleTrailerLease(isBalance) {
    const box = document.getElementById('trailerLeaseBox');
    if (box) box.classList.toggle('hidden', isBalance);
}

function handleVehicleChange(select) {
    const opt = select.options[select.selectedIndex];
    const type = opt ? opt.dataset.type : '';
    const semiBox = document.getElementById('semiTrailerBox');
    const trailerSelect = document.getElementById('trailer_id');

    if (type === 'Tortuvchi') {
        semiBox.classList.remove('hidden');
        if (trailerSelect) trailerSelect.required = true;
    } else {
        semiBox.classList.add('hidden');
        if (trailerSelect) {
            trailerSelect.required = false;
            trailerSelect.value = '';
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const vSelect = document.getElementById('vehicle_id');
    if (vSelect) handleVehicleChange(vSelect);
});
</script>
