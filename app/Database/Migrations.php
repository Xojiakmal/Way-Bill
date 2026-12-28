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

        // 5. Yo'l varaqalari. Haydovchi, mashina va kompaniya ma'lumotlari nusxa sifatida saqlanadi,
        // shuning uchun keyingi tahrir yoki o'chirish eski varaqani o'zgartirmaydi.
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS waybills (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                number TEXT NOT NULL UNIQUE,
                status TEXT NOT NULL DEFAULT 'draft' CHECK(status IN ('draft', 'issued', 'closed', 'cancelled')),
                trip_type TEXT NOT NULL DEFAULT 'domestic' CHECK(trip_type IN ('domestic', 'international')),
                issue_date DATE NOT NULL,
                valid_from DATE NOT NULL,
                valid_to DATE NOT NULL,

                company_id INTEGER NULL,
                asmap_unit_id INTEGER NULL,
                driver_id INTEGER NULL,
                vehicle_id INTEGER NULL,
                trailer_id INTEGER NULL,

                company_name TEXT NOT NULL,
                company_inn TEXT NULL,
                company_phone TEXT NULL,
                asmap_number TEXT NULL,
                driver_name TEXT NOT NULL,
                driver_short_name TEXT NULL,
                vehicle_plate TEXT NOT NULL,
                vehicle_model TEXT NULL,
                vehicle_license TEXT NULL,
                trailer_plate TEXT NULL,
                trailer_model TEXT NULL,
                trailer_license TEXT NULL,

                route_from TEXT NOT NULL,
                route_to TEXT NOT NULL,
                customer TEXT NULL,
                cargo_name TEXT NULL,
                cargo_weight REAL NULL,
                cmr_number TEXT NULL,
                planned_distance REAL NULL,

                planned_departure DATETIME NULL,
                planned_return DATETIME NULL,
                actual_departure DATETIME NULL,
                actual_return DATETIME NULL,
                odometer_start REAL NULL,
                odometer_end REAL NULL,
                fuel_start REAL NULL,
                fuel_issued REAL NULL,
                fuel_end REAL NULL,

                notes TEXT NULL,
                expiry_warnings TEXT NULL,
                cancel_reason TEXT NULL,
                issued_at DATETIME NULL,
                closed_at DATETIME NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL,
                FOREIGN KEY (asmap_unit_id) REFERENCES asmap_units(id) ON DELETE SET NULL,
                FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE SET NULL,
                FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL,
                FOREIGN KEY (trailer_id) REFERENCES vehicles(id) ON DELETE SET NULL
            );

            CREATE INDEX IF NOT EXISTS idx_waybills_company_id ON waybills(company_id);
            CREATE INDEX IF NOT EXISTS idx_waybills_status ON waybills(status);
            CREATE INDEX IF NOT EXISTS idx_waybills_vehicle_id ON waybills(vehicle_id);
        ");

        // 6. Haydovchi shartnomalari. Bitta shartnomadan to'rtta hujjat chiqadi, barcha rekvizitlar nusxa
        // sifatida ikki tilda saqlanadi. Eski Excel bazasida takror raqamlar bor, shuning uchun raqamga
        // UNIQUE qo'yilmagan: yangi raqamning takrorlanmasligi Contract modelida tekshiriladi.
        self::addColumn($pdo, 'companies', 'address', 'TEXT NULL');
        self::addColumn($pdo, 'drivers', 'birth_date', 'DATE NULL');
        self::addColumn($pdo, 'drivers', 'license_number', 'TEXT NULL');

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS contracts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                number INTEGER NOT NULL,
                labor_number INTEGER NULL,
                suffix TEXT NOT NULL DEFAULT '',
                status TEXT NOT NULL DEFAULT 'active' CHECK(status IN ('active', 'cancelled')),
                contract_date DATE NOT NULL,
                valid_until DATE NOT NULL,
                rent_amount INTEGER NOT NULL DEFAULT 1600000,
                place_ru TEXT NULL,
                place_en TEXT NULL,

                company_id INTEGER NULL,
                driver_id INTEGER NULL,
                tractor_id INTEGER NULL,
                trailer_id INTEGER NULL,

                company_name_ru TEXT NULL,
                company_name_en TEXT NULL,
                company_inn TEXT NULL,
                company_address_ru TEXT NULL,
                company_address_en TEXT NULL,
                bank_account TEXT NULL,
                bank_name_ru TEXT NULL,
                bank_name_en TEXT NULL,
                mfo TEXT NULL,
                company_phone TEXT NULL,
                company_email TEXT NULL,
                director_ru TEXT NULL,
                director_en TEXT NULL,

                driver_name TEXT NOT NULL,
                driver_short_name TEXT NULL,
                passport_number TEXT NULL,
                passport_date DATE NULL,
                passport_issuer_ru TEXT NULL,
                passport_issuer_en TEXT NULL,
                driver_address_ru TEXT NULL,
                driver_address_en TEXT NULL,
                birth_date DATE NULL,
                license_number TEXT NULL,

                tractor_model TEXT NULL,
                tractor_plate TEXT NULL,
                trailer_model TEXT NULL,
                trailer_plate TEXT NULL,

                doc_langs TEXT NULL,
                source TEXT NOT NULL DEFAULT 'app' CHECK(source IN ('app', 'excel')),
                source_row INTEGER NULL,
                cancel_reason TEXT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL,
                FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE SET NULL,
                FOREIGN KEY (tractor_id) REFERENCES vehicles(id) ON DELETE SET NULL,
                FOREIGN KEY (trailer_id) REFERENCES vehicles(id) ON DELETE SET NULL
            );

            CREATE INDEX IF NOT EXISTS idx_contracts_number ON contracts(number);
            CREATE INDEX IF NOT EXISTS idx_contracts_company_id ON contracts(company_id);
            CREATE INDEX IF NOT EXISTS idx_contracts_driver_id ON contracts(driver_id);
            CREATE INDEX IF NOT EXISTS idx_contracts_date ON contracts(contract_date);
            CREATE UNIQUE INDEX IF NOT EXISTS idx_contracts_source_row ON contracts(source_row) WHERE source = 'excel';
        ");
    }

    /** Ustun hali yo'q bo'lsagina qo'shadi, shuning uchun migratsiyani takror ishga tushirish xavfsiz */
    private static function addColumn(PDO $pdo, string $table, string $column, string $definition): void
    {
        $columns = array_column($pdo->query("PRAGMA table_info({$table})")->fetchAll(PDO::FETCH_ASSOC), 'name');
        if (!in_array($column, $columns, true)) {
            $pdo->exec("ALTER TABLE {$table} ADD COLUMN {$column} {$definition}");
        }
    }
}
