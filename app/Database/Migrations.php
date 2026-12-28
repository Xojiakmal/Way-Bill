<?php

namespace App\Database;

use PDO;

class Migrations
{
    public static function run(PDO $pdo): void
    {
        // 1. Kompaniyalar jadvali
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS companies (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                inn TEXT NULL,
                bank_account TEXT NULL,
                bank_name TEXT NULL,
                mfo TEXT NULL,
                director_name TEXT NULL,
                contact_person TEXT NULL,
                phone TEXT NULL,
                email TEXT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        // 2. Transport vositalari jadvali (paired_vehicle_id bilan o'zaro bog'lanadi)
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS vehicles (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                company_id INTEGER NOT NULL,
                paired_vehicle_id INTEGER NULL,
                type TEXT NOT NULL CHECK(type IN ('Tortuvchi', 'Tirkama', 'Yarim tirkama')),
                plate_number TEXT NOT NULL,
                serial_number TEXT NOT NULL,
                passport_issuer TEXT NOT NULL,
                passport_date DATE NOT NULL,
                model TEXT NOT NULL,
                license_number TEXT NOT NULL,
                license_start_date DATE NOT NULL,
                license_end_date DATE NOT NULL,
                customs_number TEXT NULL,
                customs_start_date DATE NULL,
                customs_end_date DATE NULL,
                max_weight REAL NULL,
                max_volume REAL NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE(plate_number, type),
                FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
                FOREIGN KEY (paired_vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL
            );

            CREATE INDEX IF NOT EXISTS idx_vehicles_company_id ON vehicles(company_id);
            CREATE INDEX IF NOT EXISTS idx_vehicles_paired_id ON vehicles(paired_vehicle_id);
            CREATE INDEX IF NOT EXISTS idx_vehicles_plate_number ON vehicles(plate_number);
            CREATE INDEX IF NOT EXISTS idx_vehicles_type ON vehicles(type);
        ");

        // Mavjud vehicles jadvalini tekshirish va UNIQUE(plate_number, type) ga xavfsiz o'tkazish
        $indexes = $pdo->query("PRAGMA index_list(vehicles)")->fetchAll(PDO::FETCH_ASSOC);
        $hasSinglePlateUnique = false;
        foreach ($indexes as $idx) {
            if (!empty($idx['unique']) && strpos($idx['name'], 'sqlite_autoindex_vehicles') !== false) {
                $info = $pdo->query("PRAGMA index_info({$idx['name']})")->fetchAll(PDO::FETCH_ASSOC);
                if (count($info) === 1 && ($info[0]['name'] ?? '') === 'plate_number') {
                    $hasSinglePlateUnique = true;
                    break;
                }
            }
        }

        if ($hasSinglePlateUnique) {
            $pdo->exec("PRAGMA foreign_keys = OFF;");
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS vehicles_migrate_temp (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    company_id INTEGER NOT NULL,
                    paired_vehicle_id INTEGER NULL,
                    type TEXT NOT NULL CHECK(type IN ('Tortuvchi', 'Tirkama', 'Yarim tirkama')),
                    plate_number TEXT NOT NULL,
                    serial_number TEXT NOT NULL,
                    passport_issuer TEXT NOT NULL,
                    passport_date DATE NOT NULL,
                    model TEXT NOT NULL,
                    license_number TEXT NOT NULL,
                    license_start_date DATE NOT NULL,
                    license_end_date DATE NOT NULL,
                    customs_number TEXT NULL,
                    customs_start_date DATE NULL,
                    customs_end_date DATE NULL,
                    max_weight REAL NULL,
                    max_volume REAL NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE(plate_number, type),
                    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
                    FOREIGN KEY (paired_vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL
                );
                INSERT OR IGNORE INTO vehicles_migrate_temp SELECT * FROM vehicles;
                DROP TABLE vehicles;
                ALTER TABLE vehicles_migrate_temp RENAME TO vehicles;
                CREATE INDEX IF NOT EXISTS idx_vehicles_company_id ON vehicles(company_id);
                CREATE INDEX IF NOT EXISTS idx_vehicles_paired_id ON vehicles(paired_vehicle_id);
                CREATE INDEX IF NOT EXISTS idx_vehicles_plate_number ON vehicles(plate_number);
                CREATE INDEX IF NOT EXISTS idx_vehicles_type ON vehicles(type);
            ");
            $pdo->exec("PRAGMA foreign_keys = ON;");
        }

        // Mavjud vehicles jadvaliga paired_vehicle_id ustunini xavfsiz qo'shish (agar bo'lmasa)
        $vehicleCols = [];
        $stmt = $pdo->query("PRAGMA table_info(vehicles)");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $vehicleCols[] = $row['name'];
        }
        if (!in_array('paired_vehicle_id', $vehicleCols, true)) {
            $pdo->exec("ALTER TABLE vehicles ADD COLUMN paired_vehicle_id INTEGER NULL REFERENCES vehicles(id) ON DELETE SET NULL");
        }

        // 3. Haydovchilar jadvali
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS drivers (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                company_id INTEGER NULL,
                full_name TEXT NOT NULL,
                short_name TEXT NOT NULL,
                passport_series TEXT NOT NULL,
                passport_date DATE NOT NULL,
                passport_issuer TEXT NOT NULL,
                region TEXT NOT NULL,
                district TEXT NOT NULL,
                address TEXT NOT NULL,
                has_no_vehicle INTEGER DEFAULT 0,
                tractor_model TEXT NULL,
                tractor_plate TEXT NULL,
                tractor_id INTEGER NULL,
                trailer_model TEXT NULL,
                trailer_plate TEXT NULL,
                trailer_id INTEGER NULL,
                lease_contract_number TEXT NULL,
                contract_seq_number INTEGER NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL,
                FOREIGN KEY (tractor_id) REFERENCES vehicles(id) ON DELETE SET NULL,
                FOREIGN KEY (trailer_id) REFERENCES vehicles(id) ON DELETE SET NULL
            );

            CREATE INDEX IF NOT EXISTS idx_drivers_company_id ON drivers(company_id);
            CREATE INDEX IF NOT EXISTS idx_drivers_contract_seq ON drivers(contract_seq_number);
            CREATE INDEX IF NOT EXISTS idx_drivers_passport ON drivers(passport_series);
        ");

        // 4. ASMAP bo'limi (Haydovchi + Avtopoezd + Balans/Arenda nazorati)
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS asmap_units (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                company_id INTEGER NOT NULL,
                driver_id INTEGER NOT NULL,
                vehicle_id INTEGER NOT NULL,
                trailer_id INTEGER NULL,
                asmap_number TEXT NULL,
                vehicle_is_balance INTEGER NOT NULL DEFAULT 1,
                vehicle_lease_number TEXT NULL,
                vehicle_lease_start_date DATE NULL,
                vehicle_lease_end_date DATE NULL,
                trailer_is_balance INTEGER NOT NULL DEFAULT 1,
                trailer_lease_number TEXT NULL,
                trailer_lease_start_date DATE NULL,
                trailer_lease_end_date DATE NULL,
                status TEXT NOT NULL DEFAULT 'active' CHECK(status IN ('active', 'inactive', 'maintenance')),
                notes TEXT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
                FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE RESTRICT,
                FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE RESTRICT,
                FOREIGN KEY (trailer_id) REFERENCES vehicles(id) ON DELETE SET NULL
            );

            CREATE INDEX IF NOT EXISTS idx_asmap_company_id ON asmap_units(company_id);
            CREATE INDEX IF NOT EXISTS idx_asmap_driver_id ON asmap_units(driver_id);
            CREATE INDEX IF NOT EXISTS idx_asmap_vehicle_id ON asmap_units(vehicle_id);
            CREATE INDEX IF NOT EXISTS idx_asmap_trailer_id ON asmap_units(trailer_id);
            CREATE INDEX IF NOT EXISTS idx_asmap_status ON asmap_units(status);
        ");
    }
}

