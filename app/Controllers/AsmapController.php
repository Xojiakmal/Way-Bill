<?php

namespace App\Controllers;

use App\Core\DateHelper;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Asmap;
use App\Models\Company;
use App\Models\Driver;
use App\Models\Vehicle;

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

        $stats = Asmap::ownershipStats($companyIdFilter, $search ?: null);

        View::render('asmap/index', [
            'title' => $company ? "ASMAP birliklari: {$company['name']}" : 'Barcha ASMAP xalqaro transport birliklari',
            'company' => $company,
            'units' => $units,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'search' => $search,
            'balanceCount' => $stats['balance'],
            'leaseCount' => $stats['lease']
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
            'nextAsmapNumber' => $nextAsmapNumber,
            'old' => $request->pullSession('old_asmap_input')
        ]);
    }

    public function store(Request $request): void
    {
        $companyId = (int)$request->input('company_id', $request->session('selected_company_id'));
        if (!$companyId) {
            $request->setFlash('error', 'Kompaniya tanlanmagan!');
            Response::redirect('/companies');
        }

        if (!Company::find($companyId)) {
            $request->setFlash('error', 'Bunday kompaniya mavjud emas!');
            Response::redirect('/companies');
        }

        $data = $request->all();
        $data['status'] = $data['status'] ?? 'active';
        $errors = $this->validateAsmapData($data, $companyId);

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
            Response::back('/asmap');
        }

        // Sanalarni to'g'irlash
        $data['company_id'] = $companyId;
        $data['vehicle_lease_start_date'] = DateHelper::parse($data['vehicle_lease_start_date'] ?? null);
        $data['vehicle_lease_end_date'] = DateHelper::parse($data['vehicle_lease_end_date'] ?? null);
        $data['trailer_lease_start_date'] = DateHelper::parse($data['trailer_lease_start_date'] ?? null);
        $data['trailer_lease_end_date'] = DateHelper::parse($data['trailer_lease_end_date'] ?? null);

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
        $data['status'] = $data['status'] ?? $unit['status'];
        $errors = $this->validateAsmapData($data, (int)$unit['company_id']);

        if (!empty($errors)) {
            if ($request->isAjax()) {
                Response::json([
                    'success' => false,
                    'message' => 'Ma\'lumotlarni to\'ldirishda xatoliklar mavjud.',
                    'errors' => $errors
                ], 422);
            }
            $request->setFlash('error', implode('<br>', $errors));
            Response::back('/asmap');
        }

        $data['vehicle_lease_start_date'] = DateHelper::parse($data['vehicle_lease_start_date'] ?? null);
        $data['vehicle_lease_end_date'] = DateHelper::parse($data['vehicle_lease_end_date'] ?? null);
        $data['trailer_lease_start_date'] = DateHelper::parse($data['trailer_lease_start_date'] ?? null);
        $data['trailer_lease_end_date'] = DateHelper::parse($data['trailer_lease_end_date'] ?? null);

        Asmap::update((int)$id, $data);

        if ($request->isAjax()) {
            Response::json([
                'success' => true,
                'message' => 'ASMAP birligi va biriktirilgan vositalar muvaffaqiyatli yangilandi!'
            ]);
        }

        $request->setFlash('success', "ASMAP birligi (#{$unit['asmap_number']}) muvaffaqiyatli yangilandi!");
        Response::redirect(Response::internalPath((string)$request->input('redirect'), '/asmap'));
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

    private function validateAsmapData(array &$data, int $companyId): array
    {
        $errors = [];

        if (!isset(Asmap::STATUSES[$data['status'] ?? ''])) {
            $errors['status'] = "Noto'g'ri holat tanlandi.";
        }

        // 1. Haydovchi
        $driverId = (int)($data['driver_id'] ?? 0);
        if ($driverId <= 0) {
            $errors['driver_id'] = 'Haydovchini tanlash majburiy.';
        } else {
            $driver = Driver::find($driverId);
            if (!$driver) {
                $errors['driver_id'] = 'Tanlangan haydovchi topilmadi.';
            } elseif (!empty($driver['company_id']) && (int)$driver['company_id'] !== $companyId) {
                $errors['driver_id'] = 'Tanlangan haydovchi boshqa kompaniyaga tegishli.';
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
            } elseif ((int)$vehicle['company_id'] !== $companyId) {
                $errors['vehicle_id'] = 'Tanlangan transport vositasi boshqa kompaniyaga tegishli.';
            } elseif ($vehicle['type'] === Vehicle::TYPE_SEMI_TRAILER) {
                $errors['vehicle_id'] = 'Yarim tirkama asosiy mashina bo\'la olmaydi.';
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
                } elseif ((int)$trailer['company_id'] !== $companyId) {
                    $errors['trailer_id'] = 'Tanlangan tirkama boshqa kompaniyaga tegishli.';
                } elseif ($trailerId === $vehicleId || $trailer['type'] === Vehicle::TYPE_TRACTOR) {
                    $errors['trailer_id'] = 'Tirkama o\'rniga tortuvchi yoki asosiy mashinaning o\'zi tanlangan.';
                }
            }
        } elseif ($vehicle) {
            // Yuk qismi o'zida bo'lgan mashinaga alohida tirkama biriktirilmaydi
            $trailerId = null;
            $data['trailer_id'] = '';
            $data['trailer_is_balance'] = '1';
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

            $startDate = DateHelper::parse($data['vehicle_lease_start_date'] ?? null);
            $endDate = DateHelper::parse($data['vehicle_lease_end_date'] ?? null);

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

                $trStartDate = DateHelper::parse($data['trailer_lease_start_date'] ?? null);
                $trEndDate = DateHelper::parse($data['trailer_lease_end_date'] ?? null);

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
}
