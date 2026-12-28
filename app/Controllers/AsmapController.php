<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Asmap;
use App\Models\Company;
use App\Models\Driver;
use App\Models\Vehicle;
use DateTime;

class AsmapController
{
    public function index(Request $request): void
    {
        $selectedCompanyId = $request->session('selected_company_id');
        $company = $selectedCompanyId ? Company::find((int)$selectedCompanyId) : null;

        $search = $request->get('search', '');
        $page = max(1, (int)$request->get('page', 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $companyIdFilter = $company ? (int)$company['id'] : null;
        $total = Asmap::count($companyIdFilter, $search ?: null);
        $units = Asmap::all($companyIdFilter, $search ?: null, $perPage, $offset);

        // Qo'shimcha statistika
        $balanceCount = 0;
        $leaseCount = 0;
        foreach ($units as $u) {
            if ($u['vehicle_is_balance'] && (empty($u['trailer_id']) || $u['trailer_is_balance'])) {
                $balanceCount++;
            } else {
                $leaseCount++;
            }
        }

        View::render('asmap/index', [
            'title' => $company ? "ASMAP birliklari: {$company['name']}" : 'Barcha ASMAP xalqaro transport birliklari',
            'company' => $company,
            'units' => $units,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'search' => $search,
            'balanceCount' => $balanceCount,
            'leaseCount' => $leaseCount
        ]);
    }

    public function create(Request $request): void
    {
        $selectedCompanyId = $request->session('selected_company_id');
        $company = $selectedCompanyId ? Company::find((int)$selectedCompanyId) : null;

        if (!$company) {
            $allCompanies = Company::all();
            if (!empty($allCompanies)) {
                $company = $allCompanies[0];
                $request->setSession('selected_company_id', $company['id']);
                $request->setFlash('info', "ASMAP qo'shish uchun standart korxona \"{$company['name']}\" tanlandi.");
            } else {
                $request->setFlash('error', 'ASMAP birligi qo\'shish uchun avval kamida bitta kompaniya yarating.');
                Response::redirect('/companies');
            }
        }

        $companyId = (int)$company['id'];
        $drivers = Asmap::getAvailableDrivers($companyId);
        $vehicles = Asmap::getAvailableTractorsAndTrailers($companyId);
        $semiTrailers = Asmap::getAvailableSemiTrailers($companyId);
        $nextAsmapNumber = Asmap::getNextAsmapNumber();

        View::render('asmap/create', [
            'title' => 'Yangi ASMAP birligi qo\'shish',
            'company' => $company,
            'drivers' => $drivers,
            'vehicles' => $vehicles,
            'semiTrailers' => $semiTrailers,
            'nextAsmapNumber' => $nextAsmapNumber
        ]);
    }

    public function store(Request $request): void
    {
        $companyId = (int)$request->input('company_id', $request->session('selected_company_id'));
        if (!$companyId) {
            $request->setFlash('error', 'Kompaniya tanlanmagan!');
            Response::redirect('/companies');
        }

        $data = $request->all();
        $errors = $this->validateAsmapData($data);

        if (!empty($errors)) {
            if ($request->isAjax()) {
                Response::json([
                    'success' => false,
                    'message' => 'Ma\'lumotlarni kiritishda xatoliklar mavjud.',
                    'errors' => $errors
                ], 422);
            }
            $request->setSession('old_asmap_input', $data);
            $request->setFlash('error', implode('<br>', $errors));
            Response::back();
        }

        // Sanalarni to'g'irlash
        $data['company_id'] = $companyId;
        $data['vehicle_lease_start_date'] = $this->parseDate($data['vehicle_lease_start_date'] ?? null);
        $data['vehicle_lease_end_date'] = $this->parseDate($data['vehicle_lease_end_date'] ?? null);
        $data['trailer_lease_start_date'] = $this->parseDate($data['trailer_lease_start_date'] ?? null);
        $data['trailer_lease_end_date'] = $this->parseDate($data['trailer_lease_end_date'] ?? null);

        $id = Asmap::create($data);

        if ($request->isAjax()) {
            Response::json([
                'success' => true,
                'message' => 'Yangi ASMAP birligi muvaffaqiyatli saqlandi!',
                'id' => $id,
                'redirect' => '/asmap'
            ]);
        }

        $request->setFlash('success', "Yangi ASMAP birligi muvaffaqiyatli ro'yxatdan o'tkazildi!");
        Response::redirect('/asmap');
    }

    public function show(Request $request, string $id): void
    {
        $unit = Asmap::find((int)$id);
        if (!$unit) {
            Response::json(['success' => false, 'error' => 'ASMAP birligi topilmadi!'], 404);
        }

        Response::json([
            'success' => true,
            'unit' => $unit
        ]);
    }

    public function edit(Request $request, string $id): void
    {
        $unit = Asmap::find((int)$id);
        if (!$unit) {
            if ($request->isAjax()) {
                Response::json(['success' => false, 'error' => 'ASMAP birligi topilmadi!'], 404);
            }
            $request->setFlash('error', 'ASMAP birligi topilmadi.');
            Response::redirect('/asmap');
        }

        $companyId = (int)$unit['company_id'];
        $drivers = Asmap::getAvailableDrivers($companyId);
        $vehicles = Asmap::getAvailableTractorsAndTrailers($companyId);
        $semiTrailers = Asmap::getAvailableSemiTrailers($companyId);

        if ($request->isAjax()) {
            Response::json([
                'success' => true,
                'unit' => $unit,
                'drivers' => $drivers,
                'vehicles' => $vehicles,
                'semiTrailers' => $semiTrailers
            ]);
        }

        View::render('asmap/edit', [
            'title' => "ASMAP birligini tahrirlash (#{$unit['asmap_number']})",
            'unit' => $unit,
            'drivers' => $drivers,
            'vehicles' => $vehicles,
            'semiTrailers' => $semiTrailers
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $unit = Asmap::find((int)$id);
        if (!$unit) {
            if ($request->isAjax()) {
                Response::json(['success' => false, 'error' => 'ASMAP birligi topilmadi!'], 404);
            }
            Response::redirect('/asmap');
        }

        $data = $request->all();
        $errors = $this->validateAsmapData($data, true);

        if (!empty($errors)) {
            if ($request->isAjax()) {
                Response::json([
                    'success' => false,
                    'message' => 'Ma\'lumotlarni to\'ldirishda xatoliklar mavjud.',
                    'errors' => $errors
                ], 422);
            }
            $request->setFlash('error', implode('<br>', $errors));
            Response::back();
        }

        $data['vehicle_lease_start_date'] = $this->parseDate($data['vehicle_lease_start_date'] ?? null);
        $data['vehicle_lease_end_date'] = $this->parseDate($data['vehicle_lease_end_date'] ?? null);
        $data['trailer_lease_start_date'] = $this->parseDate($data['trailer_lease_start_date'] ?? null);
        $data['trailer_lease_end_date'] = $this->parseDate($data['trailer_lease_end_date'] ?? null);

        Asmap::update((int)$id, $data);

        if ($request->isAjax()) {
            Response::json([
                'success' => true,
                'message' => 'ASMAP birligi va biriktirilgan vositalar muvaffaqiyatli yangilandi!'
            ]);
        }

        $request->setFlash('success', "ASMAP birligi (#{$unit['asmap_number']}) muvaffaqiyatli yangilandi!");
        Response::redirect('/asmap');
    }

    public function delete(Request $request, string $id): void
    {
        $unit = Asmap::find((int)$id);
        if ($unit) {
            Asmap::delete((int)$id);
            $request->setFlash('success', "ASMAP birligi (#{$unit['asmap_number']}) ro'yxatdan o'chirildi.");
        } else {
            $request->setFlash('error', 'ASMAP birligi topilmadi.');
        }

        Response::redirect('/asmap');
    }

    private function validateAsmapData(array $data, bool $isUpdate = false): array
    {
        $errors = [];

        // 1. Haydovchi
        $driverId = (int)($data['driver_id'] ?? 0);
        if ($driverId <= 0) {
            $errors['driver_id'] = 'Haydovchini tanlash majburiy.';
        } else {
            $driver = Driver::find($driverId);
            if (!$driver) {
                $errors['driver_id'] = 'Tanlangan haydovchi topilmadi.';
            }
        }

        // 2. Asosiy mashina
        $vehicleId = (int)($data['vehicle_id'] ?? 0);
        $vehicle = null;
        if ($vehicleId <= 0) {
            $errors['vehicle_id'] = 'Asosiy transport vositasini (Tortuvchi yoki Tirkama) tanlash majburiy.';
        } else {
            $vehicle = Vehicle::find($vehicleId);
            if (!$vehicle) {
                $errors['vehicle_id'] = 'Tanlangan transport vositasi topilmadi.';
            }
        }

        // 3. Agar Tortuvchi bo'lsa -> Yarim tirkama majburiy
        $isTractor = ($vehicle && $vehicle['type'] === 'Tortuvchi');
        $trailerId = !empty($data['trailer_id']) ? (int)$data['trailer_id'] : null;

        if ($isTractor) {
            if (!$trailerId) {
                $errors['trailer_id'] = 'Tortuvchi mashina uchun biriktiriladigan Yarim tirkama tanlanishi shart.';
            } else {
                $trailer = Vehicle::find($trailerId);
                if (!$trailer) {
                    $errors['trailer_id'] = 'Tanlangan yarim tirkama topilmadi.';
                }
            }
        }

        // 4. Asosiy mashina Arenda holati tekshiruvi (agar balansda bo'lmasa)
        $vehicleIsBalance = !empty($data['vehicle_is_balance']);
        if (!$vehicleIsBalance) {
            $leaseNum = trim((string)($data['vehicle_lease_number'] ?? ''));
            if (empty($leaseNum)) {
                $errors['vehicle_lease_number'] = 'Mashina balansda bo\'lmasa, arenda shartnomasi raqamini kiritish majburiy (masalan: "Аsh 1321517").';
            } elseif (mb_strlen($leaseNum) < 3) {
                $errors['vehicle_lease_number'] = 'Arenda raqami kamida 3 ta belgidan iborat bo\'lishi kerak.';
            }

            $startDate = $this->parseDate($data['vehicle_lease_start_date'] ?? null);
            $endDate = $this->parseDate($data['vehicle_lease_end_date'] ?? null);

            if (!$startDate) {
                $errors['vehicle_lease_start_date'] = 'Arenda boshlanish sanasini to\'g\'ri kiriting (dd-mm-yyyy).';
            }
            if (!$endDate) {
                $errors['vehicle_lease_end_date'] = 'Arenda tugash sanasini to\'g\'ri kiriting (dd-mm-yyyy).';
            }
            if ($startDate && $endDate && strtotime($endDate) < strtotime($startDate)) {
                $errors['vehicle_lease_dates'] = 'Mashina arenda tugash sanasi olingan sanadan oldin bo\'lishi mumkin emas.';
            }
        }

        // 5. Yarim tirkama Arenda holati tekshiruvi (agar mavjud bo'lsa va balansda bo'lmasa)
        if ($isTractor && $trailerId) {
            $trailerIsBalance = !empty($data['trailer_is_balance']);
            if (!$trailerIsBalance) {
                $trLeaseNum = trim((string)($data['trailer_lease_number'] ?? ''));
                if (empty($trLeaseNum)) {
                    $errors['trailer_lease_number'] = 'Tirkama balansda bo\'lmasa, tirkama arenda raqamini kiritish majburiy.';
                }

                $trStartDate = $this->parseDate($data['trailer_lease_start_date'] ?? null);
                $trEndDate = $this->parseDate($data['trailer_lease_end_date'] ?? null);

                if (!$trStartDate) {
                    $errors['trailer_lease_start_date'] = 'Tirkama arenda boshlanish sanasini kiriting (dd-mm-yyyy).';
                }
                if (!$trEndDate) {
                    $errors['trailer_lease_end_date'] = 'Tirkama arenda tugash sanasini kiriting (dd-mm-yyyy).';
                }
                if ($trStartDate && $trEndDate && strtotime($trEndDate) < strtotime($trStartDate)) {
                    $errors['trailer_lease_dates'] = 'Tirkama arenda tugash sanasi olingan sanadan oldin bo\'la olmaydi.';
                }
            }
        }

        return $errors;
    }

    private function parseDate(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        $clean = trim($value);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $clean)) {
            return $clean;
        }

        if (preg_match('/^(\d{1,2})[-.\/](\d{1,2})[-.\/](\d{4})$/', $clean, $matches)) {
            $day = (int)$matches[1];
            $month = (int)$matches[2];
            $year = (int)$matches[3];

            if (checkdate($month, $day, $year)) {
                return sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        $ts = strtotime($clean);
        return $ts ? date('Y-m-d', $ts) : null;
    }
}
