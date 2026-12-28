# WayBill Platform — Transport, Haydovchilar, Mashinalar va ASMAP Boshqaruv Tizimi (3.0-versiya)

WayBill Platform — yuk tashuvchi korxonalar, xalqaro transport vositalari (tortuvchilar, yarim tirkamalar, tirkamalar), haydovchilar va ASMAP xalqaro transport birliklarini yagona ekotizimda bog'lovchi hamda litsenziyalar, bojxona tasdiqlari va ijara (arenda) shartnomalarining muddatlarini avtomatik nazorat qiluvchi zamonaviy veb-platforma.

---

## 🛠 Texnologiyalar va Arxitektura

1. **Backend**: **PHP 8.2+ (Clean OOP / MVC Architecture)**
   - Marshrutlash (`Router`), so'rovlar (`Request`), javoblar (`Response`), modellar (`Company`, `Vehicle`, `Driver`, `Asmap`) va kontrollerlar qat'iy ajratilgan.
2. **Ma'lumotlar bazasi**: **SQLite3 (PDO)**
   - `storage/database.sqlite` faylida barcha ma'lumotlar xavfsiz saqlanadi.
   - Avtomatik, idempotent migratsiyalar (`Migrations.php`) va to'liq rekvizitli namunaviy ma'lumotlar (`Seeder.php`).
   - O'zaro bog'langan avtopoezdlar (`paired_vehicle_id`) va ASMAP xalqaro birliklari (`asmap_units`).
3. **Frontend**: **Tailwind CSS + Semantik JS**
   - **Tungi va Kunduzgi rejim (Dark / Light Mode)**: `localStorage` va tizim sozlamalariga to'liq moslashuvchi qulay rejim.
   - **Qat'iy formatlash va kiritish maskalari (`data-format`)**: Faqat o'z turidagi ma'lumotlarni qabul qilish, noto'g'ri belgilarni kiritish vaqtidayoq bloklash.
   - **Searchable Combobox (Enter bilan qidiruv)**: Variantlar ro'yxatida birdaniga hammasi chiqmaydi, qidiruv inputiga yozib `Enter` bosilganda o'xshashlari filtrlangan holda ko'rsatiladi.
   - Barcha matnlar, xabarnomalar va xatolar to'liq o'zbek tilida (lotin yozuvida).
   - Har bir ro'yxatda 20 qatordan Pagination (sahifalash).

---

## 🚀 Ishga Tushirish

### 1-usul: Docker orqali (Tavsiya etiladi)
```bash
docker compose up -d
docker exec -it waybill_platform php bin/set_password.php   # birinchi marta: kirish paroli
```
Brauzerda oching: 👉 **[http://localhost:8000](http://localhost:8000)**

### 2-usul: Mahalliy PHP orqali
```bash
php bin/set_password.php   # birinchi marta: kirish paroli
php -S 0.0.0.0:8000 -t public
```
Brauzerda oching: 👉 **[http://localhost:8000](http://localhost:8000)**

---

## ✨ 3.0-versiya Asosiy Imkoniyatlari

### 1. 🌐 ASMAP Boshqaruvi (`/asmap`)
Xalqaro yuk tashishda tayyor bo'lgan mashina, tirkama va haydovchilarni yagona xalqaro transport birligi sifatida yuritish bo'limi:
- **Yagona ro'yxat**: Har bir qatorda ASMAP raqami (`ASMAP-UZ-1001`), Korxona, Haydovchi, Tortuvchi (rusumi, davlat raqami, balans/arenda holati) va Yarim tirkama (rusumi, davlat raqami, balans/arenda holati, bojxona tasdig'i).
- **Muddati tugayotgan hujjatlar nazorati**:
  - Litsenziyalar, bojxona tasdiqlari va arenda shartnomalari bo'yicha real vaqtdagi rangli nishonlar (`Faol`, `X kun qoldi` - sariq, `Muddati o'tgan` - qizil).
- **Biriktirilgan vositalarni almashtirish (Reassign)**:
  - ASMAP ro'yxatining o'zidan qulay modal orqali (yoki alohida `/asmap/{id}/edit` sahifasida) biriktirilgan haydovchini, mashinani yoki yarim tirkamani istalgan vaqtda boshqasiga o'zgartirish imkoniyati.
- **Tezkor ko'rish modali**: Birlik ustiga bosganda haydovchi pasporti, shartnoma raqami, mashinalar VIN-kodi, litsenziyasi va arenda shartnomasi ma'lumotlarini bitta oynada to'liq ko'rsatish.

### 2. 🚛 Yangi ASMAP Birligi Qo'shish Wizardi (`/asmap/create`)
- **1-qadam: Haydovchini tanlash**:
  - Korxonaga biriktirilgan (yoki barcha korxonalar uchun ochiq) haydovchilar ro'yxatidan qulay combobox orqali tanlash.
- **2-qadam: Transport vositalarini tanlash va Balans/Ijara hisobi**:
  - Asosiy mashinani tanlash (Tortuvchi yoki Tirkama).
  - **Dinamik mantiq**: Agar tanlangan mashina **Tortuvchi** bo'lsa — unga ulanadigan **Yarim tirkama** tanlash bloki avtomatik paydo bo'ladi. Agar **Tirkama** tanlansa — yarim tirkama tanlash talab etilmaydi va to'g'ridan-to'g'ri davom etadi.
  - **"Balansda" (On-balance) nazorati**:
    - Har bir transport vositasi (Tortuvchi, Tirkama, Yarim tirkama) oldida **"Korxona balansida"** checkboxi mavjud.
    - Agar `Balansda == true` (belgilangan): qo'shimcha hech narsa talab qilinmaydi (transport korxona mulki).
    - Agar `Balansda == false` (belgilanmagan): arenda bloki ochiladi va ijara shartnomasi ma'lumotlari talab qilinadi:
      - Arenda raqami (masalan: `Аsh 1321517` yoki `IJ-2024/001`)
      - Ijara boshlanish sanasi (`dd-mm-yyyy`)
      - Ijara tugash sanasi (`dd-mm-yyyy`)
- **3-qadam: Yakuniy tasdiqlash**: Kiritilgan barcha haydovchi, asosiy mashina, yarim tirkama va ijara shartnomalari rekvizitlarini ko'rib chiqish va saqlash.

### 3. 🎯 Qat'iy Ma'lumotlar Formati va Validatsiya (Faqat o'z turidagi ma'lumotlar)
Barcha inputlar uchun front-end va back-end darajasida xavfsiz va qat'iy tekshiruvlar joriy etildi:
- **Mashina raqamlari (`data-format="plate-tractor"` / `"plate-trailer"`)**:
  - Tortuvchi: `40 444 JBA` yoki `40 L 957 OB`
  - Tirkama: `40 5530 BA`
  - Noto'g'ri belgilarni (harflar, maxsus belgilar) kiritish vaqtidayoq bloklash va bo'shliqlarni avtomatik joylashtirish.
- **Sana maydonlari (`data-format="date"`)**:
  - Format: `dd-mm-yyyy`. Faqat raqamlar qabul qilinadi, defislar avtomatik qo'yiladi.
  - Kursor ichida turganda `Enter` bossa keyingi inputga o'tadi.
  - Clipboard (`Ctrl+V` / paste) orqali matn nusxalanganda avtomatik `dd-mm-yyyy` formatiga keltiriladi.
- **Pasport seriya va raqam (`data-format="passport"`)**:
  - Format: `AA 1234567` (2 ta bosh lotin harfi + probel + 7 ta raqam).
- **Transport seriya raqami (`data-format="vin"`)**:
  - Format: 17 ta alfanumerik belgi (masalan: `WMA06XZZ7DM606292`).
- **Tashkilot STIRi (`data-format="inn"`)**:
  - Aniq 9 ta raqam.
- **Bank hisobraqami (`data-format="account"`)**:
  - Aniq 20 ta raqam.
- **MFO kodi (`data-format="mfo"`)**:
  - Aniq 5 ta raqam.
- **Telefon raqami (`data-format="phone"`)**:
  - Format: `+998 XX XXX XX XX`.
- **Arenda raqami (`data-format="lease"`)**:
  - Lotin va Kirill harflari, raqamlar, probel, defis va slash qabul qilinadi (masalan: `Аsh 1321517`).
- **Server darajasidagi qat'iy nazorat**:
  - Noto'g'ri formatdagi ma'lumotlar serverda Regex va `checkdate()` orqali tekshiriladi.
  - Boshlanish va tugash sanalarining mantiqiy tartibi (tugash sanasi boshlanish sanasidan oldin bo'la olmasligi) nazorat qilinadi.

### 4. 🚚 Yuk qismi o'zida bo'lgan transportlar (Isuzu, Ford Cargo va hk)
- Mashina qo'shish wizardining 2-bosqichida tirkama turi sifatida **"Tirkama"** tanlanganda:
  - Asosiy ma'lumotlar (davlat raqami, rusumi, VIN-kodi, texpasport organi/sanasi va litsenziyasi) 1-bosqichdagi **Tortuvchidan avtomatik olinadi** va o'zgartirib bo'lmaydigan qilib qulflanadi (avtomatik sinxronlash).
  - Foydalanuvchi faqat yuk bo'limining bojxona tasdig'i va yuk parametrlarini (maksimal og'irlik t, sig'im m³) kiritadi.
  - Ma'lumotlar bazasida `UNIQUE(plate_number, type)` orqali bitta transportning motor qismi (`Tortuvchi`) va yuk qismi (`Tirkama`) o'zaro bog'langan (`paired_vehicle_id`) holda yagona davlat raqami bilan saqlanadi.

### 5. 📄 Yo'l varaqasi (`/waybills`)
- **Oqim**: qoralama → berilgan → yopilgan (yoki bekor qilingan). Faqat qoralama tahrirlanadi va o'chiriladi.
- **Raqam**: har yil uchun alohida, avtomatik (`YV-2026-0001`).
- ASMAP birligi tanlansa haydovchi va transport o'zi to'ladi. Spidometr va yoqilg'i qoldig'i mashinaning oxirgi yopilgan varaqasidan olinadi.
- Muddati reys tugaguncha yetmaydigan hujjat bo'lsa, berish uchun alohida tasdiq so'raladi. Yuk og'irligi sig'imdan oshsa, varaqa saqlanmaydi.
- Yopishda bosib o'tilgan yo'l va yoqilg'i sarfi (l / 100 km) hisoblanadi.
- Haydovchi, transport va kompaniya ma'lumotlari varaqada nusxa bo'lib saqlanadi, keyingi tahrir eski varaqani o'zgartirmaydi.
- A4 chop etish: `/waybills/{id}/print`. Bu ichki hisob hujjati, davlat elektron tizimidagi yo'l varaqasi o'rnini bosmaydi.

### 6. ⏰ Muddatlar paneli (`/deadlines`)
- Litsenziya, bojxona tasdig'i, faol ASMAP arendalari va haydovchi shartnomalari bitta ro'yxatda, eng shoshilinchi tepada. Kompaniya, hujjat turi va holat bo'yicha filtr.
- Menyuda tugagan va 30 kun ichida tugaydigan hujjatlar soni ko'rinadi.

### 7. ✏️ Tahrirlash
- Mashina, haydovchi va kompaniya `/{bo'lim}/{id}/edit` sahifasida tahrirlanadi. ASMAP birligida ishlatilayotgan mashina yoki haydovchi o'chirilmaydi.

### 8. 📑 Haydovchi shartnomalari va hujjatlar (`/contracts`)
- Bitta shartnoma = bitta raqam, sana va muddat. Undan 4 ta hujjat chiqadi: ishonchnoma, mehnat shartnomasi, ijara shartnomasi va ECTP faoliyat blanki (Attestation of Activities).
- Raqam avtomatik (eng kattasi + 1), `/23` qo'shimchasi formada o'zgartiriladi. **Uzaytirish** oldingi ma'lumot bilan yangi raqamli shartnoma ochadi.
- **Hujjat tili sayt tilidan alohida**: har hujjat `RU`, `EN` yoki `RU + EN` chop etiladi, tanlov shartnomada saqlanadi. Ism, manzil va organning ikkinchi tildagi yozuvi avtomatik taklif qilinadi va formada tuzatiladi.
- Haydovchi, kompaniya va mashina ma'lumotlari nusxa bo'lib saqlanadi, keyingi tahrir eski shartnomani o'zgartirmaydi.
- ECTP blanki faqat o'tgan davr uchun: kelajakdagi vaqt qabul qilinmaydi.
- Inglizcha shartnoma matni tarjima. Imzolashdan oldin uni mutaxassis, shartnomalarning o'zini yurist ko'rib chiqsin.

### 9. 🔐 Kirish paroli
- Bitta ofis paroli: `docker exec -it waybill_platform php bin/set_password.php` (kamida 8 belgi). Parol almashsa, hamma qaytadan kiradi.
- Parol o'rnatilmaguncha tizim ochiq turadi va tepada qizil ogohlantirish chiqadi. Exceldan import qilingan ma'lumot bor bo'lsa, parolsiz tizim yopiladi.
- Barcha POST so'rovlar CSRF tokeni bilan. 5 marta xato paroldan keyin 60 soniya kutiladi.

> ⚠️ HTTPS sozlanmagan. Tizimni ochiq internetga chiqarmang, faqat ishonchli ichki tarmoqda ishlating.

### 10. 📥 Eski Excel bazasidan import
```bash
python3 -I bin/xlsx_to_csv.py baza.xlsx storage/import.csv
docker exec waybill_platform php bin/import_contracts.php storage/import.csv            # sinov: baza o'zgarmaydi
docker exec waybill_platform php bin/import_contracts.php storage/import.csv --commit   # haqiqiy import
```
- Haqiqiy import oldidan baza nusxasi `storage/backup-*.sqlite` ga olinadi, parol o'rnatilmagan bo'lsa import boshlanmaydi.
- Haydovchilar pasport raqami bo'yicha birlashadi. Shubhali qator taxmin qilinmaydi, `storage/import_report.csv` da sababi bilan ko'rsatiladi. Takror ishga tushirish nusxa yaratmaydi.
- CSV, hisobot va nusxalarda shaxsiy ma'lumot bor: importdan keyin CSV'ni o'chiring, hech birini repoga qo'shmang.

---

## 📁 Loyiha Strukturasi

```text
WayBill/
├── app/
│   ├── Controllers/
│   │   ├── AsmapController.php        # ASMAP: xalqaro birliklar ro'yxati, wizard, tahrirlash, reassign, o'chirish
│   │   ├── AuthController.php         # Kirish va chiqish
│   │   ├── ContractController.php     # Shartnomalar: yaratish, uzaytirish, bekor qilish, chop etish
│   │   ├── CompanyController.php      # Kompaniyalar: to'liq rekvizitlar, tanlash, qidirish, pagination
│   │   ├── DeadlineController.php     # Muddatlar paneli
│   │   ├── DriverController.php       # Haydovchilar: 3 bosqichli wizard, avtopoezd biriktirish, ko'rish, o'chirish
│   │   ├── WaybillController.php      # Yo'l varaqasi: yaratish, berish, yopish, bekor qilish, chop etish
│   │   └── VehicleController.php      # Mashinalar: birlashtirilgan juftlik wizardi (createPaired), muddatlar
│   ├── Core/                          # Framework yadrosi (Request, Response, Router, View), Auth, Transliterator, NumberWords
│   ├── Lang/documents/                # Hujjat matnlari: ru, en
│   ├── Database/
│   │   ├── Database.php               # SQLite PDO va avtomatik ulanish
│   │   ├── Migrations.php             # Jadvallar (vehicles, drivers, companies, asmap_units) va indekslar
│   │   └── Seeder.php                 # Namunaviy korxonalar, avtopoezdlar, haydovchilar va ASMAP birliklari
│   ├── Models/
│   │   ├── Asmap.php                  # ASMAP modeli (avtopoezdlar, haydovchilar, muddat holatlari, reassign)
│   │   ├── Company.php                # Kompaniya modeli (barcha rekvizitlar va statistika)
│   │   ├── Contract.php               # Shartnoma modeli
│   │   ├── ContractDocument.php       # Chop etiladigan hujjatlar va tekshiruvi
│   │   ├── Deadline.php               # Barcha muddatli hujjatlar
│   │   ├── Waybill.php                # Yo'l varaqasi modeli
│   │   ├── Driver.php                 # Haydovchi modeli (tartib raqami, qisqartma ism, bog'langan mashinalar)
│   │   └── Vehicle.php                # Mashina modeli (createPaired, getCoupledPairs, muddat tahlili)
│   └── Views/
│       ├── layout.php                 # Asosiy HTML layout (Dark mode, input maskalari va modallar)
│       ├── asmap/
│       │   ├── index.php              # ASMAP xalqaro transport birliklari ro'yxati, statistika va almashtirish modali
│       │   ├── create.php             # Yangi ASMAP qo'shish 3-bosqichli wizardi (shartli tirkama va balans)
│       │   └── edit.php               # ASMAP birligini tahrirlash va qayta taqsimlash sahifasi
│       ├── partials/
│       │   ├── sidebar.php            # Chap menyu (Mashinalar, Haydovchilar, Kompaniyalar, ASMAP)
│       │   ├── header.php             # Dark mode switch, korxona ko'rsatkichi va tezkor qo'shish tugmalari
│       │   ├── input_masks.php        # Qat'iy formatlash va belgilarni cheklovchi global JS moduli
│       │   ├── company_modal.php      # Kengaytirilgan kompaniya tanlash/qo'shish modali
│       │   ├── pagination.php         # Standart 20 qatorli sahifalash komponenti
│       │   └── combobox_script.php    # Qidiruvli va Enter bilan ishlovchi Combobox moduli
│       ├── deadlines/index.php        # Muddatlar paneli
│       ├── contracts/                 # Shartnomalar: index, form, show, print, docs/
│       ├── waybills/                  # Yo'l varaqasi: index, form, show, print
│       ├── companies/index.php        # Kompaniyalar ro'yxati va kartochkalari
│       ├── drivers/
│       │   ├── index.php              # Haydovchilar ro'yxati
│       │   └── create.php             # Haydovchi qo'shish 3-bosqichli wizardi
│       └── vehicles/
│           ├── index.php              # Mashinalar ro'yxati (bog'langan avtopoezd nishonlari bilan)
│           └── create_wizard.php      # Birlashtirilgan avtopoezd qo'shish wizardi
├── bin/                               # Parol o'rnatish, Excel → CSV, shartnomalar importi
├── public/index.php                   # Marshrutlash va avtoloading
├── storage/database.sqlite            # Ma'lumotlar bazasi
└── docker-compose.yml                 # Docker konteyner sozlamasi
```
