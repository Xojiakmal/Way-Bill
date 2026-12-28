<script>
/**
 * WayBill Searchable Combobox Widget
 * Talab: "select-optionda birdaniga hamma variantlar chiqmasin, qidiruv input bo'lsin va yozib enter bosganda chiqib kelsin(to'liq bo'lmasa ham o'xshashlari chiqaversin)"
 */
window.initSearchableCombobox = function(options) {
    const container = document.getElementById(options.containerId);
    if (!container) return null;

    const hiddenInput = container.querySelector('input[type="hidden"]');
    const searchInputBox = container.querySelector('.search-input-box');
    const searchInput = container.querySelector('.combobox-search-input');
    const badge = container.querySelector('.selected-badge');
    const badgeText = container.querySelector('.selected-text');
    const clearBtn = container.querySelector('.clear-btn');
    const dropdown = container.querySelector('.combobox-dropdown');

    const items = options.items || []; // [{ id: '...', label: '...', sub: '...' }]
    let selectedItem = options.initialValue 
        ? items.find(it => String(it.id) === String(options.initialValue)) 
        : null;

    function renderSelection() {
        if (selectedItem) {
            hiddenInput.value = selectedItem.id;
            badgeText.textContent = selectedItem.label + (selectedItem.sub ? ` (${selectedItem.sub})` : '');
            badge.classList.remove('hidden');
            badge.classList.add('flex');
            searchInputBox.classList.add('hidden');
            dropdown.classList.add('hidden');
            if (options.onSelect) options.onSelect(selectedItem);
        } else {
            hiddenInput.value = '';
            badge.classList.add('hidden');
            badge.classList.remove('flex');
            searchInputBox.classList.remove('hidden');
            dropdown.classList.add('hidden');
            if (options.onClear) options.onClear();
        }
    }

    function searchAndShowDropdown(query) {
        const q = (query || '').trim().toLowerCase();
        let matches = [];

        if (!q) {
            // Agar bo'sh bo'lsa va Enter bosilsa barcha variantlar chiqadi
            matches = items;
        } else {
            matches = items.filter(it => {
                const label = (it.label || '').toLowerCase();
                const sub = (it.sub || '').toLowerCase();
                const id = String(it.id || '').toLowerCase();
                return label.includes(q) || sub.includes(q) || id.includes(q);
            });
        }

        dropdown.innerHTML = '';

        if (matches.length === 0) {
            dropdown.innerHTML = `
                <div class="p-3 text-center text-xs text-slate-400 dark:text-slate-500">
                    "${escapeHtml(query)}" bo'yicha hech narsa topilmadi.
                </div>
            `;
        } else {
            matches.forEach(item => {
                const row = document.createElement('div');
                row.className = 'px-3.5 py-2.5 hover:bg-blue-50 dark:hover:bg-slate-700/80 cursor-pointer flex items-center justify-between text-xs text-slate-800 dark:text-slate-200 transition';
                row.innerHTML = `
                    <div>
                        <div class="font-semibold text-slate-900 dark:text-slate-100">${escapeHtml(item.label)}</div>
                        ${item.sub ? `<div class="text-[11px] text-slate-500 dark:text-slate-400">${escapeHtml(item.sub)}</div>` : ''}
                    </div>
                    <span class="text-[10px] text-blue-600 dark:text-blue-400 font-semibold uppercase">Tanlash &rarr;</span>
                `;
                row.addEventListener('click', () => {
                    selectedItem = item;
                    renderSelection();
                });
                dropdown.appendChild(row);
            });
        }

        dropdown.classList.remove('hidden');
    }

    // Inputda Enter bosilganda qidirish
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchAndShowDropdown(this.value);
        } else if (e.key === 'Escape') {
            dropdown.classList.add('hidden');
        }
    });

    // Foydalanuvchi yozishni boshlaganda (2 tadan ortiq harf yozsa) qisman qidirish
    searchInput.addEventListener('input', function() {
        if (this.value.trim().length >= 2) {
            searchAndShowDropdown(this.value);
        } else if (this.value.trim().length === 0) {
            dropdown.classList.add('hidden');
        }
    });

    // Tozalash (X) tugmasi
    clearBtn.addEventListener('click', function() {
        selectedItem = null;
        searchInput.value = '';
        renderSelection();
        searchInput.focus();
    });

    // Tashqariga bosganda dropdown yopilishi
    document.addEventListener('click', function(e) {
        if (!container.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    renderSelection();

    return {
        setValue: function(id) {
            selectedItem = items.find(it => String(it.id) === String(id)) || null;
            renderSelection();
        },
        getValue: function() {
            return selectedItem ? selectedItem.id : '';
        }
    };
};
</script>
