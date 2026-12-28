<script>
/**
 * WayBill Input Formatting & Strict Validation Masks
 * Faqat o'zining turidagi ma'lumotlarni qabul qilishni ta'minlaydi.
 */
(function() {
    'use strict';

    function initInputMasks() {
        document.querySelectorAll('input[data-format], input.date-input').forEach(input => {
            if (input.dataset.masked) return;
            input.dataset.masked = 'true';

            const format = input.dataset.format || (input.classList.contains('date-input') ? 'date' : '');

            switch (format) {
                case 'date':
                    applyDateMask(input);
                    break;
                case 'plate-tractor':
                case 'plate-trailer':
                case 'plate':
                    applyPlateMask(input, format);
                    break;
                case 'passport':
                    applyPassportMask(input);
                    break;
                case 'vin':
                    applyVinMask(input);
                    break;
                case 'inn':
                    applyDigitsOnlyMask(input, 9);
                    break;
                case 'account':
                    applyDigitsOnlyMask(input, 20);
                    break;
                case 'mfo':
                    applyDigitsOnlyMask(input, 5);
                    break;
                case 'phone':
                    applyPhoneMask(input);
                    break;
                case 'decimal':
                    applyDecimalMask(input);
                    break;
                case 'lease':
                    applyLeaseMask(input);
                    break;
            }
        });
    }

    // 1. Sana maydoni (dd-mm-yyyy) - faqat raqamlar va defis
    function applyDateMask(input) {
        input.addEventListener('keydown', function(e) {
            // Ruxsat etilgan navigatsiya tugmalari
            if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Enter'].includes(e.key) ||
                (e.ctrlKey || e.metaKey)) {
                return;
            }
            // Agar raqam bo'lmasa kiritishni bloklaymiz
            if (!/^\d$/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', function() {
            let val = this.value.replace(/[^\d]/g, '');
            if (val.length > 8) val = val.substring(0, 8);

            let day = val.substring(0, 2);
            let month = val.substring(2, 4);
            let year = val.substring(4, 8);

            // Mantiqiy cheklovlar
            if (day.length === 2 && parseInt(day, 10) > 31) day = '31';
            if (day.length === 2 && parseInt(day, 10) === 0) day = '01';
            if (month.length === 2 && parseInt(month, 10) > 12) month = '12';
            if (month.length === 2 && parseInt(month, 10) === 0) month = '01';

            let res = '';
            if (day) res = day;
            if (month) res += '-' + month;
            if (year) res += '-' + year;

            this.value = res;
        });

        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');
            // dd-mm-yyyy yoki yyyy-mm-dd formatlarini ajratish
            const clean = text.trim();
            if (/^\d{4}-\d{2}-\d{2}$/.test(clean)) {
                const parts = clean.split('-');
                input.value = `${parts[2]}-${parts[1]}-${parts[0]}`;
            } else {
                let digits = clean.replace(/[^\d]/g, '');
                if (digits.length >= 8) {
                    input.value = `${digits.substr(0,2)}-${digits.substr(2,2)}-${digits.substr(4,4)}`;
                }
            }
            input.dispatchEvent(new Event('change'));
        });
    }

    // 2. Mashina raqami (Tortuvchi: 40 444 JBA / 40 L 957 OB, Tirkama: 40 5530 BA)
    function applyPlateMask(input, formatType) {
        input.addEventListener('keydown', function(e) {
            if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Enter'].includes(e.key) ||
                (e.ctrlKey || e.metaKey)) {
                return;
            }
            // Faqat raqamlar, lotin harflari va bo'shliq
            if (!/^[A-Za-z0-9 ]$/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', function() {
            let cursor = this.selectionStart;
            let val = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');

            let formatted = '';
            if (formatType === 'plate-trailer') {
                // 40 5530 BA
                if (val.length <= 2) {
                    formatted = val;
                } else if (val.length <= 6) {
                    formatted = val.substring(0, 2) + ' ' + val.substring(2);
                } else {
                    formatted = val.substring(0, 2) + ' ' + val.substring(2, 6) + ' ' + val.substring(6, 8);
                }
            } else if (formatType === 'plate-tractor') {
                // 40 444 JBA yoki 40 L 957 OB
                if (val.length <= 2) {
                    formatted = val;
                } else if (val.length > 2 && /^[A-Z]/.test(val.charAt(2))) {
                    // 40 L 957 OB shakli
                    if (val.length <= 3) {
                        formatted = val.substring(0, 2) + ' ' + val.substring(2);
                    } else if (val.length <= 6) {
                        formatted = val.substring(0, 2) + ' ' + val.substring(2, 3) + ' ' + val.substring(3);
                    } else {
                        formatted = val.substring(0, 2) + ' ' + val.substring(2, 3) + ' ' + val.substring(3, 6) + ' ' + val.substring(6, 8);
                    }
                } else {
                    // 40 444 JBA shakli
                    if (val.length <= 5) {
                        formatted = val.substring(0, 2) + ' ' + val.substring(2);
                    } else {
                        formatted = val.substring(0, 2) + ' ' + val.substring(2, 5) + ' ' + val.substring(5, 8);
                    }
                }
            } else {
                // Umumiy mashina raqami
                formatted = val;
                if (val.length > 2 && val.length <= 5) {
                    formatted = val.substring(0, 2) + ' ' + val.substring(2);
                } else if (val.length > 5) {
                    formatted = val.substring(0, 2) + ' ' + val.substring(2, val.length - 2) + ' ' + val.substring(val.length - 2);
                }
            }

            this.value = formatted.trim();
        });
    }

    // 3. Pasport seriya va raqam (AA 1234567)
    function applyPassportMask(input) {
        input.addEventListener('keydown', function(e) {
            if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Enter'].includes(e.key) ||
                (e.ctrlKey || e.metaKey)) {
                return;
            }
            if (!/^[A-Za-z0-9 ]$/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', function() {
            let val = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            let letters = val.replace(/[^A-Z]/g, '').substring(0, 2);
            let digits = val.substring(letters.length).replace(/[^\d]/g, '').substring(0, 7);

            let res = letters;
            if (digits.length > 0) {
                res += ' ' + digits;
            }
            this.value = res;
        });
    }

    // 4. Transport seriya raqami (VIN) - faqat 17 alfanumerik belgi
    function applyVinMask(input) {
        input.addEventListener('keydown', function(e) {
            if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Enter'].includes(e.key) ||
                (e.ctrlKey || e.metaKey)) {
                return;
            }
            if (!/^[A-Za-z0-9]$/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', function() {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').substring(0, 17);
        });
    }

    // 5. Faqat aniq uzunlikdagi raqamlar (STIR: 9, Account: 20, MFO: 5)
    function applyDigitsOnlyMask(input, maxLength) {
        input.addEventListener('keydown', function(e) {
            if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Enter'].includes(e.key) ||
                (e.ctrlKey || e.metaKey)) {
                return;
            }
            if (!/^\d$/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^\d]/g, '').substring(0, maxLength);
        });
    }

    // 6. Telefon raqami (+998 XX XXX XX XX)
    function applyPhoneMask(input) {
        input.addEventListener('keydown', function(e) {
            if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Enter'].includes(e.key) ||
                (e.ctrlKey || e.metaKey)) {
                return;
            }
            if (!/^[0-9+ ]$/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', function() {
            let digits = this.value.replace(/[^\d]/g, '');
            if (digits.startsWith('998')) {
                digits = digits.substring(3);
            }
            digits = digits.substring(0, 9);

            let res = '+998';
            if (digits.length > 0) res += ' ' + digits.substring(0, 2);
            if (digits.length > 2) res += ' ' + digits.substring(2, 5);
            if (digits.length > 5) res += ' ' + digits.substring(5, 7);
            if (digits.length > 7) res += ' ' + digits.substring(7, 9);

            this.value = res;
        });
    }

    // 7. Kasr sonlar (Musbat og'irlik va hajm)
    function applyDecimalMask(input) {
        input.addEventListener('keydown', function(e) {
            if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Enter'].includes(e.key) ||
                (e.ctrlKey || e.metaKey)) {
                return;
            }
            // Nuqta yoki raqam
            if (e.key === '.' || e.key === ',') {
                if (input.value.includes('.')) {
                    e.preventDefault();
                }
                return;
            }
            if (!/^\d$/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', function() {
            this.value = this.value.replace(',', '.').replace(/[^0-9.]/g, '');
            const parts = this.value.split('.');
            if (parts.length > 2) {
                this.value = parts[0] + '.' + parts.slice(1).join('');
            }
        });
    }

    // 8. Arenda raqami (Masalan: "Аsh 1321517" yoki "IJ-2024/001")
    function applyLeaseMask(input) {
        input.addEventListener('input', function() {
            // Faqat harflar, raqamlar, defis, probel va slash
            this.value = this.value.replace(/[^A-Za-zА-Яа-яЎўҚқҒғҲҳ0-9\s\/\-_]/g, '');
        });
    }

    // DOM yuklanganda va dinamik qo'shilganda ishga tushirish
    document.addEventListener('DOMContentLoaded', initInputMasks);
    window.initInputMasks = initInputMasks;
})();
</script>
