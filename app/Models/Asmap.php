<?php

namespace App\Models;

use App\Database\Database;
use DateTime;
use PDO;

class Asmap
{
    public const STATUSES = [
        'active' => 'Faol reysda',
        'maintenance' => "Ta'mirda",
        'inactive' => 'Nofaol',
    ];

    public static function count(?int $companyId = null, ?string $search = null): int
    {
        $pdo = Database::getConnection();
        $sql = "SELECT COUNT(*) FROM asmap_units a
                LEFT JOIN companies c ON a.company_id = c.id
                LEFT JOIN drivers d ON a.driver_id = d.id
                LEFT JOIN vehicles v ON a.vehicle_id = v.id
                LEFT JOIN vehicles tr ON a.trailer_id = tr.id
                WHERE 1=1";
        $params = [];

        if ($companyId !== null) {
            $sql .= " AND a.company_id = :company_id";
            $params[':company_id'] = $companyId;
        }

        if (!empty($search)) {
            $cleanSearch = trim(str_replace(' ', '', $search));
            $sql .= " AND (
                REPLACE(a.asmap_number, ' ', '') LIKE :search_clean
                OR REPLACE(d.full_name, ' ', '') LIKE :search_clean
                OR REPLACE(d.short_name, ' ', '') LIKE :search_clean
                OR REPLACE(v.plate_number, ' ', '') LIKE :search_clean
                OR REPLACE(tr.plate_number, ' ', '') LIKE :search_clean
                OR REPLACE(a.vehicle_lease_number, ' ', '') LIKE :search_clean
                OR REPLACE(a.trailer_lease_number, ' ', '') LIKE :search_clean
                OR c.name LIKE :search
            )";
            $params[':search_clean'] = '%' . $cleanSearch . '%';
            $params[':search'] = '%' . trim($search) . '%';
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function all(?int $companyId = null, ?string $search = null, int $limit = 20, int $offset = 0): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT 
                    a.*,
                    c.name AS company_name,
                    c.inn AS company_inn,
                    d.full_name AS driver_full_name,
                    d.short_name AS driver_short_name,
                    d.passport_series AS driver_passport,
                    d.passport_date AS driver_passport_date,
                    d.region AS driver_region,
                    d.contract_seq_number AS driver_contract_seq,
                    v.plate_number AS vehicle_plate,
                    v.model AS vehicle_model,
                    v.type AS vehicle_type,
                    v.serial_number AS vehicle_serial,
                    v.license_number AS vehicle_license_number,
                    v.license_end_date AS vehicle_license_end_date,
                    tr.plate_number AS trailer_plate,
                    tr.model AS trailer_model,
                    tr.type AS trailer_type,
                    tr.serial_number AS trailer_serial,
                    tr.license_number AS trailer_license_number,
                    tr.license_end_date AS trailer_license_end_date,
                    tr.customs_number AS trailer_customs_number,
                    tr.customs_end_date AS trailer_customs_end_date,
                    tr.max_weight AS trailer_max_weight,
                    tr.max_volume AS trailer_max_volume
                FROM asmap_units a
                LEFT JOIN companies c ON a.company_id = c.id
                LEFT JOIN drivers d ON a.driver_id = d.id
                LEFT JOIN vehicles v ON a.vehicle_id = v.id
                LEFT JOIN vehicles tr ON a.trailer_id = tr.id
                WHERE 1=1";
        $params = [];

        if ($companyId !== null) {
            $sql .= " AND a.company_id = :company_id";
            $params[':company_id'] = $companyId;
        }

        if (!empty($search)) {
            $cleanSearch = trim(str_replace(' ', '', $search));
            $sql .= " AND (
                REPLACE(a.asmap_number, ' ', '') LIKE :search_clean
                OR REPLACE(d.full_name, ' ', '') LIKE :search_clean
                OR REPLACE(d.short_name, ' ', '') LIKE :search_clean
                OR REPLACE(v.plate_number, ' ', '') LIKE :search_clean
                OR REPLACE(tr.plate_number, ' ', '') LIKE :search_clean
                OR REPLACE(a.vehicle_lease_number, ' ', '') LIKE :search_clean
                OR REPLACE(a.trailer_lease_number, ' ', '') LIKE :search_clean
                OR c.name LIKE :search
            )";
            $params[':search_clean'] = '%' . $cleanSearch . '%';
            $params[':search'] = '%' . trim($search) . '%';
        }

        $sql .= " ORDER BY a.id DESC LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map([self::class, 'formatRowStatuses'], $rows);
    }

    /** Butun ro'yxat bo'yicha (faqat joriy sahifa emas) balans va arenda sonlari. */
    public static function ownershipStats(?int $companyId = null, ?string $search = null): array
    {
        $balance = 0;
        $total = self::count($companyId, $search);
        foreach (self::all($companyId, $search, max(1, $total)) as $u) {
            if ($u['vehicle_is_balance'] && (empty($u['trailer_id']) || $u['trailer_is_balance'])) {
                $balance++;
            }
        }
        return ['balance' => $balance, 'lease' => $total - $balance];
    }

    public static function countByDriver(int $driverId): int
    {
        $stmt = Database::getConnection()->prepare('SELECT COUNT(*) FROM asmap_units WHERE driver_id = ?');
        $stmt->execute([$driverId]);
        return (int)$stmt->fetchColumn();
    }

    public static function countByVehicle(int $vehicleId): int
    {
        $stmt = Database::getConnection()->prepare('SELECT COUNT(*) FROM asmap_units WHERE vehicle_id = ? OR trailer_id = ?');
        $stmt->execute([$vehicleId, $vehicleId]);
        return (int)$stmt->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT 
                    a.*,
                    c.name AS company_name,
                    c.inn AS company_inn,
                    c.phone AS company_phone,
                    d.full_name AS driver_full_name,
                    d.short_name AS driver_short_name,
                    d.passport_series AS driver_passport,
                    d.passport_date AS driver_passport_date,
                    d.passport_issuer AS driver_passport_issuer,
                    d.region AS driver_region,
                    d.district AS driver_district,
                    d.address AS driver_address,
                    d.contract_seq_number AS driver_contract_seq,
                    v.plate_number AS vehicle_plate,
                    v.model AS vehicle_model,
                    v.type AS vehicle_type,
                    v.serial_number AS vehicle_serial,
                    v.license_number AS vehicle_license_number,
                    v.license_start_date AS vehicle_license_start_date,
                    v.license_end_date AS vehicle_license_end_date,
                    tr.plate_number AS trailer_plate,
                    tr.model AS trailer_model,
                    tr.type AS trailer_type,
                    tr.serial_number AS trailer_serial,
                    tr.license_number AS trailer_license_number,
                    tr.license_start_date AS trailer_license_start_date,
                    tr.license_end_date AS trailer_license_end_date,
                    tr.customs_number AS trailer_customs_number,
                    tr.customs_start_date AS trailer_customs_start_date,
                    tr.customs_end_date AS trailer_customs_end_date,
                    tr.max_weight AS trailer_max_weight,
                    tr.max_volume AS trailer_max_volume
                FROM asmap_units a
                LEFT JOIN companies c ON a.company_id = c.id
                LEFT JOIN drivers d ON a.driver_id = d.id
                LEFT JOIN vehicles v ON a.vehicle_id = v.id
                LEFT JOIN vehicles tr ON a.trailer_id = tr.id
                WHERE a.id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::formatRowStatuses($row) : null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();

        $asmapNumber = self::getNextAsmapNumber();

        $stmt = $pdo->prepare("
            INSERT INTO asmap_units (
                company_id, driver_id, vehicle_id, trailer_id, asmap_number,
                vehicle_is_balance, vehicle_lease_number, vehicle_lease_start_date, vehicle_lease_end_date,
                trailer_is_balance, trailer_lease_number, trailer_lease_start_date, trailer_lease_end_date,
                status, notes
            ) VALUES (
                :company_id, :driver_id, :vehicle_id, :trailer_id, :asmap_number,
                :vehicle_is_balance, :vehicle_lease_number, :vehicle_lease_start_date, :vehicle_lease_end_date,
                :trailer_is_balance, :trailer_lease_number, :trailer_lease_start_date, :trailer_lease_end_date,
                :status, :notes
            )
        ");

        $stmt->execute([
            ':company_id' => (int)$data['company_id'],
            ':driver_id' => (int)$data['driver_id'],
            ':vehicle_id' => (int)$data['vehicle_id'],
            ':trailer_id' => !empty($data['trailer_id']) ? (int)$data['trailer_id'] : null,
            ':asmap_number' => $asmapNumber,
            ':vehicle_is_balance' => !empty($data['vehicle_is_balance']) ? 1 : 0,
            ':vehicle_lease_number' => empty($data['vehicle_is_balance']) && !empty($data['vehicle_lease_number']) ? trim($data['vehicle_lease_number']) : null,
            ':vehicle_lease_start_date' => empty($data['vehicle_is_balance']) && !empty($data['vehicle_lease_start_date']) ? $data['vehicle_lease_start_date'] : null,
            ':vehicle_lease_end_date' => empty($data['vehicle_is_balance']) && !empty($data['vehicle_lease_end_date']) ? $data['vehicle_lease_end_date'] : null,
            ':trailer_is_balance' => !empty($data['trailer_is_balance']) ? 1 : 0,
            ':trailer_lease_number' => empty($data['trailer_is_balance']) && !empty($data['trailer_lease_number']) ? trim($data['trailer_lease_number']) : null,
            ':trailer_lease_start_date' => empty($data['trailer_is_balance']) && !empty($data['trailer_lease_start_date']) ? $data['trailer_lease_start_date'] : null,
            ':trailer_lease_end_date' => empty($data['trailer_is_balance']) && !empty($data['trailer_lease_end_date']) ? $data['trailer_lease_end_date'] : null,
            ':status' => $data['status'] ?? 'active',
            ':notes' => !empty($data['notes']) ? trim($data['notes']) : null
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            UPDATE asmap_units SET
                driver_id = :driver_id,
                vehicle_id = :vehicle_id,
                trailer_id = :trailer_id,
                vehicle_is_balance = :vehicle_is_balance,
                vehicle_lease_number = :vehicle_lease_number,
                vehicle_lease_start_date = :vehicle_lease_start_date,
                vehicle_lease_end_date = :vehicle_lease_end_date,
                trailer_is_balance = :trailer_is_balance,
                trailer_lease_number = :trailer_lease_number,
                trailer_lease_start_date = :trailer_lease_start_date,
                trailer_lease_end_date = :trailer_lease_end_date,
                status = :status,
                notes = :notes,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id,
            ':driver_id' => (int)$data['driver_id'],
            ':vehicle_id' => (int)$data['vehicle_id'],
            ':trailer_id' => !empty($data['trailer_id']) ? (int)$data['trailer_id'] : null,
            ':vehicle_is_balance' => !empty($data['vehicle_is_balance']) ? 1 : 0,
            ':vehicle_lease_number' => empty($data['vehicle_is_balance']) && !empty($data['vehicle_lease_number']) ? trim($data['vehicle_lease_number']) : null,
            ':vehicle_lease_start_date' => empty($data['vehicle_is_balance']) && !empty($data['vehicle_lease_start_date']) ? $data['vehicle_lease_start_date'] : null,
            ':vehicle_lease_end_date' => empty($data['vehicle_is_balance']) && !empty($data['vehicle_lease_end_date']) ? $data['vehicle_lease_end_date'] : null,
            ':trailer_is_balance' => !empty($data['trailer_is_balance']) ? 1 : 0,
            ':trailer_lease_number' => empty($data['trailer_is_balance']) && !empty($data['trailer_lease_number']) ? trim($data['trailer_lease_number']) : null,
            ':trailer_lease_start_date' => empty($data['trailer_is_balance']) && !empty($data['trailer_lease_start_date']) ? $data['trailer_lease_start_date'] : null,
            ':trailer_lease_end_date' => empty($data['trailer_is_balance']) && !empty($data['trailer_lease_end_date']) ? $data['trailer_lease_end_date'] : null,
            ':status' => $data['status'] ?? 'active',
            ':notes' => !empty($data['notes']) ? trim($data['notes']) : null
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM asmap_units WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public static function getNextAsmapNumber(): string
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT MAX(id) FROM asmap_units");
        $max = (int)$stmt->fetchColumn();
        $next = $max + 1;
        return sprintf("ASMAP-UZ-%04d", $next);
    }

    public static function getAvailableDrivers(?int $companyId = null): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT id, full_name, short_name, passport_series, region, company_id FROM drivers WHERE 1=1";
        $params = [];
        if ($companyId !== null) {
            $sql .= " AND (company_id = :company_id OR company_id IS NULL)";
            $params[':company_id'] = $companyId;
        }
        $sql .= " ORDER BY full_name ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAvailableTractorsAndTrailers(?int $companyId = null): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT id, plate_number, model, type, company_id, paired_vehicle_id FROM vehicles WHERE type IN ('Tortuvchi', 'Tirkama')";
        $params = [];
        if ($companyId !== null) {
            $sql .= " AND company_id = :company_id";
            $params[':company_id'] = $companyId;
        }
        $sql .= " ORDER BY plate_number ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAvailableSemiTrailers(?int $companyId = null): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT id, plate_number, model, type, company_id FROM vehicles WHERE type IN ('Yarim tirkama', 'Tirkama')";
        $params = [];
        if ($companyId !== null) {
            $sql .= " AND company_id = :company_id";
            $params[':company_id'] = $companyId;
        }
        $sql .= " ORDER BY plate_number ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private static function formatRowStatuses(array $row): array
    {
        $now = new DateTime('today');
        $row['status_label'] = self::STATUSES[$row['status']] ?? $row['status'];

        // Mashina litsenziya holati
        if (!empty($row['vehicle_license_end_date'])) {
            $row['vehicle_license_status'] = self::computeDateStatus($row['vehicle_license_end_date'], $now);
        } else {
            $row['vehicle_license_status'] = null;
        }

        // Tirkama litsenziya va bojxona holati
        if (!empty($row['trailer_license_end_date'])) {
            $row['trailer_license_status'] = self::computeDateStatus($row['trailer_license_end_date'], $now);
        } else {
            $row['trailer_license_status'] = null;
        }

        if (!empty($row['trailer_customs_end_date'])) {
            $row['trailer_customs_status'] = self::computeDateStatus($row['trailer_customs_end_date'], $now);
        } else {
            $row['trailer_customs_status'] = null;
        }

        // Arenda muddatlari holati
        if (empty($row['vehicle_is_balance']) && !empty($row['vehicle_lease_end_date'])) {
            $row['vehicle_lease_status'] = self::computeDateStatus($row['vehicle_lease_end_date'], $now);
        } else {
            $row['vehicle_lease_status'] = null;
        }

        if (empty($row['trailer_is_balance']) && !empty($row['trailer_lease_end_date'])) {
            $row['trailer_lease_status'] = self::computeDateStatus($row['trailer_lease_end_date'], $now);
        } else {
            $row['trailer_lease_status'] = null;
        }

        return $row;
    }

    private static function computeDateStatus(string $dateStr, DateTime $now): array
    {
        $end = new DateTime($dateStr);
        $diff = $now->diff($end);
        $isPast = $end < $now;
        $days = (int)$diff->format('%r%a');

        if ($isPast) {
            return [
                'status' => 'expired',
                'label' => "Muddati o'tgan (" . abs($days) . " kun oldin)",
                'short_label' => "Muddati o'tgan",
                'badge_class' => 'bg-rose-100 text-rose-700 border-rose-200 ring-1 ring-rose-500/20 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
                'icon' => 'danger'
            ];
        }

        if ($days <= 30) {
            return [
                'status' => 'warning',
                'label' => "Tugashiga {$days} kun qoldi",
                'short_label' => "{$days} kun qoldi",
                'badge_class' => 'bg-amber-100 text-amber-800 border-amber-200 ring-1 ring-amber-500/20 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
                'icon' => 'warning'
            ];
        }

        return [
            'status' => 'active',
            'label' => 'Faol',
            'short_label' => 'Faol',
            'badge_class' => 'bg-emerald-100 text-emerald-700 border-emerald-200 ring-1 ring-emerald-500/20 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
            'icon' => 'check'
        ];
    }
}
