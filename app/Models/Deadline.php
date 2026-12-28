<?php

namespace App\Models;

use App\Database\Database;
use PDO;

/**
 * Muddatli hujjatlar: mashina litsenziyasi, bojxona tasdig'i, faol ASMAP arendalari va haydovchi shartnomalari bitta ro'yxatda
 */
class Deadline
{
    public const TYPES = [
        'license' => 'Litsenziya',
        'customs' => 'Bojxona tasdig\'i',
        'lease' => 'Arenda shartnomasi',
        'contract' => 'Haydovchi shartnomasi',
    ];

    /**
     * Eng shoshilinchi hujjat birinchi turadi.
     */
    public static function all(?int $companyId = null, ?string $type = null): array
    {
        // Yuk qismi o'zida bo'lgan mashinaning litsenziyasi ikkala yozuvda bir xil, shuning uchun Tirkama yozuvi o'tkazib yuboriladi
        $sql = "
            SELECT * FROM (
                SELECT 'license' AS doc_type, v.id AS ref_id, 'vehicles' AS section, v.company_id, v.type AS object_type,
                       v.plate_number AS title, v.model AS subtitle, v.license_number AS doc_number, v.license_end_date AS end_date
                FROM vehicles v
                LEFT JOIN vehicles p ON p.id = v.paired_vehicle_id
                WHERE v.license_end_date IS NOT NULL AND v.license_end_date != ''
                  AND NOT (v.type = 'Tirkama' AND p.id IS NOT NULL AND p.plate_number = v.plate_number)
                UNION ALL
                SELECT 'customs', v.id, 'vehicles', v.company_id, v.type, v.plate_number, v.model, v.customs_number, v.customs_end_date
                FROM vehicles v
                WHERE v.customs_end_date IS NOT NULL AND v.customs_end_date != ''
                UNION ALL
                SELECT 'lease', a.id, 'asmap', a.company_id, v.type, v.plate_number, a.asmap_number, a.vehicle_lease_number, a.vehicle_lease_end_date
                FROM asmap_units a JOIN vehicles v ON v.id = a.vehicle_id
                WHERE a.status = 'active' AND a.vehicle_is_balance = 0 AND a.vehicle_lease_end_date IS NOT NULL AND a.vehicle_lease_end_date != ''
                UNION ALL
                SELECT 'lease', a.id, 'asmap', a.company_id, t.type, t.plate_number, a.asmap_number, a.trailer_lease_number, a.trailer_lease_end_date
                FROM asmap_units a JOIN vehicles t ON t.id = a.trailer_id
                WHERE a.status = 'active' AND a.trailer_is_balance = 0 AND a.trailer_lease_end_date IS NOT NULL AND a.trailer_lease_end_date != ''
                UNION ALL
                -- Har haydovchining faqat oxirgi shartnomasi. 90 kundan oldin tugagani ishlamayotgan haydovchi hisoblanadi
                SELECT 'contract', k.id, 'contracts', k.company_id, 'Haydovchi', k.driver_name, COALESCE(k.tractor_plate, 'mashinasiz'),
                       '№ ' || k.number || CASE WHEN k.suffix != '' THEN '/' || k.suffix ELSE '' END, k.valid_until
                FROM contracts k
                WHERE k.status = 'active' AND k.driver_id IS NOT NULL AND k.valid_until >= DATE('now', '-90 days')
                  AND k.id = (SELECT l.id FROM contracts l WHERE l.driver_id = k.driver_id AND l.status = 'active' ORDER BY l.contract_date DESC, l.id DESC LIMIT 1)
            ) d
            LEFT JOIN (SELECT id AS cid, name AS company_name FROM companies) c ON c.cid = d.company_id
            WHERE 1 = 1";
        $params = [];
        if ($companyId) {
            $sql .= ' AND d.company_id = :company_id';
            $params[':company_id'] = $companyId;
        }
        if ($type !== null && isset(self::TYPES[$type])) {
            $sql .= ' AND d.doc_type = :doc_type';
            $params[':doc_type'] = $type;
        }
        $sql .= ' ORDER BY d.end_date ASC, d.title ASC';

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);

        return array_map(function (array $row): array {
            $row['type_label'] = self::TYPES[$row['doc_type']];
            $row['expiry'] = Vehicle::calculateExpiryStatus($row['end_date']);
            return $row;
        }, $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    /** @return array{expired: int, warning: int, active: int} */
    public static function counts(array $rows): array
    {
        $counts = ['expired' => 0, 'warning' => 0, 'active' => 0];
        foreach ($rows as $row) {
            $counts[$row['expiry']['status']]++;
        }
        return $counts;
    }

    /** Menyudagi belgi uchun: tugagan va 30 kun ichida tugaydigan hujjatlar soni */
    public static function urgentCount(?int $companyId = null): int
    {
        $counts = self::counts(self::all($companyId));
        return $counts['expired'] + $counts['warning'];
    }
}
