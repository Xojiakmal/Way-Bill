<?php

namespace App\Models;

use App\Database\Database;
use PDO;

class Company
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT c.*, 
                   COUNT(DISTINCT v.id) as vehicle_count,
                   COUNT(DISTINCT d.id) as driver_count
            FROM companies c
            LEFT JOIN vehicles v ON c.id = v.company_id
            LEFT JOIN drivers d ON c.id = d.company_id
            GROUP BY c.id
            ORDER BY c.name ASC
        ");
        return $stmt->fetchAll();
    }

    public static function countAll(?string $search = null): int
    {
        $pdo = Database::getConnection();
        $sql = "SELECT COUNT(*) FROM companies WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (name LIKE :search OR inn LIKE :search OR director_name LIKE :search OR phone LIKE :search)";
            $params[':search'] = '%' . trim($search) . '%';
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function allPaginated(int $limit = 20, int $offset = 0, ?string $search = null): array
    {
        $pdo = Database::getConnection();
        $sql = "
            SELECT c.*, 
                   COUNT(DISTINCT v.id) as vehicle_count,
                   COUNT(DISTINCT d.id) as driver_count
            FROM companies c
            LEFT JOIN vehicles v ON c.id = v.company_id
            LEFT JOIN drivers d ON c.id = d.company_id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (c.name LIKE :search OR c.inn LIKE :search OR c.director_name LIKE :search OR c.phone LIKE :search)";
            $params[':search'] = '%' . trim($search) . '%';
        }

        $sql .= " GROUP BY c.id ORDER BY c.name ASC LIMIT :limit OFFSET :offset";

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
            SELECT c.*, 
                   COUNT(DISTINCT v.id) as vehicle_count,
                   COUNT(DISTINCT d.id) as driver_count
            FROM companies c
            LEFT JOIN vehicles v ON c.id = v.company_id
            LEFT JOIN drivers d ON c.id = d.company_id
            WHERE c.id = :id
            GROUP BY c.id
        ");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * @param string|array $data Agar string bo'lsa faqat name, array bo'lsa barcha rekvizitlar
     */
    public static function create(string|array $data): int
    {
        $pdo = Database::getConnection();

        if (is_string($data)) {
            $data = ['name' => $data];
        }

        $stmt = $pdo->prepare("
            INSERT INTO companies (
                name, inn, bank_account, bank_name, mfo, director_name, contact_person, phone, email, address
            ) VALUES (
                :name, :inn, :bank_account, :bank_name, :mfo, :director_name, :contact_person, :phone, :email, :address
            )
        ");

        $stmt->execute([
            ':name' => trim($data['name'] ?? ''),
            ':inn' => !empty($data['inn']) ? trim($data['inn']) : null,
            ':bank_account' => !empty($data['bank_account']) ? trim($data['bank_account']) : null,
            ':bank_name' => !empty($data['bank_name']) ? trim($data['bank_name']) : null,
            ':mfo' => !empty($data['mfo']) ? trim($data['mfo']) : null,
            ':director_name' => !empty($data['director_name']) ? trim($data['director_name']) : null,
            ':contact_person' => !empty($data['contact_person']) ? trim($data['contact_person']) : null,
            ':phone' => !empty($data['phone']) ? trim($data['phone']) : null,
            ':email' => !empty($data['email']) ? trim($data['email']) : null,
            ':address' => !empty($data['address']) ? trim($data['address']) : null,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $fields = ['name', 'inn', 'bank_account', 'bank_name', 'mfo', 'director_name', 'contact_person', 'phone', 'email', 'address'];
        $params = [':id' => $id];
        foreach ($fields as $field) {
            $params[":{$field}"] = $data[$field] ?? null;
        }
        $set = implode(', ', array_map(fn($field) => "{$field} = :{$field}", $fields));
        return Database::getConnection()->prepare("UPDATE companies SET {$set}, updated_at = CURRENT_TIMESTAMP WHERE id = :id")->execute($params);
    }

    public static function search(string $query): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT c.*, COUNT(DISTINCT v.id) as vehicle_count, COUNT(DISTINCT d.id) as driver_count
            FROM companies c
            LEFT JOIN vehicles v ON c.id = v.company_id
            LEFT JOIN drivers d ON c.id = d.company_id
            WHERE c.name LIKE :query OR c.inn LIKE :query
            GROUP BY c.id
            ORDER BY c.name ASC
        ");
        $stmt->execute([':query' => '%' . trim($query) . '%']);
        return $stmt->fetchAll();
    }
}
