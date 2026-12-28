<?php

namespace App\Models;

use App\Database\Database;
use PDO;

class Driver
{
    public static function getNextContractSeqNumber(): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT MAX(contract_seq_number) FROM drivers");
        $max = $stmt->fetchColumn();
        return $max ? ((int)$max + 1) : 1;
    }

    public static function formatShortName(string $fullName): string
    {
        $parts = preg_split('/\s+/u', trim($fullName), -1, PREG_SPLIT_NO_EMPTY);
        if (empty($parts)) {
            return '';
        }

        if (count($parts) === 1) {
            return $parts[0];
        }

        $w1 = $parts[0];
        $w2 = $parts[1];

        // Agar birinchi so'z familiya bo'lsa (masalan Abdullayev Rustam -> R. Abdullayev)
        $lower1 = mb_strtolower($w1);
        if (str_ends_with($lower1, 'ov') || str_ends_with($lower1, 'ova') || 
            str_ends_with($lower1, 'ev') || str_ends_with($lower1, 'eva') || 
            str_ends_with($lower1, 'iy') || str_ends_with($lower1, 'zoda')) {
            $initial = mb_strtoupper(mb_substr($w2, 0, 1));
            return "{$initial}. {$w1}";
        }

        // Aks holda (masalan Rustam Abdullayev -> R. Abdullayev)
        $initial = mb_strtoupper(mb_substr($w1, 0, 1));
        return "{$initial}. {$w2}";
    }

    public static function count(?int $companyId = null, ?string $search = null): int
    {
        $pdo = Database::getConnection();
        $sql = "SELECT COUNT(*) FROM drivers d WHERE 1=1";
        $params = [];

        if ($companyId !== null) {
            $sql .= " AND d.company_id = :company_id";
            $params[':company_id'] = $companyId;
        }

        if (!empty($search)) {
            $cleanSearch = trim(str_replace(' ', '', $search));
            $sql .= " AND (
                REPLACE(d.full_name, ' ', '') LIKE :search_clean
                OR REPLACE(d.passport_series, ' ', '') LIKE :search_clean
                OR REPLACE(d.tractor_plate, ' ', '') LIKE :search_clean
                OR REPLACE(d.trailer_plate, ' ', '') LIKE :search_clean
                OR d.lease_contract_number LIKE :search
                OR CAST(d.contract_seq_number AS TEXT) LIKE :search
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
        $sql = "SELECT d.*, c.name as company_name 
                FROM drivers d 
                LEFT JOIN companies c ON d.company_id = c.id 
                WHERE 1=1";
        $params = [];

        if ($companyId !== null) {
            $sql .= " AND d.company_id = :company_id";
            $params[':company_id'] = $companyId;
        }

        if (!empty($search)) {
            $cleanSearch = trim(str_replace(' ', '', $search));
            $sql .= " AND (
                REPLACE(d.full_name, ' ', '') LIKE :search_clean
                OR REPLACE(d.passport_series, ' ', '') LIKE :search_clean
                OR REPLACE(d.tractor_plate, ' ', '') LIKE :search_clean
                OR REPLACE(d.trailer_plate, ' ', '') LIKE :search_clean
                OR d.lease_contract_number LIKE :search
                OR CAST(d.contract_seq_number AS TEXT) LIKE :search
            )";
            $params[':search_clean'] = '%' . $cleanSearch . '%';
            $params[':search'] = '%' . trim($search) . '%';
        }

        $sql .= " ORDER BY d.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT d.*, c.name as company_name 
            FROM drivers d 
            LEFT JOIN companies c ON d.company_id = c.id 
            WHERE d.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $driver = $stmt->fetch();
        return $driver ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();

        $seqNumber = !empty($data['contract_seq_number']) ? (int)$data['contract_seq_number'] : self::getNextContractSeqNumber();
        $hasNoVehicle = !empty($data['has_no_vehicle']) ? 1 : 0;

        $stmt = $pdo->prepare("
            INSERT INTO drivers (
                company_id, full_name, short_name, passport_series, passport_date,
                passport_issuer, region, district, address, has_no_vehicle,
                tractor_model, tractor_plate, tractor_id,
                trailer_model, trailer_plate, trailer_id,
                lease_contract_number, contract_seq_number
            ) VALUES (
                :company_id, :full_name, :short_name, :passport_series, :passport_date,
                :passport_issuer, :region, :district, :address, :has_no_vehicle,
                :tractor_model, :tractor_plate, :tractor_id,
                :trailer_model, :trailer_plate, :trailer_id,
                :lease_contract_number, :contract_seq_number
            )
        ");

        $stmt->execute([
            ':company_id' => !empty($data['company_id']) ? (int)$data['company_id'] : null,
            ':full_name' => trim($data['full_name']),
            ':short_name' => trim($data['short_name']),
            ':passport_series' => trim($data['passport_series']),
            ':passport_date' => $data['passport_date'],
            ':passport_issuer' => trim($data['passport_issuer']),
            ':region' => trim($data['region']),
            ':district' => trim($data['district']),
            ':address' => trim($data['address']),
            ':has_no_vehicle' => $hasNoVehicle,
            ':tractor_model' => !$hasNoVehicle ? ($data['tractor_model'] ?? null) : null,
            ':tractor_plate' => !$hasNoVehicle ? ($data['tractor_plate'] ?? null) : null,
            ':tractor_id' => !$hasNoVehicle && !empty($data['tractor_id']) ? (int)$data['tractor_id'] : null,
            ':trailer_model' => !$hasNoVehicle ? ($data['trailer_model'] ?? null) : null,
            ':trailer_plate' => !$hasNoVehicle ? ($data['trailer_plate'] ?? null) : null,
            ':trailer_id' => !$hasNoVehicle && !empty($data['trailer_id']) ? (int)$data['trailer_id'] : null,
            ':lease_contract_number' => !empty($data['lease_contract_number']) ? trim($data['lease_contract_number']) : null,
            ':contract_seq_number' => $seqNumber,
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $fields = [
            'company_id', 'full_name', 'short_name', 'passport_series', 'passport_date', 'passport_issuer',
            'region', 'district', 'address', 'has_no_vehicle', 'tractor_model', 'tractor_plate', 'tractor_id',
            'trailer_model', 'trailer_plate', 'trailer_id', 'lease_contract_number', 'contract_seq_number',
        ];
        $params = [':id' => $id];
        foreach ($fields as $field) {
            $params[":{$field}"] = $data[$field] ?? null;
        }
        $set = implode(', ', array_map(fn($field) => "{$field} = :{$field}", $fields));
        return Database::getConnection()->prepare("UPDATE drivers SET {$set}, updated_at = CURRENT_TIMESTAMP WHERE id = :id")->execute($params);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM drivers WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
