<?php

namespace App\Models;

use App\Database\Database;
use PDO;

class Waybill
{
    public const STATUSES = [
        'draft' => 'Qoralama',
        'issued' => 'Berilgan',
        'closed' => 'Yopilgan',
        'cancelled' => 'Bekor qilingan',
    ];

    public const STATUS_CLASSES = [
        'draft' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
        'issued' => 'bg-blue-100 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800',
        'closed' => 'bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
        'cancelled' => 'bg-rose-100 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
    ];

    public const TRIP_TYPES = [
        'domestic' => 'Ichki tashuv',
        'international' => 'Xalqaro tashuv',
    ];

    /** Yozish mumkin bo'lgan ustunlar (raqam va sanalar alohida boshqariladi) */
    private const COLUMNS = [
        'status', 'trip_type', 'issue_date', 'valid_from', 'valid_to',
        'company_id', 'asmap_unit_id', 'driver_id', 'vehicle_id', 'trailer_id',
        'company_name', 'company_inn', 'company_phone', 'asmap_number', 'driver_name', 'driver_short_name',
        'vehicle_plate', 'vehicle_model', 'vehicle_license', 'trailer_plate', 'trailer_model', 'trailer_license',
        'route_from', 'route_to', 'customer', 'cargo_name', 'cargo_weight', 'cmr_number', 'planned_distance',
        'planned_departure', 'planned_return', 'actual_departure', 'actual_return',
        'odometer_start', 'odometer_end', 'fuel_start', 'fuel_issued', 'fuel_end',
        'notes', 'expiry_warnings', 'cancel_reason', 'issued_at', 'closed_at',
    ];

    private static function where(?int $companyId, ?string $status, ?string $search): array
    {
        $sql = ' WHERE 1 = 1';
        $params = [];
        if ($companyId) {
            $sql .= ' AND company_id = :company_id';
            $params[':company_id'] = $companyId;
        }
        if ($status) {
            $sql .= ' AND status = :status';
            $params[':status'] = $status;
        }
        if ($search) {
            $sql .= ' AND (number LIKE :s OR driver_name LIKE :s OR vehicle_plate LIKE :s OR trailer_plate LIKE :s OR route_from LIKE :s OR route_to LIKE :s OR customer LIKE :s OR cmr_number LIKE :s)';
            $params[':s'] = "%{$search}%";
        }
        return [$sql, $params];
    }

    public static function count(?int $companyId = null, ?string $status = null, ?string $search = null): int
    {
        [$where, $params] = self::where($companyId, $status, $search);
        $stmt = Database::getConnection()->prepare('SELECT COUNT(*) FROM waybills' . $where);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function all(?int $companyId = null, ?string $status = null, ?string $search = null, int $limit = 20, int $offset = 0): array
    {
        [$where, $params] = self::where($companyId, $status, $search);
        $stmt = Database::getConnection()->prepare("SELECT * FROM waybills{$where} ORDER BY issue_date DESC, id DESC LIMIT {$limit} OFFSET {$offset}");
        $stmt->execute($params);
        return array_map([self::class, 'withTotals'], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM waybills WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::withTotals($row) : null;
    }

    /** Yopilgan varaqa uchun bosib o'tilgan yo'l va yoqilg'i sarfini hisoblaydi */
    private static function withTotals(array $row): array
    {
        $row['distance'] = null;
        $row['fuel_used'] = null;
        $row['fuel_per_100'] = null;
        if ($row['status'] === 'closed') {
            $row['distance'] = round((float)$row['odometer_end'] - (float)$row['odometer_start'], 1);
            $row['fuel_used'] = round((float)$row['fuel_start'] + (float)$row['fuel_issued'] - (float)$row['fuel_end'], 2);
            if ($row['distance'] > 0) {
                $row['fuel_per_100'] = round($row['fuel_used'] / $row['distance'] * 100, 1);
            }
        }
        return $row;
    }

    private static function nextNumber(PDO $pdo, string $year): string
    {
        $prefix = "YV-{$year}-";
        $stmt = $pdo->prepare('SELECT MAX(CAST(SUBSTR(number, 9) AS INTEGER)) FROM waybills WHERE number LIKE ?');
        $stmt->execute([$prefix . '%']);
        return $prefix . str_pad((string)((int)$stmt->fetchColumn() + 1), 4, '0', STR_PAD_LEFT);
    }

    /** @return array{id: int, number: string} */
    public static function create(array $data): array
    {
        $pdo = Database::getConnection();
        $fields = array_values(array_intersect(self::COLUMNS, array_keys($data)));

        // Raqam va yozuv bitta yozish tranzaksiyasida, shunda ikki varaqa bir xil raqam olmaydi
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $number = self::nextNumber($pdo, substr($data['issue_date'], 0, 4));
            $params = [':number' => $number];
            foreach ($fields as $field) {
                $params[":{$field}"] = $data[$field];
            }
            $pdo->prepare('INSERT INTO waybills (number, ' . implode(', ', $fields) . ') VALUES (:number, :' . implode(', :', $fields) . ')')->execute($params);
            $id = (int)$pdo->lastInsertId();
            $pdo->exec('COMMIT');
        } catch (\Throwable $e) {
            $pdo->exec('ROLLBACK');
            throw $e;
        }
        return ['id' => $id, 'number' => $number];
    }

    /**
     * Holat shu orada o'zgargan bo'lsa (masalan, boshqa oynada berilgan bo'lsa), hech narsa yozilmaydi va false qaytadi.
     */
    public static function update(array $waybill, array $data): bool
    {
        $pdo = Database::getConnection();
        $fields = array_values(array_intersect(self::COLUMNS, array_keys($data)));
        $params = [':id' => $waybill['id'], ':old_status' => $waybill['status']];
        foreach ($fields as $field) {
            $params[":{$field}"] = $data[$field];
        }
        $set = implode(', ', array_map(fn($field) => "{$field} = :{$field}", $fields));

        $pdo->exec('BEGIN IMMEDIATE');
        try {
            // Qoralama boshqa yilga ko'chirilsa, raqami ham shu yilniki bo'ladi
            $year = substr($data['issue_date'] ?? $waybill['issue_date'], 0, 4);
            if ($waybill['status'] === 'draft' && substr($waybill['number'], 3, 4) !== $year) {
                $set .= ', number = :number';
                $params[':number'] = self::nextNumber($pdo, $year);
            }
            $stmt = $pdo->prepare("UPDATE waybills SET {$set}, updated_at = CURRENT_TIMESTAMP WHERE id = :id AND status = :old_status");
            $stmt->execute($params);
            $pdo->exec('COMMIT');
        } catch (\Throwable $e) {
            $pdo->exec('ROLLBACK');
            throw $e;
        }
        return $stmt->rowCount() > 0;
    }

    public static function deleteDraft(int $id): bool
    {
        $stmt = Database::getConnection()->prepare("DELETE FROM waybills WHERE id = ? AND status = 'draft'");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    /** Mashinaning oxirgi yopilgan varaqadagi spidometri va yoqilg'i qoldig'i: [vehicle_id => [odometer, fuel]] */
    public static function lastReadings(): array
    {
        $rows = Database::getConnection()->query("
            SELECT vehicle_id, odometer_end, fuel_end FROM waybills
            WHERE status = 'closed' AND vehicle_id IS NOT NULL ORDER BY actual_return, id
        ")->fetchAll(PDO::FETCH_ASSOC);
        $readings = [];
        foreach ($rows as $row) {
            $readings[$row['vehicle_id']] = ['odometer' => $row['odometer_end'], 'fuel' => $row['fuel_end']];
        }
        return $readings;
    }

    /** Forma ro'yxatlari: kompaniya bo'yicha brauzerda saralanadi */
    public static function formOptions(): array
    {
        $pdo = Database::getConnection();
        return [
            'drivers' => $pdo->query('SELECT id, company_id, full_name AS label FROM drivers ORDER BY full_name')->fetchAll(PDO::FETCH_ASSOC),
            'vehicles' => $pdo->query("SELECT id, company_id, type, paired_vehicle_id, plate_number || ' (' || model || ', ' || type || ')' AS label FROM vehicles ORDER BY plate_number")->fetchAll(PDO::FETCH_ASSOC),
            'units' => $pdo->query("
                SELECT a.id, a.company_id, a.driver_id, a.vehicle_id, a.trailer_id,
                       a.asmap_number || ': ' || d.short_name || ', ' || v.plate_number AS label
                FROM asmap_units a JOIN drivers d ON d.id = a.driver_id JOIN vehicles v ON v.id = a.vehicle_id
                WHERE a.status = 'active' ORDER BY a.id DESC
            ")->fetchAll(PDO::FETCH_ASSOC),
        ];
    }
}
