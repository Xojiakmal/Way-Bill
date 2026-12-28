<?php

namespace App\Models;

use App\Core\DateHelper;
use App\Core\Transliterator;
use App\Database\Database;
use PDO;

/**
 * Haydovchi shartnomasi: bitta raqam, bitta muddat va undan chiqadigan to'rtta hujjat.
 */
class Contract
{
    public const STATUSES = [
        'active' => 'Amalda',
        'expired' => 'Muddati tugagan',
        'cancelled' => 'Bekor qilingan',
    ];

    public const STATUS_CLASSES = [
        'active' => 'bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
        'expired' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
        'cancelled' => 'bg-rose-100 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
    ];

    public const DEFAULT_RENT = 1600000;

    /** Yozish mumkin bo'lgan ustunlar (raqam alohida tekshiriladi) */
    private const COLUMNS = [
        'labor_number', 'suffix', 'status', 'contract_date', 'valid_until', 'rent_amount', 'place_ru', 'place_en',
        'company_id', 'driver_id', 'tractor_id', 'trailer_id',
        'company_name_ru', 'company_name_en', 'company_inn', 'company_address_ru', 'company_address_en',
        'bank_account', 'bank_name_ru', 'bank_name_en', 'mfo', 'company_phone', 'company_email', 'director_ru', 'director_en',
        'driver_name', 'driver_short_name', 'passport_number', 'passport_date', 'passport_issuer_ru', 'passport_issuer_en',
        'driver_address_ru', 'driver_address_en', 'birth_date', 'license_number',
        'tractor_model', 'tractor_plate', 'trailer_model', 'trailer_plate',
        'doc_langs', 'source', 'source_row', 'cancel_reason',
    ];

    private static function where(array $filters): array
    {
        $sql = ' WHERE 1 = 1';
        $params = [];
        if (!empty($filters['company_id'])) {
            $sql .= ' AND company_id = :company_id';
            $params[':company_id'] = $filters['company_id'];
        }
        if (!empty($filters['driver_id'])) {
            $sql .= ' AND driver_id = :driver_id';
            $params[':driver_id'] = $filters['driver_id'];
        }
        if (!empty($filters['year'])) {
            $sql .= ' AND SUBSTR(contract_date, 1, 4) = :year';
            $params[':year'] = (string)$filters['year'];
        }
        if (!empty($filters['status'])) {
            $sql .= match ($filters['status']) {
                'cancelled' => " AND status = 'cancelled'",
                'expired' => " AND status = 'active' AND valid_until < :today",
                default => " AND status = 'active' AND valid_until >= :today",
            };
            if ($filters['status'] !== 'cancelled') {
                $params[':today'] = date('Y-m-d');
            }
        }
        if (!empty($filters['search'])) {
            // Raqam va pasport bo'shliqsiz solishtiriladi
            $sql .= " AND (CAST(number AS TEXT) = :exact OR number || '/' || suffix = :exact OR REPLACE(driver_name, ' ', '') LIKE :s
                OR REPLACE(passport_number, ' ', '') LIKE :s OR REPLACE(tractor_plate, ' ', '') LIKE :s OR REPLACE(trailer_plate, ' ', '') LIKE :s)";
            $params[':exact'] = ltrim($filters['search'], '№ ');
            $params[':s'] = '%' . str_replace(' ', '', $filters['search']) . '%';
        }
        return [$sql, $params];
    }

    public static function count(array $filters = []): int
    {
        [$where, $params] = self::where($filters);
        $stmt = Database::getConnection()->prepare('SELECT COUNT(*) FROM contracts' . $where);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function all(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        [$where, $params] = self::where($filters);
        $stmt = Database::getConnection()->prepare("SELECT * FROM contracts{$where} ORDER BY contract_date DESC, number DESC, id DESC LIMIT {$limit} OFFSET {$offset}");
        $stmt->execute($params);
        return array_map([self::class, 'withState'], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM contracts WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::withState($row) : null;
    }

    /** @return string[] Shartnomalar bor yillar, yangisi birinchi */
    public static function years(): array
    {
        return Database::getConnection()->query('SELECT DISTINCT SUBSTR(contract_date, 1, 4) FROM contracts ORDER BY 1 DESC')->fetchAll(PDO::FETCH_COLUMN);
    }

    private static function withState(array $row): array
    {
        $row['state'] = $row['status'] === 'active' && $row['valid_until'] < date('Y-m-d') ? 'expired' : $row['status'];
        $row['full_number'] = self::fullNumber((int)$row['number'], $row['suffix']);
        $row['labor_full_number'] = self::fullNumber((int)($row['labor_number'] ?? $row['number']), $row['suffix']);
        return $row;
    }

    private static function fullNumber(int $number, ?string $suffix): string
    {
        return $number . ((string)$suffix !== '' ? "/{$suffix}" : '');
    }

    /** Raqam yil boshida qaytadan boshlanmaydi: ofisdagi ketma-ketlik uzluksiz davom etadi */
    public static function nextNumber(): int
    {
        $pdo = Database::getConnection();
        $max = $pdo->query('SELECT MAX(number) FROM contracts')->fetchColumn()
            ?? $pdo->query('SELECT MAX(contract_seq_number) FROM drivers')->fetchColumn();
        return (int)$max + 1;
    }

    /**
     * @param int|null $number Bo'sh bo'lsa navbatdagi raqam beriladi
     * @return array{id: int, number: int}|null Raqam band bo'lsa null
     */
    public static function create(array $data, ?int $number = null): ?array
    {
        $pdo = Database::getConnection();
        $fields = array_values(array_intersect(self::COLUMNS, array_keys($data)));

        // Raqam va yozuv bitta yozish tranzaksiyasida, shunda ikki shartnoma bir xil raqam olmaydi
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            if ($number !== null && self::numberTaken($number, (string)($data['suffix'] ?? ''))) {
                $pdo->exec('ROLLBACK');
                return null;
            }
            $number ??= self::nextNumber();
            $params = [':number' => $number];
            foreach ($fields as $field) {
                $params[":{$field}"] = $data[$field];
            }
            $pdo->prepare('INSERT INTO contracts (number, ' . implode(', ', $fields) . ') VALUES (:number, :' . implode(', :', $fields) . ')')->execute($params);
            $id = (int)$pdo->lastInsertId();
            self::syncDriver((int)($data['driver_id'] ?? 0));
            $pdo->exec('COMMIT');
        } catch (\Throwable $e) {
            $pdo->exec('ROLLBACK');
            throw $e;
        }
        return ['id' => $id, 'number' => $number];
    }

    /** Raqam band yoki shartnoma shu orada bekor qilingan bo'lsa, hech narsa yozilmaydi va false qaytadi */
    public static function update(array $contract, array $data, ?int $number = null): bool
    {
        $pdo = Database::getConnection();
        $number ??= (int)$contract['number'];
        $suffix = (string)($data['suffix'] ?? $contract['suffix']);
        $fields = array_values(array_intersect(self::COLUMNS, array_keys($data)));
        $params = [':id' => $contract['id'], ':number' => $number];
        foreach ($fields as $field) {
            $params[":{$field}"] = $data[$field];
        }
        $set = implode(', ', array_map(fn($field) => "{$field} = :{$field}", $fields));

        $pdo->exec('BEGIN IMMEDIATE');
        try {
            // Eski bazadan kelgan takror raqam o'zgartirilmasa, tahrirlashga to'sqinlik qilmaydi
            $changed = $number !== (int)$contract['number'] || $suffix !== (string)$contract['suffix'];
            if ($changed && self::numberTaken($number, $suffix, (int)$contract['id'])) {
                $pdo->exec('ROLLBACK');
                return false;
            }
            $stmt = $pdo->prepare("UPDATE contracts SET number = :number, {$set}, updated_at = CURRENT_TIMESTAMP WHERE id = :id AND status = 'active'");
            $stmt->execute($params);
            self::syncDriver((int)$contract['driver_id']);
            self::syncDriver((int)($data['driver_id'] ?? 0));
            $pdo->exec('COMMIT');
        } catch (\Throwable $e) {
            $pdo->exec('ROLLBACK');
            throw $e;
        }
        return $stmt->rowCount() > 0;
    }

    /** Chop etishda tanlangan tillar. Bekor qilingan shartnomada ham saqlanadi. */
    public static function saveDocLangs(int $id, array $langs): void
    {
        Database::getConnection()->prepare('UPDATE contracts SET doc_langs = ? WHERE id = ?')->execute([json_encode($langs), $id]);
    }

    /** Haydovchi shu kompaniyada birinchi shartnoma tuzgan sana */
    public static function firstDate(array $contract): string
    {
        $stmt = Database::getConnection()->prepare("SELECT MIN(contract_date) FROM contracts WHERE driver_id = ? AND company_id = ? AND status = 'active'");
        $stmt->execute([$contract['driver_id'], $contract['company_id']]);
        return $stmt->fetchColumn() ?: $contract['contract_date'];
    }

    private static function numberTaken(int $number, string $suffix, int $exceptId = 0): bool
    {
        $stmt = Database::getConnection()->prepare('SELECT 1 FROM contracts WHERE number = ? AND suffix = ? AND id != ? LIMIT 1');
        $stmt->execute([$number, $suffix, $exceptId]);
        return (bool)$stmt->fetchColumn();
    }

    /** Haydovchi kartasi va ASMAP oynalari uchun oxirgi amaldagi shartnoma raqamini yangilaydi (0 — shartnoma yo'q) */
    public static function syncDriver(int $driverId): void
    {
        if (!$driverId) {
            return;
        }
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT number, labor_number, suffix FROM contracts WHERE driver_id = ? AND status = 'active' ORDER BY contract_date DESC, id DESC LIMIT 1");
        $stmt->execute([$driverId]);
        $last = $stmt->fetch(PDO::FETCH_ASSOC);
        $pdo->prepare('UPDATE drivers SET contract_seq_number = ?, lease_contract_number = ? WHERE id = ?')->execute([
            $last ? (int)($last['labor_number'] ?? $last['number']) : 0,
            $last ? self::fullNumber((int)$last['number'], $last['suffix']) : null,
            $driverId,
        ]);
    }

    /**
     * Yangi shartnoma formasi uchun haydovchi, kompaniya va mashina ma'lumotlari.
     * Kalitlar forma maydonlari bilan bir xil, shuning uchun brauzer ularni to'g'ridan-to'g'ri qo'yadi.
     */
    public static function formOptions(): array
    {
        $pdo = Database::getConnection();

        $companies = [];
        foreach ($pdo->query('SELECT * FROM companies ORDER BY name') as $row) {
            $companies[] = ['id' => (int)$row['id'], 'label' => $row['name'], 'fields' => self::companyFields($row)];
        }

        $drivers = [];
        foreach ($pdo->query('SELECT * FROM drivers ORDER BY full_name') as $row) {
            $drivers[] = [
                'id' => (int)$row['id'],
                'company_id' => $row['company_id'] === null ? null : (int)$row['company_id'],
                'label' => "{$row['full_name']} ({$row['passport_series']})",
                'fields' => self::driverFields($row),
            ];
        }

        $vehicles = $pdo->query("SELECT id, type, plate_number, model, plate_number || ' (' || model || ', ' || type || ')' AS label FROM vehicles ORDER BY plate_number")->fetchAll(PDO::FETCH_ASSOC);

        return ['companies' => $companies, 'drivers' => $drivers, 'vehicles' => $vehicles];
    }

    public static function companyFields(array $company): array
    {
        return [
            'company_name_ru' => Transliterator::company($company['name'], 'ru'),
            'company_name_en' => Transliterator::company($company['name'], 'en'),
            'company_inn' => (string)$company['inn'],
            'company_address_ru' => Transliterator::ru($company['address']),
            'company_address_en' => Transliterator::en($company['address']),
            'bank_account' => (string)$company['bank_account'],
            'bank_name_ru' => Transliterator::ru($company['bank_name']),
            'bank_name_en' => Transliterator::en($company['bank_name']),
            'mfo' => (string)$company['mfo'],
            'company_phone' => (string)$company['phone'],
            'company_email' => (string)$company['email'],
            'director_ru' => Transliterator::ru($company['director_name']),
            'director_en' => Transliterator::en($company['director_name']),
        ];
    }

    private static function driverFields(array $driver): array
    {
        $address = implode(', ', array_filter([$driver['region'], $driver['district'], $driver['address']]));
        return [
            'driver_name' => $driver['full_name'],
            'driver_short_name' => $driver['short_name'],
            'passport_number' => $driver['passport_series'],
            'passport_date' => DateHelper::display($driver['passport_date']),
            'passport_issuer_ru' => Transliterator::issuer($driver['passport_issuer'], 'ru'),
            'passport_issuer_en' => Transliterator::issuer($driver['passport_issuer'], 'en'),
            'driver_address_ru' => Transliterator::ru($address),
            'driver_address_en' => Transliterator::en($address),
            'birth_date' => DateHelper::display($driver['birth_date']),
            'license_number' => (string)$driver['license_number'],
            'tractor_id' => (string)$driver['tractor_id'],
            'tractor_model' => (string)$driver['tractor_model'],
            'tractor_plate' => (string)$driver['tractor_plate'],
            'trailer_id' => (string)$driver['trailer_id'],
            'trailer_model' => (string)$driver['trailer_model'],
            'trailer_plate' => (string)$driver['trailer_plate'],
        ];
    }
}
