<?php

namespace App\Models;

use App\Database\Database;
use PDO;
use DateTime;

class Vehicle
{
    public const TYPE_TRACTOR = 'Tortuvchi';
    public const TYPE_TRAILER = 'Tirkama';
    public const TYPE_SEMI_TRAILER = 'Yarim tirkama';

    public static function getTypes(): array
    {
        return [
            self::TYPE_TRACTOR,
            self::TYPE_TRAILER,
            self::TYPE_SEMI_TRAILER
        ];
    }

    public static function count(?int $companyId = null, ?string $type = null, ?string $search = null): int
    {
        $pdo = Database::getConnection();
        $sql = "SELECT COUNT(*) FROM vehicles v WHERE 1=1";
        $params = [];

        if ($companyId !== null) {
            $sql .= " AND v.company_id = :company_id";
            $params[':company_id'] = $companyId;
        }

        if (!empty($type) && in_array($type, self::getTypes(), true)) {
            $sql .= " AND v.type = :type";
            $params[':type'] = $type;
        }

        if (!empty($search)) {
            $cleanSearch = trim(str_replace(' ', '', $search));
            $sql .= " AND (REPLACE(v.plate_number, ' ', '') LIKE :search OR v.model LIKE :search_model)";
            $params[':search'] = '%' . $cleanSearch . '%';
            $params[':search_model'] = '%' . trim($search) . '%';
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function all(?int $companyId = null, ?string $type = null, ?string $search = null, int $limit = 20, int $offset = 0): array
    {
        $pdo = Database::getConnection();
        
        $sql = "SELECT v.*, 
                       c.name as company_name,
                       p.plate_number as paired_plate_number,
                       p.model as paired_model,
                       p.type as paired_type
                FROM vehicles v 
                JOIN companies c ON v.company_id = c.id 
                LEFT JOIN vehicles p ON v.paired_vehicle_id = p.id
                WHERE 1=1";
        $params = [];

        if ($companyId !== null) {
            $sql .= " AND v.company_id = :company_id";
            $params[':company_id'] = $companyId;
        }

        if (!empty($type) && in_array($type, self::getTypes(), true)) {
            $sql .= " AND v.type = :type";
            $params[':type'] = $type;
        }

        if (!empty($search)) {
            $cleanSearch = trim(str_replace(' ', '', $search));
            $sql .= " AND (REPLACE(v.plate_number, ' ', '') LIKE :search OR v.model LIKE :search_model)";
            $params[':search'] = '%' . $cleanSearch . '%';
            $params[':search_model'] = '%' . trim($search) . '%';
        }

        $sql .= " ORDER BY v.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $vehicles = $stmt->fetchAll();

        // Har bir mashina uchun holat ma'lumotlarini hisoblaymiz
        foreach ($vehicles as &$v) {
            $v['license_status'] = self::calculateExpiryStatus($v['license_end_date']);
            $v['customs_status'] = $v['customs_end_date'] ? self::calculateExpiryStatus($v['customs_end_date']) : null;
        }

        return $vehicles;
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT v.*, 
                   c.name as company_name,
                   p.plate_number as paired_plate_number,
                   p.model as paired_model,
                   p.type as paired_type
            FROM vehicles v 
            JOIN companies c ON v.company_id = c.id 
            LEFT JOIN vehicles p ON v.paired_vehicle_id = p.id
            WHERE v.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $vehicle = $stmt->fetch();
        if ($vehicle) {
            $vehicle['license_status'] = self::calculateExpiryStatus($vehicle['license_end_date']);
            $vehicle['customs_status'] = $vehicle['customs_end_date'] ? self::calculateExpiryStatus($vehicle['customs_end_date']) : null;
            return $vehicle;
        }
        return null;
    }

    public static function findByPlateNumber(string $plateNumber, ?int $excludeId = null, ?string $type = null): ?array
    {
        $pdo = Database::getConnection();
        $cleanPlate = strtoupper(trim($plateNumber));
        
        $sql = "SELECT * FROM vehicles WHERE UPPER(plate_number) = :plate";
        $params = [':plate' => $cleanPlate];

        if ($type !== null) {
            $sql .= " AND type = :type";
            $params[':type'] = $type;
        }

        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    /**
     * Tortuvchi va Yarim tirkamani birlashtirib, bir-biriga bog'langan holda saqlash
     */
    public static function createPaired(int $companyId, array $tractor, array $trailer): array
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            // 1. Tortuvchini saqlaymiz
            $stmt = $pdo->prepare("
                INSERT INTO vehicles (
                    company_id, type, plate_number, serial_number, passport_issuer, passport_date,
                    model, license_number, license_start_date, license_end_date
                ) VALUES (
                    :company_id, 'Tortuvchi', :plate_number, :serial_number, :passport_issuer, :passport_date,
                    :model, :license_number, :license_start_date, :license_end_date
                )
            ");
            $stmt->execute([
                ':company_id' => $companyId,
                ':plate_number' => strtoupper(trim($tractor['plate_number'])),
                ':serial_number' => strtoupper(trim($tractor['serial_number'])),
                ':passport_issuer' => trim($tractor['passport_issuer']),
                ':passport_date' => $tractor['passport_date'],
                ':model' => trim($tractor['model']),
                ':license_number' => trim($tractor['license_number']),
                ':license_start_date' => $tractor['license_start_date'],
                ':license_end_date' => $tractor['license_end_date'],
            ]);
            $tractorId = (int)$pdo->lastInsertId();

            // 2. Yarim tirkama / Tirkamani saqlaymiz (va unga tortuvchi ID sini bog'laymiz)
            $trailerType = in_array($trailer['type'] ?? '', [self::TYPE_SEMI_TRAILER, self::TYPE_TRAILER], true)
                ? $trailer['type']
                : self::TYPE_SEMI_TRAILER;

            $stmt2 = $pdo->prepare("
                INSERT INTO vehicles (
                    company_id, paired_vehicle_id, type, plate_number, serial_number, passport_issuer, passport_date,
                    model, license_number, license_start_date, license_end_date,
                    customs_number, customs_start_date, customs_end_date,
                    max_weight, max_volume
                ) VALUES (
                    :company_id, :paired_vehicle_id, :type, :plate_number, :serial_number, :passport_issuer, :passport_date,
                    :model, :license_number, :license_start_date, :license_end_date,
                    :customs_number, :customs_start_date, :customs_end_date,
                    :max_weight, :max_volume
                )
            ");
            $stmt2->execute([
                ':company_id' => $companyId,
                ':paired_vehicle_id' => $tractorId,
                ':type' => $trailerType,
                ':plate_number' => strtoupper(trim($trailer['plate_number'])),
                ':serial_number' => strtoupper(trim($trailer['serial_number'])),
                ':passport_issuer' => trim($trailer['passport_issuer']),
                ':passport_date' => $trailer['passport_date'],
                ':model' => trim($trailer['model']),
                ':license_number' => trim($trailer['license_number']),
                ':license_start_date' => $trailer['license_start_date'],
                ':license_end_date' => $trailer['license_end_date'],
                ':customs_number' => !empty($trailer['customs_number']) ? trim($trailer['customs_number']) : null,
                ':customs_start_date' => !empty($trailer['customs_start_date']) ? $trailer['customs_start_date'] : null,
                ':customs_end_date' => !empty($trailer['customs_end_date']) ? $trailer['customs_end_date'] : null,
                ':max_weight' => !empty($trailer['max_weight']) ? (float)$trailer['max_weight'] : null,
                ':max_volume' => !empty($trailer['max_volume']) ? (float)$trailer['max_volume'] : null,
            ]);
            $trailerId = (int)$pdo->lastInsertId();

            // 3. Tortuvchiga yarim tirkamani bog'laymiz
            $pdo->exec("UPDATE vehicles SET paired_vehicle_id = {$trailerId} WHERE id = {$tractorId}");

            $pdo->commit();
            return [
                'tractor_id' => $tractorId,
                'trailer_id' => $trailerId
            ];
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Barcha bog'langan avtopoezdlar (Tortuvchi + Tirkama juftliklari)
     */
    public static function getCoupledPairs(?int $companyId = null): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT t.id as tractor_id, 
                       t.plate_number as tractor_plate, 
                       t.model as tractor_model,
                       p.id as trailer_id, 
                       p.plate_number as trailer_plate, 
                       p.model as trailer_model,
                       p.type as trailer_type,
                       c.id as company_id,
                       c.name as company_name
                FROM vehicles t
                JOIN vehicles p ON t.paired_vehicle_id = p.id
                JOIN companies c ON t.company_id = c.id
                WHERE t.type = 'Tortuvchi'";
        $params = [];

        if ($companyId !== null) {
            $sql .= " AND t.company_id = :company_id";
            $params[':company_id'] = $companyId;
        }

        $sql .= " ORDER BY t.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO vehicles (
                company_id, paired_vehicle_id, type, plate_number, serial_number, passport_issuer, passport_date,
                model, license_number, license_start_date, license_end_date,
                customs_number, customs_start_date, customs_end_date,
                max_weight, max_volume
            ) VALUES (
                :company_id, :paired_vehicle_id, :type, :plate_number, :serial_number, :passport_issuer, :passport_date,
                :model, :license_number, :license_start_date, :license_end_date,
                :customs_number, :customs_start_date, :customs_end_date,
                :max_weight, :max_volume
            )
        ");

        $isTractor = $data['type'] === self::TYPE_TRACTOR;

        $stmt->execute([
            ':company_id' => $data['company_id'],
            ':paired_vehicle_id' => !empty($data['paired_vehicle_id']) ? (int)$data['paired_vehicle_id'] : null,
            ':type' => $data['type'],
            ':plate_number' => strtoupper(trim($data['plate_number'])),
            ':serial_number' => strtoupper(trim($data['serial_number'])),
            ':passport_issuer' => trim($data['passport_issuer']),
            ':passport_date' => $data['passport_date'],
            ':model' => trim($data['model']),
            ':license_number' => trim($data['license_number']),
            ':license_start_date' => $data['license_start_date'],
            ':license_end_date' => $data['license_end_date'],
            ':customs_number' => $isTractor ? null : ($data['customs_number'] ? trim($data['customs_number']) : null),
            ':customs_start_date' => $isTractor ? null : ($data['customs_start_date'] ?: null),
            ':customs_end_date' => $isTractor ? null : ($data['customs_end_date'] ?: null),
            ':max_weight' => $isTractor ? null : (isset($data['max_weight']) && $data['max_weight'] !== '' ? (float)$data['max_weight'] : null),
            ':max_volume' => $isTractor ? null : (isset($data['max_volume']) && $data['max_volume'] !== '' ? (float)$data['max_volume'] : null),
        ]);

        return (int) $pdo->lastInsertId();
    }

    /**
     * Yuk qismi o'zida bo'lgan mashina (Isuzu, Ford): Tortuvchi va Tirkama yozuvlari bitta raqamda turadi
     */
    public static function isBuiltInPair(array $vehicle): bool
    {
        return !empty($vehicle['paired_vehicle_id'])
            && ($vehicle['paired_plate_number'] ?? null) === $vehicle['plate_number']
            && in_array(self::TYPE_TRAILER, [$vehicle['type'], $vehicle['paired_type'] ?? null], true);
    }

    /**
     * Mashinani yangilash (turi va korxonasi o'zgarmaydi).
     * Yuk qismi o'zida bo'lsa, umumiy maydonlar juftiga ham yoziladi.
     */
    public static function update(array $vehicle, array $data): void
    {
        $shared = [
            'plate_number', 'serial_number', 'passport_issuer', 'passport_date',
            'model', 'license_number', 'license_start_date', 'license_end_date',
        ];
        $own = $vehicle['type'] === self::TYPE_TRACTOR
            ? $shared
            : [...$shared, 'customs_number', 'customs_start_date', 'customs_end_date', 'max_weight', 'max_volume'];

        $targets = [(int)$vehicle['id'] => $own];
        if (self::isBuiltInPair($vehicle)) {
            $targets[(int)$vehicle['paired_vehicle_id']] = $shared;
        }

        $pdo = Database::getConnection();
        $pdo->beginTransaction();
        try {
            foreach ($targets as $id => $fields) {
                $params = [':id' => $id];
                foreach ($fields as $field) {
                    $params[":{$field}"] = $data[$field] ?? null;
                }
                $set = implode(', ', array_map(fn($field) => "{$field} = :{$field}", $fields));
                $pdo->prepare("UPDATE vehicles SET {$set}, updated_at = CURRENT_TIMESTAMP WHERE id = :id")->execute($params);

                // Haydovchi yozuvidagi raqam va rusum nusxasi ham yangilanadi
                foreach (['tractor', 'trailer'] as $role) {
                    $pdo->prepare("UPDATE drivers SET {$role}_plate = :plate, {$role}_model = :model WHERE {$role}_id = :id")
                        ->execute([':plate' => $data['plate_number'], ':model' => $data['model'], ':id' => $id]);
                }
            }
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();
        try {
            // Bog'langan juftlik bo'lsa paired_vehicle_id ni null qilish
            $stmt = $pdo->prepare("UPDATE vehicles SET paired_vehicle_id = NULL WHERE paired_vehicle_id = :id");
            $stmt->execute([':id' => $id]);
            $stmt = $pdo->prepare("DELETE FROM vehicles WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $pdo->commit();
            return $stmt->rowCount() > 0;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function calculateExpiryStatus(?string $dateStr): array
    {
        if (empty($dateStr)) {
            return [
                'status' => 'none',
                'label' => 'Mavjud emas',
                'short_label' => 'Mavjud emas',
                'badge_class' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
                'days' => null
            ];
        }

        $today = new DateTime('today');
        $expiryDate = new DateTime($dateStr);
        $diff = $today->diff($expiryDate);
        $days = (int) $diff->format('%r%a');

        if ($days < 0) {
            $absDays = abs($days);
            return [
                'status' => 'expired',
                'label' => "Muddati tugagan ({$absDays} kun oldin)",
                'short_label' => "Muddati tugagan",
                'badge_class' => 'bg-rose-100 text-rose-700 border-rose-200 ring-1 ring-rose-500/20 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
                'icon' => 'danger',
                'days' => $days
            ];
        }

        if ($days <= 30) {
            $label = $days === 0 ? "Bugun tugaydi" : "{$days} kun qoldi";
            return [
                'status' => 'warning',
                'label' => "30 kun ichida tugaydi ({$label})",
                'short_label' => $label,
                'badge_class' => 'bg-amber-100 text-amber-800 border-amber-200 ring-1 ring-amber-500/20 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
                'icon' => 'warning',
                'days' => $days
            ];
        }

        return [
            'status' => 'active',
            'label' => 'Faol',
            'short_label' => 'Faol',
            'badge_class' => 'bg-emerald-100 text-emerald-700 border-emerald-200 ring-1 ring-emerald-500/20 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
            'icon' => 'check',
            'days' => $days
        ];
    }
}
