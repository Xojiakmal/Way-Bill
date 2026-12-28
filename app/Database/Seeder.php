<?php

namespace App\Database;

use PDO;

class Seeder
{
    public static function run(PDO $pdo): void
    {
        $now = new \DateTime();

        // 1. Namunaviy kompaniyalar
        $companiesCount = (int)$pdo->query("SELECT COUNT(*) FROM companies")->fetchColumn();
        if ($companiesCount === 0) {
            $companies = [
                [
                    'name' => 'Silk Road Logistics MCHJ',
                    'inn' => '301234567',
                    'bank_account' => '20208000900123456001',
                    'bank_name' => 'O\'zsanoatqurilishbank ATB Yunusobod filiali',
                    'mfo' => '00440',
                    'director_name' => 'Aliyev Valijon Rustamovich',
                    'contact_person' => 'Usmonov Jamshid Akmalovich',
                    'phone' => '+998 90 123 45 67',
                    'email' => 'info@silkroadlogistics.uz'
                ],
                [
                    'name' => 'Orient Express Cargo MCHJ',
                    'inn' => '308765432',
                    'bank_account' => '20208000500234567002',
                    'bank_name' => 'Kapitalbank ATB Mirzo Ulug\'bek filiali',
                    'mfo' => '01058',
                    'director_name' => 'Saidov Doniyor Baxtiyorovich',
                    'contact_person' => 'Rahimov Dilshod Erkinovich',
                    'phone' => '+998 93 234 56 78',
                    'email' => 'contact@orientexpress.uz'
                ],
                [
                    'name' => 'Toshkent Trans Fayz MCHJ',
                    'inn' => '305544332',
                    'bank_account' => '20208000100345678003',
                    'bank_name' => 'Ipak Yo\'li Banki Chilonzor filiali',
                    'mfo' => '00890',
                    'director_name' => 'Qodirov Farrux Tolibovich',
                    'contact_person' => 'Sodiqov Ulug\'bek Mansurovich',
                    'phone' => '+998 97 345 67 89',
                    'email' => 'trans@fayzcargo.uz'
                ],
                [
                    'name' => 'Turon Global Forwarding MCHJ',
                    'inn' => '309988776',
                    'bank_account' => '20208000300456789004',
                    'bank_name' => 'Hamkorbank ATB Sergeli filiali',
                    'mfo' => '00083',
                    'director_name' => 'Mirzayev Sanjar Otabekovich',
                    'contact_person' => 'Xolov Behzod Shuhratovich',
                    'phone' => '+998 99 456 78 90',
                    'email' => 'office@turonglobal.uz'
                ]
            ];

            $companyStmt = $pdo->prepare("
                INSERT INTO companies (name, inn, bank_account, bank_name, mfo, director_name, contact_person, phone, email) 
                VALUES (:name, :inn, :bank_account, :bank_name, :mfo, :director_name, :contact_person, :phone, :email)
            ");
            
            foreach ($companies as $comp) {
                $companyStmt->execute([
                    ':name' => $comp['name'],
                    ':inn' => $comp['inn'],
                    ':bank_account' => $comp['bank_account'],
                    ':bank_name' => $comp['bank_name'],
                    ':mfo' => $comp['mfo'],
                    ':director_name' => $comp['director_name'],
                    ':contact_person' => $comp['contact_person'],
                    ':phone' => $comp['phone'],
                    ':email' => $comp['email'],
                ]);
            }
        }

        $companyIds = $pdo->query("SELECT id FROM companies ORDER BY id ASC")->fetchAll(PDO::FETCH_COLUMN);

        // 2. Namunaviy mashinalar (O'zaro bog'langan Tortuvchi va Yarim tirkama juftliklari)
        $vehicleCount = (int)$pdo->query("SELECT COUNT(*) FROM vehicles")->fetchColumn();
        if ($vehicleCount === 0 && !empty($companyIds)) {
            $datePast = (clone $now)->modify('-1 year')->format('Y-m-d');
            $dateExpired = (clone $now)->modify('-5 days')->format('Y-m-d');
            $dateSoon12 = (clone $now)->modify('+12 days')->format('Y-m-d');
            $dateSoon25 = (clone $now)->modify('+25 days')->format('Y-m-d');
            $dateActive180 = (clone $now)->modify('+180 days')->format('Y-m-d');
            $dateActive300 = (clone $now)->modify('+300 days')->format('Y-m-d');

            $vStmt = $pdo->prepare("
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

            // Juftlik 1 (Silk Road Logistics): MAN TGX 18.440 + Krone Cool Liner
            $vStmt->execute([
                ':company_id' => $companyIds[0],
                ':paired_vehicle_id' => null,
                ':type' => 'Tortuvchi',
                ':plate_number' => '40 444 JBA',
                ':serial_number' => 'WMA06XZZ7DM606292',
                ':passport_issuer' => 'Toshkent sh. IIBB YHXB',
                ':passport_date' => $datePast,
                ':model' => 'MAN TGX 18.440',
                ':license_number' => 'АТ № 9400102',
                ':license_start_date' => $datePast,
                ':license_end_date' => $dateActive180,
                ':customs_number' => null,
                ':customs_start_date' => null,
                ':customs_end_date' => null,
                ':max_weight' => null,
                ':max_volume' => null
            ]);
            $tractorId1 = (int)$pdo->lastInsertId();

            $vStmt->execute([
                ':company_id' => $companyIds[0],
                ':paired_vehicle_id' => $tractorId1,
                ':type' => 'Tirkama',
                ':plate_number' => '40 5530 BA',
                ':serial_number' => 'NS272WZZ5DJ001138',
                ':passport_issuer' => 'Toshkent sh. IIBB YHXB',
                ':passport_date' => $datePast,
                ':model' => 'Krone Cool Liner',
                ':license_number' => 'АТ № 9400103',
                ':license_start_date' => $datePast,
                ':license_end_date' => $dateActive300,
                ':customs_number' => 'BOJX-UZ-9981',
                ':customs_start_date' => $datePast,
                ':customs_end_date' => $dateSoon12,
                ':max_weight' => 28.5,
                ':max_volume' => 88.0
            ]);
            $trailerId1 = (int)$pdo->lastInsertId();

            // Tortuvchiga tirkamani bog'lab qo'yamiz
            $pdo->exec("UPDATE vehicles SET paired_vehicle_id = {$trailerId1} WHERE id = {$tractorId1}");

            // Juftlik 2 (Silk Road Logistics): Volvo FH 500 + Schmitz Cargobull
            $vStmt->execute([
                ':company_id' => $companyIds[0],
                ':paired_vehicle_id' => null,
                ':type' => 'Tortuvchi',
                ':plate_number' => '40 L 957 OB',
                ':serial_number' => 'YV2RT40A1KB654321',
                ':passport_issuer' => 'Toshkent sh. IIBB YHXB',
                ':passport_date' => $datePast,
                ':model' => 'Volvo FH 500 Globetrotter',
                ':license_number' => 'АТ № 9400104',
                ':license_start_date' => $datePast,
                ':license_end_date' => $dateActive300,
                ':customs_number' => null,
                ':customs_start_date' => null,
                ':customs_end_date' => null,
                ':max_weight' => null,
                ':max_volume' => null
            ]);
            $tractorId2 = (int)$pdo->lastInsertId();

            $vStmt->execute([
                ':company_id' => $companyIds[0],
                ':paired_vehicle_id' => $tractorId2,
                ':type' => 'Yarim tirkama',
                ':plate_number' => '40 8888 BB',
                ':serial_number' => 'WK54321ZZ9KM11223',
                ':passport_issuer' => 'Toshkent sh. IIBB YHXB',
                ':passport_date' => $datePast,
                ':model' => 'Schmitz Cargobull S.CS',
                ':license_number' => 'АТ № 9400105',
                ':license_start_date' => $datePast,
                ':license_end_date' => $dateExpired,
                ':customs_number' => 'BOJX-UZ-4412',
                ':customs_start_date' => $datePast,
                ':customs_end_date' => $dateActive300,
                ':max_weight' => 25.0,
                ':max_volume' => 92.5
            ]);
            $trailerId2 = (int)$pdo->lastInsertId();
            $pdo->exec("UPDATE vehicles SET paired_vehicle_id = {$trailerId2} WHERE id = {$tractorId2}");

            // Juftlik 3 (Orient Express Cargo): Mercedes-Benz Actros + Krone Mega Liner
            $companyId2 = $companyIds[1] ?? $companyIds[0];
            $vStmt->execute([
                ':company_id' => $companyId2,
                ':paired_vehicle_id' => null,
                ':type' => 'Tortuvchi',
                ':plate_number' => '10 A 123 AA',
                ':serial_number' => 'WDB9634031L890123',
                ':passport_issuer' => 'Toshkent vil. IIB YHXB',
                ':passport_date' => $datePast,
                ':model' => 'Mercedes-Benz Actros 1845',
                ':license_number' => 'АТ № 9400106',
                ':license_start_date' => $datePast,
                ':license_end_date' => $dateActive180,
                ':customs_number' => null,
                ':customs_start_date' => null,
                ':customs_end_date' => null,
                ':max_weight' => null,
                ':max_volume' => null
            ]);
            $tractorId3 = (int)$pdo->lastInsertId();

            $vStmt->execute([
                ':company_id' => $companyId2,
                ':paired_vehicle_id' => $tractorId3,
                ':type' => 'Yarim tirkama',
                ':plate_number' => '10 1234 TA',
                ':serial_number' => 'NS999WZZ5DJ002244',
                ':passport_issuer' => 'Toshkent vil. IIB YHXB',
                ':passport_date' => $datePast,
                ':model' => 'Krone Mega Liner',
                ':license_number' => 'АТ № 9400107',
                ':license_start_date' => $datePast,
                ':license_end_date' => $dateSoon25,
                ':customs_number' => 'BOJX-UZ-7762',
                ':customs_start_date' => $datePast,
                ':customs_end_date' => $dateActive180,
                ':max_weight' => 26.0,
                ':max_volume' => 95.0
            ]);
            $trailerId3 = (int)$pdo->lastInsertId();
            $pdo->exec("UPDATE vehicles SET paired_vehicle_id = {$trailerId3} WHERE id = {$tractorId3}");
        }

        // 3. Namunaviy haydovchilar
        $driverCount = (int)$pdo->query("SELECT COUNT(*) FROM drivers")->fetchColumn();
        if ($driverCount === 0 && !empty($companyIds)) {
            $firstCompanyId = $companyIds[0];
            $secondCompanyId = $companyIds[1] ?? $firstCompanyId;

            // Mashinalar ID larini olamiz
            $t1 = $pdo->query("SELECT id, model, plate_number FROM vehicles WHERE plate_number = '40 444 JBA'")->fetch(PDO::FETCH_ASSOC);
            $tr1 = $pdo->query("SELECT id, model, plate_number FROM vehicles WHERE plate_number = '40 5530 BA'")->fetch(PDO::FETCH_ASSOC);
            $t2 = $pdo->query("SELECT id, model, plate_number FROM vehicles WHERE plate_number = '40 L 957 OB'")->fetch(PDO::FETCH_ASSOC);
            $tr2 = $pdo->query("SELECT id, model, plate_number FROM vehicles WHERE plate_number = '40 8888 BB'")->fetch(PDO::FETCH_ASSOC);

            $drivers = [
                [
                    'company_id' => $firstCompanyId,
                    'full_name' => 'Abdullayev Rustam Shavkatovich',
                    'short_name' => 'R. Abdullayev',
                    'passport_series' => 'AA 1234567',
                    'passport_date' => '2020-05-14',
                    'passport_issuer' => 'Toshkent shahar Chilonzor tumani IIB',
                    'region' => 'Toshkent shahri',
                    'district' => 'Chilonzor tumani',
                    'address' => 'Do\'mbirobod MFY, Navoiy ko\'chasi 15-uy',
                    'has_no_vehicle' => 0,
                    'tractor_id' => $t1['id'] ?? null,
                    'tractor_model' => $t1['model'] ?? 'MAN TGX 18.440',
                    'tractor_plate' => $t1['plate_number'] ?? '40 444 JBA',
                    'trailer_id' => $tr1['id'] ?? null,
                    'trailer_model' => $tr1['model'] ?? 'Krone Cool Liner',
                    'trailer_plate' => $tr1['plate_number'] ?? '40 5530 BA',
                    'lease_contract_number' => 'IJ-2024/001',
                    'contract_seq_number' => 1
                ],
                [
                    'company_id' => $firstCompanyId,
                    'full_name' => 'Karimov Sherzod Alisherovich',
                    'short_name' => 'Sh. Karimov',
                    'passport_series' => 'AB 7654321',
                    'passport_date' => '2019-08-20',
                    'passport_issuer' => 'Samarqand viloyati Urgut tumani IIB',
                    'region' => 'Samarqand viloyati',
                    'district' => 'Urgut tumani',
                    'address' => 'G\'o\'s MFY, Bog\'iston ko\'chasi 42-uy',
                    'has_no_vehicle' => 0,
                    'tractor_id' => $t2['id'] ?? null,
                    'tractor_model' => $t2['model'] ?? 'Volvo FH 500 Globetrotter',
                    'tractor_plate' => $t2['plate_number'] ?? '40 L 957 OB',
                    'trailer_id' => $tr2['id'] ?? null,
                    'trailer_model' => $tr2['model'] ?? 'Schmitz Cargobull S.CS',
                    'trailer_plate' => $tr2['plate_number'] ?? '40 8888 BB',
                    'lease_contract_number' => 'IJ-2024/002',
                    'contract_seq_number' => 2
                ],
                [
                    'company_id' => $secondCompanyId,
                    'full_name' => 'Normatov Anvar Sobirovich',
                    'short_name' => 'A. Normatov',
                    'passport_series' => 'AC 9911223',
                    'passport_date' => '2021-03-10',
                    'passport_issuer' => 'Farg\'ona viloyati Qo\'qon shahar IIB',
                    'region' => 'Farg\'ona viloyati',
                    'district' => 'Qo\'qon shahri',
                    'address' => 'Charxiy MFY, Istiqlol ko\'chasi 8-uy',
                    'has_no_vehicle' => 1, // Mashina yo'q!
                    'tractor_id' => null,
                    'tractor_model' => null,
                    'tractor_plate' => null,
                    'trailer_id' => null,
                    'trailer_model' => null,
                    'trailer_plate' => null,
                    'lease_contract_number' => null,
                    'contract_seq_number' => 3
                ],
                [
                    'company_id' => $secondCompanyId,
                    'full_name' => 'Yo\'ldoshev Bobur Erkinovich',
                    'short_name' => 'B. Yo\'ldoshev',
                    'passport_series' => 'AD 4455667',
                    'passport_date' => '2022-11-05',
                    'passport_issuer' => 'Toshkent viloyati Yangiyo\'l tumani IIB',
                    'region' => 'Toshkent viloyati',
                    'district' => 'Yangiyo\'l tumani',
                    'address' => 'Gulbahor MFY, Ziyokor ko\'chasi 21-uy',
                    'has_no_vehicle' => 0,
                    'tractor_id' => null,
                    'tractor_model' => 'Scania R450',
                    'tractor_plate' => '20 B 555 BB',
                    'trailer_id' => null,
                    'trailer_model' => 'Kögel Cargo',
                    'trailer_plate' => '20 7777 BA',
                    'lease_contract_number' => 'IJ-2024/004',
                    'contract_seq_number' => 4
                ]
            ];

            $dStmt = $pdo->prepare("
                INSERT INTO drivers (
                    company_id, full_name, short_name, passport_series, passport_date,
                    passport_issuer, region, district, address, has_no_vehicle,
                    tractor_id, tractor_model, tractor_plate,
                    trailer_id, trailer_model, trailer_plate,
                    lease_contract_number, contract_seq_number
                ) VALUES (
                    :company_id, :full_name, :short_name, :passport_series, :passport_date,
                    :passport_issuer, :region, :district, :address, :has_no_vehicle,
                    :tractor_id, :tractor_model, :tractor_plate,
                    :trailer_id, :trailer_model, :trailer_plate,
                    :lease_contract_number, :contract_seq_number
                )
            ");

            foreach ($drivers as $d) {
                $dStmt->execute([
                    ':company_id' => $d['company_id'],
                    ':full_name' => $d['full_name'],
                    ':short_name' => $d['short_name'],
                    ':passport_series' => $d['passport_series'],
                    ':passport_date' => $d['passport_date'],
                    ':passport_issuer' => $d['passport_issuer'],
                    ':region' => $d['region'],
                    ':district' => $d['district'],
                    ':address' => $d['address'],
                    ':has_no_vehicle' => $d['has_no_vehicle'],
                    ':tractor_id' => $d['tractor_id'],
                    ':tractor_model' => $d['tractor_model'],
                    ':tractor_plate' => $d['tractor_plate'],
                    ':trailer_id' => $d['trailer_id'],
                    ':trailer_model' => $d['trailer_model'],
                    ':trailer_plate' => $d['trailer_plate'],
                    ':lease_contract_number' => $d['lease_contract_number'],
                    ':contract_seq_number' => $d['contract_seq_number']
                ]);
            }
        }

        // 4. Namunaviy ASMAP birliklari
        $asmapCount = (int)$pdo->query("SELECT COUNT(*) FROM asmap_units")->fetchColumn();
        if ($asmapCount === 0 && !empty($companyIds)) {
            $t1 = $pdo->query("SELECT id, company_id FROM vehicles WHERE plate_number = '40 444 JBA'")->fetch(PDO::FETCH_ASSOC);
            $tr1 = $pdo->query("SELECT id FROM vehicles WHERE plate_number = '40 5530 BA'")->fetch(PDO::FETCH_ASSOC);
            $d1 = $pdo->query("SELECT id FROM drivers WHERE full_name LIKE '%Rustam%'")->fetch(PDO::FETCH_ASSOC);

            $t2 = $pdo->query("SELECT id, company_id FROM vehicles WHERE plate_number = '40 L 957 OB'")->fetch(PDO::FETCH_ASSOC);
            $tr2 = $pdo->query("SELECT id FROM vehicles WHERE plate_number = '40 8888 BB'")->fetch(PDO::FETCH_ASSOC);
            $d2 = $pdo->query("SELECT id FROM drivers WHERE full_name LIKE '%Sherzod%'")->fetch(PDO::FETCH_ASSOC);

            $t3 = $pdo->query("SELECT id, company_id FROM vehicles WHERE plate_number = '10 A 123 AA'")->fetch(PDO::FETCH_ASSOC);
            $tr3 = $pdo->query("SELECT id FROM vehicles WHERE plate_number = '10 1234 TA'")->fetch(PDO::FETCH_ASSOC);
            $d3 = $pdo->query("SELECT id FROM drivers WHERE full_name LIKE '%Bobur%'")->fetch(PDO::FETCH_ASSOC);

            $asmapStmt = $pdo->prepare("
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

            // ASMAP #1: Silk Road Logistics (Barchasi Balansda)
            if ($t1 && $tr1 && $d1) {
                $asmapStmt->execute([
                    ':company_id' => $t1['company_id'],
                    ':driver_id' => $d1['id'],
                    ':vehicle_id' => $t1['id'],
                    ':trailer_id' => $tr1['id'],
                    ':asmap_number' => 'ASMAP-UZ-1001',
                    ':vehicle_is_balance' => 1,
                    ':vehicle_lease_number' => null,
                    ':vehicle_lease_start_date' => null,
                    ':vehicle_lease_end_date' => null,
                    ':trailer_is_balance' => 1,
                    ':trailer_lease_number' => null,
                    ':trailer_lease_start_date' => null,
                    ':trailer_lease_end_date' => null,
                    ':status' => 'active',
                    ':notes' => 'Toshkent-Almati yo\'nalishida doimiy xalqaro reysda'
                ]);
            }

            // ASMAP #2: Silk Road Logistics (Tortuvchi Arendada, Yarim tirkama Balansda)
            if ($t2 && $tr2 && $d2) {
                $asmapStmt->execute([
                    ':company_id' => $t2['company_id'],
                    ':driver_id' => $d2['id'],
                    ':vehicle_id' => $t2['id'],
                    ':trailer_id' => $tr2['id'],
                    ':asmap_number' => 'ASMAP-UZ-1002',
                    ':vehicle_is_balance' => 0,
                    ':vehicle_lease_number' => 'Аsh 1321517',
                    ':vehicle_lease_start_date' => '2024-01-15',
                    ':vehicle_lease_end_date' => '2025-01-15',
                    ':trailer_is_balance' => 1,
                    ':trailer_lease_number' => null,
                    ':trailer_lease_start_date' => null,
                    ':trailer_lease_end_date' => null,
                    ':status' => 'active',
                    ':notes' => 'Tortuvchi ijaraga olingan (Ijara shartnomasi: Аsh 1321517)'
                ]);
            }

            // ASMAP #3: Orient Express Cargo (Tortuvchi Balansda, Yarim tirkama Arendada)
            if ($t3 && $tr3 && $d3) {
                $asmapStmt->execute([
                    ':company_id' => $t3['company_id'],
                    ':driver_id' => $d3['id'],
                    ':vehicle_id' => $t3['id'],
                    ':trailer_id' => $tr3['id'],
                    ':asmap_number' => 'ASMAP-UZ-2001',
                    ':vehicle_is_balance' => 1,
                    ':vehicle_lease_number' => null,
                    ':vehicle_lease_start_date' => null,
                    ':vehicle_lease_end_date' => null,
                    ':trailer_is_balance' => 0,
                    ':trailer_lease_number' => 'Аsh 9982314',
                    ':trailer_lease_start_date' => '2024-03-01',
                    ':trailer_lease_end_date' => '2025-03-01',
                    ':status' => 'active',
                    ':notes' => 'Yarim tirkama refrijerator ijarada'
                ]);
            }
        }
    }
}

