<?php

// Excel bazasidagi eski shartnomalarni kiritadi (CSV ni bin/xlsx_to_csv.py tayyorlaydi).
//   docker exec waybill_platform php bin/import_contracts.php storage/import.csv            sinov, bazada hech narsa o'zgarmaydi
//   docker exec waybill_platform php bin/import_contracts.php storage/import.csv --commit   haqiqiy import, oldin baza nusxasi olinadi
// Qator bo'yicha hisobot: storage/import_report.csv. Takror ishga tushsa, kiritilgan qatorlar o'tkazib yuboriladi.

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$root = dirname(__DIR__);
date_default_timezone_set('Asia/Tashkent');
spl_autoload_register(function ($class) use ($root) {
    $file = $root . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (str_starts_with($class, 'App\\') && file_exists($file)) {
        require $file;
    }
});

use App\Core\Auth;
use App\Core\DateHelper;
use App\Core\Transliterator;
use App\Database\Database;
use App\Models\Company;
use App\Models\Contract;
use App\Models\Driver;

const SUFFIX = '23';
const PLACE_RU = 'Р-н Алтыарик';
const PLACE_EN = 'Oltiariq district';

$commit = in_array('--commit', $argv, true);
$source = $argv[1] ?? '';
$handle = is_file($source) ? fopen($source, 'r') : false;
if (!$handle) {
    fwrite(STDERR, "CSV fayl topilmadi: {$source}\n");
    exit(1);
}
if ($commit && !Auth::enabled()) {
    fwrite(STDERR, "Avval parol o'rnating: php bin/set_password.php\nParolsiz tizimga haqiqiy pasport ma'lumoti kiritilmaydi.\n");
    exit(1);
}

$clean = fn(?string $value): string => trim(preg_replace('/\s+/u', ' ', (string)$value));

/** Kirillda yozilgan, ko'rinishi bir xil harflarni lotinchaga o'giradi va belgilarni tashlaydi: "АА №1234567" => "AA1234567" */
$code = fn(string $value): string => preg_replace('/[^A-Z0-9]/', '', strtr(mb_strtoupper(str_replace('№', '', $value)), [
    'А' => 'A', 'В' => 'B', 'Е' => 'E', 'К' => 'K', 'М' => 'M', 'Н' => 'H', 'О' => 'O', 'Р' => 'P', 'С' => 'C', 'Т' => 'T', 'У' => 'Y', 'Х' => 'X', 'І' => 'I',
]));

/** "20,03,2026", "13,,09,2026" yoki Excel'ning kun raqami. Boshqa ko'rinish taxmin qilinmaydi. */
$date = function (string $value): ?string {
    if (preg_match('/^\d{5}$/', $value)) {
        $parsed = (new DateTime('1899-12-30'))->modify("+{$value} days")->format('Y-m-d');
    } elseif (preg_match('/^(\d{2}),+(\d{2}),+(\d{4})$/', $value, $m)) {
        $parsed = DateHelper::parse("{$m[1]}-{$m[2]}-{$m[3]}");
    } else {
        return null;
    }
    return $parsed && $parsed >= '1990-01-01' && $parsed <= date('Y-m-d') ? $parsed : null;
};

$tractorPlate = function (string $value) use ($code): ?string {
    $plate = $code($value);
    return match (true) {
        (bool)preg_match('/^(\d{2})(\d{3})([A-Z]{3})$/', $plate, $m),
        (bool)preg_match('/^(\d{2})([A-Z])(\d{3})([A-Z]{2})$/', $plate, $m) => implode(' ', array_slice($m, 1)),
        default => null,
    };
};
$trailerPlate = fn(string $value): ?string => preg_match('/^(\d{2})(\d{4})([A-Z]{2})$/', $code($value), $m) ? implode(' ', array_slice($m, 1)) : null;

/** Kompaniya nomini solishtirish uchun: huquqiy shakli va qo'shtirnoqlarsiz */
$companyKey = fn(string $name): string => trim(preg_replace(['/(?<!\p{L})(OOO|ООО|MCHJ|МЧЖ|СП)(?!\p{L})/ui', '/[^\p{L}\d]+/u'], ['', ' '], mb_strtoupper($name)));

// ---------------------------------------------------------------- 1. O'qish va tekshirish
$header = fgetcsv($handle, 0, ',', '"', '');
$rows = [];
while (($line = fgetcsv($handle, 0, ',', '"', '')) !== false) {
    $rows[] = array_map($clean, array_combine($header, $line));
}

// Kompaniyaning asosiy STIRi: shu nom bilan eng ko'p uchragani
$innVotes = [];
foreach ($rows as $row) {
    if (preg_match('/(\d{9})$/', $row['P'], $m)) {
        $votes = &$innVotes[$companyKey($row['O'])][$m[1]];
        $votes = ($votes ?? 0) + 1;
        unset($votes);
    }
}
foreach ($innVotes as &$votes) {
    arsort($votes);
    $votes = (string)array_key_first($votes);
}
unset($votes);

$report = [];      // qator => [holat, sabab, raqam]
$valid = [];
foreach ($rows as $row) {
    $line = (int)$row['row'];
    // Shartnoma raqami ham, pasport ham yo'q qatorlar boshqa ro'yxatga tegishli
    if ($row['E'] === '' && $row['M'] === '' && $row['J'] === '' && !preg_match('/^\d/', $row['A'])) {
        $report[$line] = ['shartnoma emas', 'raqam, pasport va sana yo\'q', ''];
        continue;
    }

    $problems = [];
    $contractDate = $date($row['A']) ?? $problems[] = 'shartnoma sanasi';
    foreach (['M' => 'ijara raqami', 'N' => 'mehnat raqami'] as $column => $label) {
        if (!preg_match('/^[1-9]\d{0,3}$/', $row[$column])) {
            $problems[] = $label;
        }
    }
    if (!preg_match('/^\p{L}[\p{L}\'’‘`. -]+ \p{L}/u', $row['C']) && !preg_match('/^\p{L}{4,}\.\p{L}{3,}/u', $row['C'])) {
        $problems[] = 'F.I.SH';
    }
    $passport = $code($row['E']);
    if (!preg_match('/^[A-Z]{2}\d{7}$/', $passport)) {
        $problems[] = 'pasport raqami';
    }
    $passportDate = $date($row['F']) ?? $problems[] = 'pasport sanasi';
    if ($row['G'] === '' || preg_match('/\d/', $row['G'])) {
        $problems[] = 'pasport bergan organ';
    }
    if ($row['H'] === '') {
        $problems[] = 'manzil';
    }
    if ($row['J'] !== '' && !$tractorPlate($row['J'])) {
        $problems[] = 'tortuvchi raqami';
    }
    if ($row['L'] !== '' && !$trailerPlate($row['L'])) {
        $problems[] = 'tirkama raqami';
    }
    foreach (['I' => 'tortuvchi rusumi', 'K' => 'tirkama rusumi'] as $column => $label) {
        if (preg_match('/[:+]|^\d/', $row[$column])) {
            $problems[] = $label;
        }
    }

    $company = null;
    if ($row['O'] !== '' || $row['P'] !== '') {
        $inn = preg_match('/(\d{9})$/', $row['P'], $m) ? $m[1] : '';
        if (!preg_match('/\p{L}{3}/u', $row['O']) || preg_match('/[:+]/', $row['O'])) {
            $problems[] = 'kompaniya nomi';
        } elseif ($inn === '' || $inn !== $innVotes[$companyKey($row['O'])]) {
            $problems[] = 'kompaniya nomi va STIR mos emas';
        } else {
            preg_match('/(\d{20})$/', $row['Q'], $account);
            preg_match('/(\d{5}) (.+)$/u', $row['R'], $bank);
            $company = [
                'key' => $companyKey($row['O']) . '|' . $inn,
                'name' => $row['O'],
                'inn' => $inn,
                'bank_account' => $account[1] ?? '',
                'mfo' => $bank[1] ?? '',
                'bank_name' => $bank[2] ?? '',
                'director_name' => $row['S'],
                'phone' => preg_match('/^\+?(\d{12})$/', preg_replace('/[^\d+]/', '', $row['U']), $m) ? "+{$m[1]}" : '',
                'email' => filter_var($row['V'], FILTER_VALIDATE_EMAIL) ?: '',
                'address' => '',
            ];
        }
    }

    if ($problems) {
        $report[$line] = ['tekshirish kerak', implode(', ', $problems), $row['M']];
        continue;
    }
    $valid[$line] = [
        'number' => (int)$row['M'],
        'labor_number' => $row['N'] === $row['M'] ? null : (int)$row['N'],
        'date' => $contractDate,
        'name' => $row['C'],
        'short_name' => $row['D'] !== '' ? $row['D'] : Driver::formatShortName($row['C']),
        'passport' => substr($passport, 0, 2) . ' ' . substr($passport, 2),
        'passport_date' => $passportDate,
        'issuer' => $row['G'],
        'address' => $row['H'],
        'tractor' => $row['J'] !== '' ? [$row['I'], $tractorPlate($row['J'])] : null,
        'trailer' => $row['L'] !== '' ? [$row['K'], $trailerPlate($row['L'])] : null,
        'company' => $company,
    ];
}

// Bitta pasportda butunlay boshqa odam ismi bo'lsa, qaysi biri to'g'riligi noma'lum: hammasi tekshiruvga
$byPassport = [];
foreach ($valid as $line => $item) {
    $byPassport[$item['passport']][$line] = $item;
}
$surname = fn(string $name): string => preg_replace('/[^a-z]/', '', strtolower(Transliterator::toLatin(preg_split('/[\s.]+/u', $name)[0])));
foreach ($byPassport as $passport => $items) {
    $first = $surname(reset($items)['name']);
    foreach ($items as $item) {
        similar_text($first, $surname($item['name']), $percent);
        if ($percent < 60) {
            foreach ($items as $line => $other) {
                $report[$line] = ['tekshirish kerak', 'bitta pasportda har xil familiya', $other['number']];
                unset($valid[$line]);
            }
            unset($byPassport[$passport]);
            break;
        }
    }
}

// ---------------------------------------------------------------- 2. Bazaga yozish (sinovda oxirida bekor qilinadi)
$pdo = Database::getConnection();
if ($commit) {
    $backup = $root . '/storage/backup-' . date('Ymd-His') . '-' . getmypid() . '.sqlite';
    $pdo->exec('VACUUM INTO ' . $pdo->quote($backup));
    chmod($backup, 0600);
    echo "Baza nusxasi: {$backup}\n";
}

$pdo->exec('BEGIN IMMEDIATE');
try {
    // Oldin kiritilganlar: qator raqami va mazmuni bo'yicha
    $doneRows = $doneKeys = [];
    foreach ($pdo->query("SELECT number, contract_date, passport_number, source_row FROM contracts WHERE source = 'excel'") as $old) {
        $doneRows[(int)$old['source_row']] = true;
        $doneKeys["{$old['number']}|{$old['contract_date']}|{$old['passport_number']}"] = true;
    }
    $new = [];
    foreach ($valid as $line => $item) {
        $key = "{$item['number']}|{$item['date']}|{$item['passport']}";
        if (isset($doneKeys[$key])) {
            $report[$line] = ['oldin kiritilgan', '', $item['number']];
        } elseif (isset($doneRows[$line])) {
            $report[$line] = ['tekshirish kerak', 'shu qator oldin boshqa ma\'lumot bilan kiritilgan', $item['number']];
        } else {
            $new[$line] = $item;
        }
    }
    // Kartalarga eng oxirgi shartnomadagi ma'lumot tushishi uchun sana tartibida
    uksort($new, fn($a, $b) => [$new[$a]['date'], $a] <=> [$new[$b]['date'], $b]);

    $companyIds = [];
    foreach ($pdo->query('SELECT id, name, inn FROM companies') as $row) {
        $companyIds[$companyKey($row['name']) . '|' . $row['inn']] = (int)$row['id'];
    }
    $latestCompany = $latestDriver = $latinName = [];
    foreach ($new as $item) {
        if ($item['company']) {
            $latestCompany[$item['company']['key']] = $item['company'];
        }
        $latestDriver[$item['passport']] = $item;
        if (!Transliterator::hasCyrillic($item['name'])) {
            $latinName[$item['passport']] = [$item['name'], $item['short_name']];
        }
    }
    $createdCompanies = array_diff_key($latestCompany, $companyIds);
    foreach ($createdCompanies as $key => $company) {
        $companyIds[$key] = Company::create($company);
    }

    $vehicleIds = [];
    foreach ($pdo->query('SELECT id, type, plate_number FROM vehicles') as $row) {
        $vehicleIds[$row['type'] === 'Tortuvchi' ? 'tractor' : 'trailer'][$code($row['plate_number'])] = (int)$row['id'];
    }
    $vehicle = function (array $item, string $kind) use ($vehicleIds, $code): array {
        [$model, $plate] = $item[$kind] ?? [null, null];
        return ["{$kind}_model" => $model ?: null, "{$kind}_plate" => $plate, "{$kind}_id" => $plate ? ($vehicleIds[$kind][$code($plate)] ?? null) : null];
    };

    $driverIds = [];
    foreach ($pdo->query('SELECT id, passport_series FROM drivers') as $row) {
        $driverIds[$code($row['passport_series'])] = (int)$row['id'];
    }
    $createdDrivers = 0;
    foreach ($latestDriver as $passport => $item) {
        if (isset($driverIds[$code($passport)])) {
            continue;
        }
        // Pasportdagi ism lotincha, shuning uchun lotincha yozilgani bo'lsa o'shaniki olinadi
        [$name, $short] = $latinName[$passport] ?? [$item['name'], $item['short_name']];
        $driverIds[$code($passport)] = Driver::create([
            'company_id' => $item['company'] ? $companyIds[$item['company']['key']] : null,
            'full_name' => $name,
            'short_name' => $short,
            'passport_series' => $passport,
            'passport_date' => $item['passport_date'],
            'passport_issuer' => $item['issuer'],
            'region' => '',
            'district' => '',
            'address' => $item['address'],
            'has_no_vehicle' => !$item['tractor'] && !$item['trailer'],
        ] + $vehicle($item, 'tractor') + $vehicle($item, 'trailer'));
        $createdDrivers++;
    }

    $insert = null;
    foreach ($new as $line => $item) {
        $companyFields = array_map(fn($value) => $value === '' ? null : $value, Contract::companyFields($item['company'] ?? array_fill_keys(
            ['name', 'inn', 'address', 'bank_account', 'bank_name', 'mfo', 'phone', 'email', 'director_name'],
            ''
        )));
        $data = [
            'number' => $item['number'],
            'labor_number' => $item['labor_number'],
            'suffix' => SUFFIX,
            'contract_date' => $item['date'],
            'valid_until' => substr($item['date'], 0, 4) . '-12-31',
            'rent_amount' => Contract::DEFAULT_RENT,
            'place_ru' => PLACE_RU,
            'place_en' => PLACE_EN,
            'company_id' => $item['company'] ? $companyIds[$item['company']['key']] : null,
            'driver_id' => $driverIds[$code($item['passport'])],
            'driver_name' => $item['name'],
            'driver_short_name' => $item['short_name'],
            'passport_number' => $item['passport'],
            'passport_date' => $item['passport_date'],
            'passport_issuer_ru' => Transliterator::issuer($item['issuer'], 'ru'),
            'passport_issuer_en' => Transliterator::issuer($item['issuer'], 'en'),
            'driver_address_ru' => Transliterator::ru($item['address']),
            'driver_address_en' => Transliterator::en($item['address']),
            'source' => 'excel',
            'source_row' => $line,
        ] + $vehicle($item, 'tractor') + $vehicle($item, 'trailer') + $companyFields;
        $insert ??= $pdo->prepare('INSERT INTO contracts (' . implode(', ', array_keys($data)) . ') VALUES (:' . implode(', :', array_keys($data)) . ')');
        $insert->execute($data);
        $report[$line] = ['kiritildi', $item['company'] ? '' : 'kompaniyasiz', $item['number']];
    }
    foreach (array_unique(array_map(fn($item) => $driverIds[$code($item['passport'])], $new)) as $driverId) {
        Contract::syncDriver($driverId);
    }

    $next = Contract::nextNumber();
    $duplicates = (int)$pdo->query("SELECT COUNT(*) - COUNT(DISTINCT number) FROM contracts WHERE source = 'excel'")->fetchColumn();
    $pdo->exec($commit ? 'COMMIT' : 'ROLLBACK');
} catch (Throwable $e) {
    $pdo->exec('ROLLBACK');
    throw $e;
}

// ---------------------------------------------------------------- 3. Hisobot (shaxsiy ma'lumotsiz: faqat qator, raqam va sabab)
ksort($report);
$reportFile = $root . '/storage/import_report.csv';
$out = fopen($reportFile, 'w');
fputcsv($out, ['excel_qatori', 'holat', 'sabab', 'shartnoma_raqami'], ',', '"', '');
$totals = $reasons = [];
foreach ($report as $line => [$status, $reason, $number]) {
    fputcsv($out, [$line, $status, $reason, $number], ',', '"', '');
    $totals[$status] = ($totals[$status] ?? 0) + 1;
    if ($status === 'tekshirish kerak') {
        $reasons[$reason][] = $line;
    }
}
fclose($out);
chmod($reportFile, 0600);

echo $commit ? "IMPORT BAJARILDI\n" : "SINOV: bazada hech narsa o'zgarmadi\n";
printf("Jami qator: %d (hisobotda %d)\n", count($rows), count($report));
foreach ($totals as $status => $count) {
    printf("  %-18s %d\n", $status, $count);
}
printf("Yangi haydovchi: %d, yangi kompaniya: %d\n", $createdDrivers, count($createdCompanies));
printf("Takror raqamlar: %d, keyingi yangi raqam: %d\n", $duplicates, $next);
printf("Kompaniyasiz kiritilgan: %d\n", count(array_filter($report, fn($r) => $r[1] === 'kompaniyasiz')));
$sharedInn = array_filter(array_count_values(array_map('strval', $innVotes)), fn($count) => $count > 1);
echo 'Bitta STIR bir nechta nomda: ' . ($sharedInn ? implode(', ', array_keys($sharedInn)) : 'yo\'q') . "\n";
if ($reasons) {
    echo "Tekshirish kerak (Excel qatorlari):\n";
    foreach ($reasons as $reason => $lines) {
        echo "  {$reason}: " . implode(', ', $lines) . "\n";
    }
}
echo "To'liq hisobot: storage/import_report.csv\n";
