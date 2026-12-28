<?php

namespace App\Controllers;

use App\Core\DateHelper;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Asmap;
use App\Models\Company;
use App\Models\Vehicle;

class VehicleController
{
    public function index(Request $request): void
    {
        $selectedCompanyId = $request->session('selected_company_id');
        $company = $selectedCompanyId ? Company::find((int)$selectedCompanyId) : null;

        $type = $request->get('type', '');
        $search = $request->get('search', '');
        $page = max(1, (int)$request->get('page', 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $companyIdFilter = $company ? (int)$company['id'] : null;
        $total = Vehicle::count($companyIdFilter, $type ?: null, $search ?: null);
        $vehicles = Vehicle::all($companyIdFilter, $type ?: null, $search ?: null, $perPage, $offset);

        View::render('vehicles/index', [
            'title' => $company ? "Mashinalar: {$company['name']}" : 'Barcha mashinalar ro\'yxati',
            'company' => $company,
            'vehicles' => $vehicles,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'currentType' => $type,
            'currentSearch' => $search,
            'vehicleTypes' => Vehicle::getTypes()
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
                $request->setFlash('info', "Mashina qo'shish uchun standart korxona \"{$company['name']}\" tanlandi.");
            } else {
                $request->setFlash('error', 'Mashina qo\'shish uchun avval kompaniya yarating.');
                Response::redirect('/companies');
            }
        }

        View::render('vehicles/create_wizard', [
            'title' => 'Yangi avtopoezd qo\'shish (Tortuvchi + Yarim tirkama)',
            'company' => $company,
            'vehicleTypes' => Vehicle::getTypes(),
            'old' => $request->pullSession('old_vehicle_input')
        ]);
    }

    public function store(Request $request): void
    {
        $companyId = (int)$request->input('company_id', $request->session('selected_company_id'));
        if (!$companyId) {
            if ($request->isAjax()) {
                Response::json(['success' => false, 'error' => 'Kompaniya tanlanmagan!'], 400);
            }
            $request->setFlash('error', 'Kompaniya tanlanmagan!');
            Response::redirect('/companies');
        }

        $company = Company::find($companyId);
        if (!$company) {
            if ($request->isAjax()) {
                Response::json(['success' => false, 'error' => 'Bunday kompaniya mavjud emas!'], 404);
            }
            Response::redirect('/companies');
        }

        $data = $request->all();

        // 1. Agar birlashtirilgan Tortuvchi + Yarim tirkama kiritilgan bo'lsa (Asosiy yangi rejim)
        if (isset($data['tractor_plate_number']) || isset($data['trailer_plate_number'])) {
            $trailerType = ($data['trailer_type'] ?? '') === Vehicle::TYPE_TRAILER 
                ? Vehicle::TYPE_TRAILER 
                : Vehicle::TYPE_SEMI_TRAILER;

            $tractorData = [
                'plate_number' => $data['tractor_plate_number'] ?? '',
                'serial_number' => $data['tractor_serial_number'] ?? '',
                'passport_issuer' => $data['tractor_passport_issuer'] ?? '',
                'passport_date' => $data['tractor_passport_date'] ?? '',
                'model' => $data['tractor_model'] ?? '',
                'license_number' => $data['tractor_license_number'] ?? '',
                'license_start_date' => $data['tractor_license_start_date'] ?? '',
                'license_end_date' => $data['tractor_license_end_date'] ?? '',
            ];

            // Agar Tirkama tanlansa: asosiy ma'lumotlarni tortuvchidan olsin (yuk qismi o'zida bo'lgan mashinalar uchun)
            if ($trailerType === Vehicle::TYPE_TRAILER) {
                $trailerData = [
                    'type' => Vehicle::TYPE_TRAILER,
                    'plate_number' => $tractorData['plate_number'],
                    'serial_number' => $tractorData['serial_number'],
                    'passport_issuer' => $tractorData['passport_issuer'],
                    'passport_date' => $tractorData['passport_date'],
                    'model' => $tractorData['model'],
                    'license_number' => $tractorData['license_number'],
                    'license_start_date' => $tractorData['license_start_date'],
                    'license_end_date' => $tractorData['license_end_date'],
                    'customs_number' => $data['trailer_customs_number'] ?? '',
                    'customs_start_date' => $data['trailer_customs_start_date'] ?? '',
                    'customs_end_date' => $data['trailer_customs_end_date'] ?? '',
                    'max_weight' => $data['trailer_max_weight'] ?? '',
                    'max_volume' => $data['trailer_max_volume'] ?? '',
                ];
            } else {
                $trailerData = [
                    'type' => Vehicle::TYPE_SEMI_TRAILER,
                    'plate_number' => $data['trailer_plate_number'] ?? '',
                    'serial_number' => $data['trailer_serial_number'] ?? '',
                    'passport_issuer' => $data['trailer_passport_issuer'] ?? '',
                    'passport_date' => $data['trailer_passport_date'] ?? '',
                    'model' => $data['trailer_model'] ?? '',
                    'license_number' => $data['trailer_license_number'] ?? '',
                    'license_start_date' => $data['trailer_license_start_date'] ?? '',
                    'license_end_date' => $data['trailer_license_end_date'] ?? '',
                    'customs_number' => $data['trailer_customs_number'] ?? '',
                    'customs_start_date' => $data['trailer_customs_start_date'] ?? '',
                    'customs_end_date' => $data['trailer_customs_end_date'] ?? '',
                    'max_weight' => $data['trailer_max_weight'] ?? '',
                    'max_volume' => $data['trailer_max_volume'] ?? '',
                ];
            }

            $errors = $this->validatePairedVehicleData($tractorData, $trailerData);

            if (!empty($errors)) {
                if ($request->isAjax()) {
                    Response::json([
                        'success' => false,
                        'message' => 'Ma\'lumotlarni to\'ldirishda xatoliklar mavjud.',
                        'errors' => $errors
                    ], 422);
                }
                $request->setSession('old_vehicle_input', $data);
                $request->setFlash('error', implode('<br>', $errors));
                Response::back('/vehicles');
            }

            // Sanalarni Y-m-d formatiga o'tkazish
            $tractorData['passport_date'] = DateHelper::parse($tractorData['passport_date']);
            $tractorData['license_start_date'] = DateHelper::parse($tractorData['license_start_date']);
            $tractorData['license_end_date'] = DateHelper::parse($tractorData['license_end_date']);

            $trailerData['passport_date'] = DateHelper::parse($trailerData['passport_date']);
            $trailerData['license_start_date'] = DateHelper::parse($trailerData['license_start_date']);
            $trailerData['license_end_date'] = DateHelper::parse($trailerData['license_end_date']);
            $trailerData['customs_start_date'] = DateHelper::parse($trailerData['customs_start_date']);
            $trailerData['customs_end_date'] = DateHelper::parse($trailerData['customs_end_date']);

            $result = Vehicle::createPaired($companyId, $tractorData, $trailerData);

            $request->removeSession('old_vehicle_input');

            if ($request->isAjax()) {
                Response::json([
                    'success' => true,
                    'message' => 'Avtopoezd (Tortuvchi va Yarim tirkama) muvaffaqiyatli saqlandi va o\'zaro bog\'landi!',
                    'result' => $result,
                    'redirect' => '/vehicles'
                ]);
            }

            $request->setFlash('success', "Avtopoezd (Tortuvchi {$tractorData['plate_number']} va {$trailerData['plate_number']}) muvaffaqiyatli saqlandi va o'zaro bog'landi!");
            Response::redirect('/vehicles');
        }

        // 2. Yagona mashina kiritilganda (fallback)
        $errors = $this->validateVehicleData($data);

        if (!empty($errors)) {
            if ($request->isAjax()) {
                Response::json([
                    'success' => false,
                    'message' => 'Ma\'lumotlarni to\'ldirishda xatoliklar mavjud.',
                    'errors' => $errors
                ], 422);
            }
            $request->setSession('old_vehicle_input', $data);
            $request->setFlash('error', implode('<br>', $errors));
            Response::back('/vehicles');
        }

        $data['company_id'] = $companyId;
        $data['passport_date'] = DateHelper::parse($data['passport_date'] ?? null);
        $data['license_start_date'] = DateHelper::parse($data['license_start_date'] ?? null);
        $data['license_end_date'] = DateHelper::parse($data['license_end_date'] ?? null);
        $data['customs_start_date'] = DateHelper::parse($data['customs_start_date'] ?? null);
        $data['customs_end_date'] = DateHelper::parse($data['customs_end_date'] ?? null);

        $vehicleId = Vehicle::create($data);
        $request->removeSession('old_vehicle_input');

        if ($request->isAjax()) {
            Response::json([
                'success' => true,
                'message' => 'Mashina muvaffaqiyatli saqlandi!',
                'vehicle_id' => $vehicleId,
                'redirect' => '/vehicles'
            ]);
        }

        $request->setFlash('success', 'Mashina muvaffaqiyatli qo\'shildi!');
        Response::redirect('/vehicles');
    }

    public function show(Request $request, string $id): void
    {
        $vehicle = Vehicle::find((int)$id);
        if (!$vehicle) {
            Response::json(['success' => false, 'error' => 'Mashina topilmadi!'], 404);
        }

        Response::json([
            'success' => true,
            'vehicle' => $vehicle
        ]);
    }

    public function edit(Request $request, string $id): void
    {
        $vehicle = Vehicle::find((int)$id);
        if (!$vehicle) {
            $request->setFlash('error', 'Mashina topilmadi.');
            Response::redirect('/vehicles');
        }

        $values = $request->pullSession("old_vehicle_edit_{$vehicle['id']}");
        if (!$values) {
            $values = $vehicle;
            foreach (['passport_date', 'license_start_date', 'license_end_date', 'customs_start_date', 'customs_end_date'] as $field) {
                $values[$field] = DateHelper::display($vehicle[$field]);
            }
        }

        View::render('vehicles/edit', [
            'title' => 'Mashinani tahrirlash',
            'vehicle' => $vehicle,
            'values' => $values,
            'isBuiltIn' => Vehicle::isBuiltInPair($vehicle),
            'backUrl' => Response::internalPath((string)$request->get('return'), '/vehicles')
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $vehicle = Vehicle::find((int)$id);
        if (!$vehicle) {
            $request->setFlash('error', 'Mashina topilmadi.');
            Response::redirect('/vehicles');
        }

        $data = $request->all();
        $data['type'] = $vehicle['type'];
        $errors = $this->validateVehicleData($data, (int)$vehicle['id']);

        if (Vehicle::isBuiltInPair($vehicle) && empty($errors['plate_number'])) {
            if (!preg_match('/^\d{2}\s(\d{3}\s[A-Z]{3}|[A-Z]\s\d{3}\s[A-Z]{2})$/', $data['plate_number'])) {
                $errors['plate_number'] = 'Mashina raqami noto\'g\'ri formatda. Masalan: 40 444 JBA yoki 40 L 957 OB';
            } elseif (Vehicle::findByPlateNumber($data['plate_number'], (int)$vehicle['paired_vehicle_id'], $vehicle['paired_type'])) {
                $errors['plate_number'] = 'Ushbu mashina raqami allaqachon ro\'yxatdan o\'tgan!';
            }
        }

        if (!empty($errors)) {
            $request->setSession("old_vehicle_edit_{$vehicle['id']}", $data);
            $request->setFlash('error', implode('<br>', $errors));
            Response::back("/vehicles/{$vehicle['id']}/edit");
        }

        foreach (['passport_date', 'license_start_date', 'license_end_date', 'customs_start_date', 'customs_end_date'] as $field) {
            $data[$field] = DateHelper::parse($data[$field] ?? null);
        }

        Vehicle::update($vehicle, $data);
        $request->setFlash('success', "{$vehicle['type']} ({$data['plate_number']}) ma'lumotlari yangilandi.");
        Response::redirect(Response::internalPath((string)$request->input('redirect'), '/vehicles'));
    }

    public function delete(Request $request, string $id): void
    {
        $vehicle = Vehicle::find((int)$id);
        if ($vehicle) {
            $usedCount = Asmap::countByVehicle((int)$id);
            if ($usedCount > 0) {
                $request->setFlash('error', "Mashina ({$vehicle['plate_number']}) o'chirilmadi: u {$usedCount} ta ASMAP birligida ishlatilyapti. Avval shu birliklarda mashinani almashtiring yoki birlikni o'chiring.");
                Response::redirect('/vehicles');
            }
            Vehicle::delete((int)$id);
            $request->setFlash('success', "Mashina ({$vehicle['plate_number']}) muvaffaqiyatli o'chirildi.");
        } else {
            $request->setFlash('error', "Mashina topilmadi.");
        }

        Response::redirect('/vehicles');
    }

    public function checkPlate(Request $request): void
    {
        $plate = (string)$request->get('plate', '');
        $excludeId = $request->get('exclude_id') ? (int)$request->get('exclude_id') : null;

        if (empty(trim($plate))) {
            Response::json(['available' => true]);
        }

        $existing = Vehicle::findByPlateNumber($plate, $excludeId);

        Response::json([
            'available' => $existing === null,
            'message' => $existing !== null ? 'Bu mashina raqami allaqachon ro\'yxatga olingan!' : 'Raqam bo\'sh va to\'g\'ri'
        ]);
    }

    private function cyrillicToLatin(string $str): string
    {
        $map = [
            'А' => 'A', 'В' => 'B', 'Е' => 'E', 'К' => 'K', 'М' => 'M', 'Н' => 'H',
            'О' => 'O', 'Р' => 'P', 'С' => 'C', 'Т' => 'T', 'Х' => 'X', 'У' => 'Y',
            'Д' => 'D', 'Ж' => 'J', 'Л' => 'L', 'З' => 'Z', 'Г' => 'G', 'И' => 'I',
            'Б' => 'B', 'Ф' => 'F', 'Я' => 'YA', 'Ш' => 'SH', 'Ч' => 'CH'
        ];
        return strtr(mb_strtoupper($str, 'UTF-8'), $map);
    }

    public function formatPlateNumber(string $raw, string $type): string
    {
        $clean = trim($raw);
        $clean = $this->cyrillicToLatin($clean);
        $clean = strtoupper($clean);
        $compact = preg_replace('/[^A-Z0-9]/', '', $clean);

        if ($type === Vehicle::TYPE_TRACTOR) {
            if (preg_match('/^(\d{2})([A-Z])(\d{3})([A-Z]{2})$/', $compact, $m)) {
                return "{$m[1]} {$m[2]} {$m[3]} {$m[4]}";
            }
            if (preg_match('/^(\d{2})(\d{3})([A-Z]{3})$/', $compact, $m)) {
                return "{$m[1]} {$m[2]} {$m[3]}";
            }
        } elseif ($type === Vehicle::TYPE_TRAILER) {
            // Tirkama: ham tirkama formati (40 5530 BA), ham yuk qismi o'zida bo'lgan mashina (Isuzu, Ford) formatlarini qabul qiladi
            if (preg_match('/^(\d{2})([A-Z])(\d{3})([A-Z]{2})$/', $compact, $m)) {
                return "{$m[1]} {$m[2]} {$m[3]} {$m[4]}";
            }
            if (preg_match('/^(\d{2})(\d{3})([A-Z]{3})$/', $compact, $m)) {
                return "{$m[1]} {$m[2]} {$m[3]}";
            }
            if (preg_match('/^(\d{2})(\d{4})([A-Z]{2})$/', $compact, $m)) {
                return "{$m[1]} {$m[2]} {$m[3]}";
            }
        } else {
            // Yarim tirkama: standart 40 5530 BA formati
            if (preg_match('/^(\d{2})(\d{4})([A-Z]{2})$/', $compact, $m)) {
                return "{$m[1]} {$m[2]} {$m[3]}";
            }
        }

        return preg_replace('/\s+/', ' ', $clean);
    }

    public function formatSerialNumber(string $raw): string
    {
        $clean = $this->cyrillicToLatin($raw);
        return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim($clean)));
    }

    public function formatLicenseNumber(string $raw): string
    {
        $clean = trim($raw);
        $clean = preg_replace('/\s+/', ' ', $clean);

        if (preg_match('/^([a-zA-Zа-яА-ЯёЁ]{2})\s*(?:№|NO|N|#)?\s*(\d{5,8})$/u', $clean, $m)) {
            $series = mb_strtoupper($m[1], 'UTF-8');
            return "{$series} № {$m[2]}";
        }

        return $clean;
    }

    /**
     * Birlashtirilgan Tortuvchi + Yarim tirkama / Tirkama validatsiyasi
     */
    private function validatePairedVehicleData(array &$tractor, array &$trailer): array
    {
        $errors = [];

        // 1. TORTUVCHI VALIDATSIYASI
        $tPlate = $this->formatPlateNumber($tractor['plate_number'] ?? '', Vehicle::TYPE_TRACTOR);
        $tractor['plate_number'] = $tPlate;
        $tSerial = $this->formatSerialNumber($tractor['serial_number'] ?? '');
        $tractor['serial_number'] = $tSerial;
        $tractor['model'] = trim($tractor['model'] ?? '');
        $tractor['passport_issuer'] = trim($tractor['passport_issuer'] ?? '');
        $tractor['license_number'] = $this->formatLicenseNumber($tractor['license_number'] ?? '');

        if (empty($tPlate)) {
            $errors['tractor_plate_number'] = 'Tortuvchi mashina raqamini kiritish majburiy.';
        } else {
            $p1 = '/^\d{2}\s\d{3}\s[A-Z]{3}$/';
            $p2 = '/^\d{2}\s[A-Z]\s\d{3}\s[A-Z]{2}$/';
            if (!preg_match($p1, $tPlate) && !preg_match($p2, $tPlate)) {
                $errors['tractor_plate_number'] = 'Tortuvchi raqami noto\'g\'ri formatda. Masalan: 40 444 JBA yoki 40 L 957 OB';
            } elseif (Vehicle::findByPlateNumber($tPlate, null, Vehicle::TYPE_TRACTOR)) {
                $errors['tractor_plate_number'] = "Tortuvchi raqami ({$tPlate}) allaqachon ro'yxatdan o'tgan!";
            }
        }

        if (empty($tSerial) || strlen($tSerial) < 8) {
            $errors['tractor_serial_number'] = 'Tortuvchi seriya raqami (VIN) kamida 8 ta belgidan iborat bo\'lishi kerak.';
        }
        if (empty($tractor['passport_issuer'])) {
            $errors['tractor_passport_issuer'] = 'Tortuvchi texpasport bergan organni kiriting.';
        }
        if (!DateHelper::parse($tractor['passport_date'] ?? null)) {
            $errors['tractor_passport_date'] = 'Tortuvchi texpasport sanasi noto\'g\'ri (kun-oy-yil).';
        }
        if (empty($tractor['model'])) {
            $errors['tractor_model'] = 'Tortuvchi rusumini kiriting.';
        }
        if (empty($tractor['license_number'])) {
            $errors['tractor_license_number'] = 'Tortuvchi litsenziya raqamini kiriting.';
        }
        $tLicStart = DateHelper::parse($tractor['license_start_date'] ?? null);
        $tLicEnd = DateHelper::parse($tractor['license_end_date'] ?? null);
        if (!$tLicStart || !$tLicEnd) {
            $errors['tractor_license_date'] = 'Tortuvchi litsenziya sanalarini to\'liq kiriting.';
        } elseif ($tLicEnd < $tLicStart) {
            $errors['tractor_license_date'] = 'Tortuvchi litsenziya tugash sanasi olingan sanadan oldin bo\'lishi mumkin emas.';
        }

        // 2. TIRKAMA / YARIM TIRKAMA VALIDATSIYASI
        $trailerType = in_array($trailer['type'] ?? '', [Vehicle::TYPE_SEMI_TRAILER, Vehicle::TYPE_TRAILER], true)
            ? $trailer['type']
            : Vehicle::TYPE_SEMI_TRAILER;
        $trailer['type'] = $trailerType;

        if ($trailerType === Vehicle::TYPE_TRAILER) {
            // Tirkama: asosiy ma'lumotlarni tortuvchidan oladi (yuk qismi o'zida bo'lgan mashinalar - Isuzu, Ford va hk)
            $trailer['plate_number'] = $tractor['plate_number'];
            $trailer['serial_number'] = $tractor['serial_number'];
            $trailer['model'] = $tractor['model'];
            $trailer['passport_issuer'] = $tractor['passport_issuer'];
            $trailer['passport_date'] = $tractor['passport_date'];
            $trailer['license_number'] = $tractor['license_number'];
            $trailer['license_start_date'] = $tractor['license_start_date'];
            $trailer['license_end_date'] = $tractor['license_end_date'];

            // Agar bazada allaqachon ayni shu raqamli boshqa Tirkama mavjud bo'lsa
            if (Vehicle::findByPlateNumber($trailer['plate_number'], null, Vehicle::TYPE_TRAILER)) {
                $errors['trailer_plate_number'] = "Tirkama raqami ({$trailer['plate_number']}) allaqachon ro'yxatdan o'tgan!";
            }
        } else {
            // Yarim tirkama: mustaqil alohida tirkama raqami va ma'lumotlari
            $trPlate = $this->formatPlateNumber($trailer['plate_number'] ?? '', $trailerType);
            $trailer['plate_number'] = $trPlate;
            $trSerial = $this->formatSerialNumber($trailer['serial_number'] ?? '');
            $trailer['serial_number'] = $trSerial;
            $trailer['model'] = trim($trailer['model'] ?? '');
            $trailer['passport_issuer'] = trim($trailer['passport_issuer'] ?? '');
            $trailer['license_number'] = $this->formatLicenseNumber($trailer['license_number'] ?? '');

            if (empty($trPlate)) {
                $errors['trailer_plate_number'] = 'Yarim tirkama raqamini kiritish majburiy.';
            } else {
                $pTr = '/^\d{2}\s\d{4}\s[A-Z]{2}$/';
                if (!preg_match($pTr, $trPlate)) {
                    $errors['trailer_plate_number'] = 'Yarim tirkama raqami noto\'g\'ri formatda. Masalan: 40 5530 BA';
                } elseif (Vehicle::findByPlateNumber($trPlate, null, Vehicle::TYPE_SEMI_TRAILER)) {
                    $errors['trailer_plate_number'] = "Yarim tirkama raqami ({$trPlate}) allaqachon ro'yxatdan o'tgan!";
                }
            }

            if (empty($trSerial) || strlen($trSerial) < 8) {
                $errors['trailer_serial_number'] = 'Yarim tirkama seriya raqami (VIN) kamida 8 ta belgidan iborat bo\'lishi kerak.';
            }
            if (empty($trailer['passport_issuer'])) {
                $errors['trailer_passport_issuer'] = 'Yarim tirkama texpasport bergan organni kiriting.';
            }
            if (!DateHelper::parse($trailer['passport_date'] ?? null)) {
                $errors['trailer_passport_date'] = 'Yarim tirkama texpasport sanasi noto\'g\'ri (kun-oy-yil).';
            }
            if (empty($trailer['model'])) {
                $errors['trailer_model'] = 'Yarim tirkama rusumini kiriting.';
            }
            if (empty($trailer['license_number'])) {
                $errors['trailer_license_number'] = 'Yarim tirkama litsenziya raqamini kiriting.';
            }
            $trLicStart = DateHelper::parse($trailer['license_start_date'] ?? null);
            $trLicEnd = DateHelper::parse($trailer['license_end_date'] ?? null);
            if (!$trLicStart || !$trLicEnd) {
                $errors['trailer_license_date'] = 'Yarim tirkama litsenziya sanalarini to\'liq kiriting.';
            } elseif ($trLicEnd < $trLicStart) {
                $errors['trailer_license_date'] = 'Yarim tirkama litsenziya tugash sanasi olingan sanadan oldin bo\'lishi mumkin emas.';
            }
        }

        // Bojxona tasdig'i (ikkala tur uchun ham)
        if (empty(trim($trailer['customs_number'] ?? ''))) {
            $errors['trailer_customs_number'] = 'Tirkama bojxona tasdiq raqamini kiriting.';
        }
        $trCustStart = DateHelper::parse($trailer['customs_start_date'] ?? null);
        $trCustEnd = DateHelper::parse($trailer['customs_end_date'] ?? null);
        if (!$trCustEnd) {
            $errors['trailer_customs_date'] = 'Tirkama bojxona tasdig\'i tugash sanasini to\'g\'ri kiriting (kun-oy-yil).';
        } elseif (!$trCustStart && trim((string)($trailer['customs_start_date'] ?? '')) !== '') {
            $errors['trailer_customs_date'] = 'Bojxona tasdig\'i olingan sanasi noto\'g\'ri (kun-oy-yil).';
        } elseif ($trCustStart && $trCustEnd < $trCustStart) {
            $errors['trailer_customs_date'] = 'Bojxona tugash sanasi olingan sanadan oldin bo\'lishi mumkin emas.';
        }

        // Og'irlik va sig'im (ikkala tur uchun ham)
        $trailer['max_weight'] = str_replace(',', '.', (string)($trailer['max_weight'] ?? ''));
        $trailer['max_volume'] = str_replace(',', '.', (string)($trailer['max_volume'] ?? ''));
        $weight = (float)$trailer['max_weight'];
        $volume = (float)$trailer['max_volume'];
        if ($weight <= 0) {
            $errors['trailer_max_weight'] = 'Maksimal yuk og\'irligi 0 dan katta bo\'lishi kerak.';
        }
        if ($volume <= 0) {
            $errors['trailer_max_volume'] = 'Maksimal yuk sig\'imi 0 dan katta bo\'lishi kerak.';
        }

        return $errors;
    }

    private function validateVehicleData(array &$data, ?int $excludeId = null): array
    {
        $errors = [];
        $type = trim($data['type'] ?? '');
        if (!in_array($type, Vehicle::getTypes())) {
            $errors['type'] = 'Noto\'g\'ri transport vositasi turi tanlandi.';
            return $errors;
        }

        $isTractor = ($type === Vehicle::TYPE_TRACTOR);

        $rawPlate = $data['plate_number'] ?? '';
        $data['plate_number'] = $this->formatPlateNumber($rawPlate, $type);
        $plateNumber = $data['plate_number'];

        $rawSerial = $data['serial_number'] ?? '';
        $data['serial_number'] = $this->formatSerialNumber($rawSerial);
        $serialNumber = $data['serial_number'];

        $data['model'] = preg_replace('/\s+/', ' ', trim($data['model'] ?? ''));
        $data['passport_issuer'] = preg_replace('/\s+/', ' ', trim($data['passport_issuer'] ?? ''));

        $rawLicense = $data['license_number'] ?? '';
        $data['license_number'] = $this->formatLicenseNumber($rawLicense);
        $licenseNumber = $data['license_number'];

        if (!$isTractor) {
            $data['customs_number'] = preg_replace('/\s+/', ' ', trim($data['customs_number'] ?? ''));
        }

        if (empty($plateNumber)) {
            $errors['plate_number'] = 'Mashina raqamini kiritish majburiy.';
        } else {
            $truckPlate = preg_match('/^\d{2}\s\d{3}\s[A-Z]{3}$/', $plateNumber) || preg_match('/^\d{2}\s[A-Z]\s\d{3}\s[A-Z]{2}$/', $plateNumber);
            $trailerPlate = (bool)preg_match('/^\d{2}\s\d{4}\s[A-Z]{2}$/', $plateNumber);

            if ($isTractor && !$truckPlate) {
                $errors['plate_number'] = 'Mashina raqami noto\'g\'ri formatda. Masalan: 40 444 JBA yoki 40 L 957 OB';
            } elseif (!$isTractor && !$trailerPlate && !($type === Vehicle::TYPE_TRAILER && $truckPlate)) {
                // Tirkama yuk qismi o'zida bo'lgan mashina bo'lishi mumkin, unda raqam mashinaniki
                $errors['plate_number'] = 'Tirkama raqami noto\'g\'ri formatda. Masalan: 40 5530 BA';
            }

            if (empty($errors['plate_number']) && Vehicle::findByPlateNumber($plateNumber, $excludeId, $type)) {
                $errors['plate_number'] = 'Ushbu mashina raqami allaqachon ro\'yxatdan o\'tgan!';
            }
        }

        if (empty($serialNumber)) {
            $errors['serial_number'] = 'Transport seriya raqamini kiritish majburiy.';
        } elseif (strlen($serialNumber) < 8 || !preg_match('/^[A-Z0-9]+$/', $serialNumber)) {
            $errors['serial_number'] = 'Transport seriya raqami noto\'g\'ri formatda (kamida 8 ta harf va raqam).';
        }

        if (empty($data['passport_issuer'])) {
            $errors['passport_issuer'] = 'Texpasport bergan organni kiritish majburiy.';
        }

        if (!DateHelper::parse($data['passport_date'] ?? null)) {
            $errors['passport_date'] = 'Texpasport sanasi noto\'g\'ri formatda (kun-oy-yil).';
        }

        if (empty($data['model'])) {
            $errors['model'] = 'Mashina rusumini kiritish majburiy.';
        }

        if (empty($licenseNumber)) {
            $errors['license_number'] = 'Litsenziya raqamini kiritish majburiy.';
        }

        $licStart = DateHelper::parse($data['license_start_date'] ?? null);
        $licEnd = DateHelper::parse($data['license_end_date'] ?? null);

        if (!$licStart || !$licEnd) {
            $errors['license_date'] = 'Litsenziya sanalarini to\'g\'ri kiriting.';
        } elseif ($licEnd < $licStart) {
            $errors['license_date'] = 'Litsenziya tugash sanasi olingan sanadan oldin bo\'la olmaydi.';
        }

        if (!$isTractor) {
            if (empty($data['customs_number'])) {
                $errors['customs_number'] = 'Bojxona tasdiq raqamini kiritish majburiy.';
            }

            $custStart = DateHelper::parse($data['customs_start_date'] ?? null);
            $custEnd = DateHelper::parse($data['customs_end_date'] ?? null);

            if (!$custEnd) {
                $errors['customs_date'] = 'Bojxona tasdig\'i tugash sanasini to\'g\'ri kiriting (kun-oy-yil).';
            } elseif (!$custStart && trim((string)($data['customs_start_date'] ?? '')) !== '') {
                $errors['customs_date'] = 'Bojxona tasdig\'i olingan sanasi noto\'g\'ri (kun-oy-yil).';
            } elseif ($custStart && $custEnd < $custStart) {
                $errors['customs_date'] = 'Bojxona tugash sanasi olingan sanadan oldin bo\'la olmaydi.';
            }

            $data['max_weight'] = str_replace(',', '.', (string)($data['max_weight'] ?? ''));
            $data['max_volume'] = str_replace(',', '.', (string)($data['max_volume'] ?? ''));

            $weight = (float)$data['max_weight'];
            if ($weight <= 0) {
                $errors['max_weight'] = 'Maksimal yuk og\'irligi musbat son bo\'lishi kerak.';
            }

            $volume = (float)$data['max_volume'];
            if ($volume <= 0) {
                $errors['max_volume'] = 'Maksimal yuk sig\'imi musbat son bo\'lishi kerak.';
            }
        }

        return $errors;
    }
}
