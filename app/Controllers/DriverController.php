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
use DateTime;

class DriverController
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
        $total = Driver::count($companyIdFilter, $search ?: null);
        $drivers = Driver::all($companyIdFilter, $search ?: null, $perPage, $offset);

        View::render('drivers/index', [
            'title' => $company ? "Haydovchilar: {$company['name']}" : 'Barcha haydovchilar ro\'yxati',
            'company' => $company,
            'drivers' => $drivers,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'search' => $search
        ]);
    }

    public function create(Request $request): void
    {
        $selectedCompanyId = $request->session('selected_company_id');
        $selectedCompany = $selectedCompanyId ? Company::find((int)$selectedCompanyId) : null;
        
        $companies = Company::all();
        $coupledPairs = Vehicle::getCoupledPairs();
        $oldInput = $request->pullSession('old_driver_input', []);

        View::render('drivers/create', [
            'title' => 'Yangi haydovchi qo\'shish',
            'selectedCompany' => $selectedCompany,
            'companies' => $companies,
            'coupledPairs' => $coupledPairs,
            'oldInput' => $oldInput
        ]);
    }

    public function store(Request $request): void
    {
        $data = $request->all();
        [$driverData, $errors] = $this->validateDriverData($data);

        if (!empty($errors)) {
            $request->setSession('old_driver_input', $data);
            $request->setFlash('error', implode('<br>', $errors));
            Response::back('/drivers');
        }

        $driverId = Driver::create($driverData);
        $request->removeSession('old_driver_input');
        $request->setFlash('success', "Haydovchi \"{$driverData['full_name']}\" muvaffaqiyatli saqlandi. Endi unga shartnoma tuzishingiz mumkin.");

        Response::redirect(!empty($data['make_contract']) ? "/contracts/create?driver={$driverId}" : '/drivers');
    }

    public function show(Request $request, string $id): void
    {
        $driver = Driver::find((int)$id);
        if (!$driver) {
            Response::json(['success' => false, 'error' => 'Haydovchi topilmadi!'], 404);
        }

        Response::json([
            'success' => true,
            'driver' => $driver
        ]);
    }

    public function edit(Request $request, string $id): void
    {
        $driver = Driver::find((int)$id);
        if (!$driver) {
            $request->setFlash('error', 'Haydovchi topilmadi.');
            Response::redirect('/drivers');
        }

        $values = $request->pullSession("old_driver_edit_{$driver['id']}");
        if (!$values) {
            $values = $driver;
            $values['passport_date'] = DateHelper::display($driver['passport_date']);
            $values['birth_date'] = DateHelper::display($driver['birth_date']);
            $values['coupled_pair_id'] = $driver['tractor_id'];
            if (!$driver['tractor_id']) {
                foreach (['tractor_model', 'tractor_plate', 'trailer_model', 'trailer_plate'] as $field) {
                    $values["new_{$field}"] = $driver[$field];
                }
            }
            $values['vehicle_mode'] = match (true) {
                !empty($driver['tractor_id']) => 'existing',
                !empty($driver['tractor_plate']) || !empty($driver['trailer_plate']) => 'new',
                default => 'none',
            };
        }

        $companyOptions = ['' => 'Kompaniyasiz (mustaqil)'] + array_column(Company::all(), 'name', 'id');
        $pairOptions = ['' => 'Tanlang'];
        foreach (Vehicle::getCoupledPairs() as $pair) {
            $pairOptions[$pair['tractor_id']] = "{$pair['tractor_plate']} ({$pair['tractor_model']}) + {$pair['trailer_plate']} ({$pair['trailer_model']}), {$pair['company_name']}";
        }
        // Juftligi uzilgan bo'lsa ham, hozir biriktirilgan mashina ro'yxatda qoladi
        if ($driver['tractor_id'] && !isset($pairOptions[$driver['tractor_id']])) {
            $pairOptions[$driver['tractor_id']] = "{$driver['tractor_plate']} ({$driver['tractor_model']})";
        }

        View::render('drivers/edit', [
            'title' => 'Haydovchini tahrirlash',
            'driver' => $driver,
            'values' => $values,
            'companyOptions' => $companyOptions,
            'pairOptions' => $pairOptions,
            'backUrl' => Response::internalPath((string)$request->get('return'), '/drivers')
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $driver = Driver::find((int)$id);
        if (!$driver) {
            $request->setFlash('error', 'Haydovchi topilmadi.');
            Response::redirect('/drivers');
        }

        $data = $request->all();
        [$driverData, $errors] = $this->validateDriverData($data);

        if ((int)$driver['company_id'] !== (int)$driverData['company_id'] && Asmap::countByDriver((int)$driver['id']) > 0) {
            $errors['company_id'] = 'Haydovchi ASMAP birligiga biriktirilgan, kompaniyasini o\'zgartirish uchun avval uni birlikdan chiqaring.';
        }

        if (!empty($errors)) {
            $request->setSession("old_driver_edit_{$driver['id']}", $data);
            $request->setFlash('error', implode('<br>', $errors));
            Response::back("/drivers/{$driver['id']}/edit");
        }

        Driver::update((int)$driver['id'], $driverData);
        $request->setFlash('success', "Haydovchi \"{$driverData['full_name']}\" ma'lumotlari yangilandi.");
        Response::redirect(Response::internalPath((string)$request->input('redirect'), '/drivers'));
    }

    public function delete(Request $request, string $id): void
    {
        $driver = Driver::find((int)$id);
        if ($driver) {
            $usedCount = Asmap::countByDriver((int)$id);
            if ($usedCount > 0) {
                $request->setFlash('error', "Haydovchi \"{$driver['full_name']}\" o'chirilmadi: u {$usedCount} ta ASMAP birligiga biriktirilgan. Avval shu birliklarda haydovchini almashtiring yoki birlikni o'chiring.");
                Response::redirect('/drivers');
            }
            Driver::delete((int)$id);
            $request->setFlash('success', "Haydovchi \"{$driver['full_name']}\" o'chirildi.");
        } else {
            $request->setFlash('error', 'Haydovchi topilmadi.');
        }

        Response::redirect('/drivers');
    }

    /**
     * Yaratish va tahrirlash uchun umumiy tekshiruv.
     * @return array{0: array, 1: array} [tayyor ma'lumot, xatolar]
     */
    private function validateDriverData(array $data): array
    {
        $errors = [];

        // 1. Shaxsiy ma'lumotlar validatsiyasi
        $fullName = trim((string)($data['full_name'] ?? ''));
        if (empty($fullName) || mb_strlen($fullName) < 3) {
            $errors['full_name'] = 'Haydovchining to\'liq F.I.SH sini kiriting (kamida 3 ta harf).';
        }

        $shortName = trim((string)($data['short_name'] ?? ''));
        if (empty($shortName)) {
            $shortName = Driver::formatShortName($fullName);
        }

        // Pasport seriya va raqam
        $passportSeries = strtoupper(trim(preg_replace('/\s+/', ' ', (string)($data['passport_series'] ?? ''))));
        if (empty($passportSeries)) {
            $errors['passport_series'] = 'Pasport seriya va raqamini kiritish majburiy.';
        } elseif (!preg_match('/^[A-Z]{2}\s?\d{7}$/i', $passportSeries)) {
            $errors['passport_series'] = 'Pasport formati noto\'g\'ri (masalan: AA 1234567 yoki AB1234567).';
        } else {
            $cleanP = preg_replace('/[^A-Za-z0-9]/', '', $passportSeries);
            $passportSeries = substr($cleanP, 0, 2) . ' ' . substr($cleanP, 2);
        }

        $passportDate = DateHelper::parse($data['passport_date'] ?? null);
        if (!$passportDate) {
            $errors['passport_date'] = 'Pasport berilgan sanani to\'g\'ri kiriting (dd-mm-yyyy).';
        }

        $passportIssuer = trim((string)($data['passport_issuer'] ?? ''));
        if (empty($passportIssuer)) {
            $errors['passport_issuer'] = 'Pasport bergan organni kiritish majburiy.';
        }

        $region = trim((string)($data['region'] ?? ''));
        if (empty($region)) {
            $errors['region'] = 'Yashash viloyatini tanlash majburiy.';
        }

        $district = trim((string)($data['district'] ?? ''));
        if (empty($district)) {
            $errors['district'] = 'Tuman yoki shaharni kiritish majburiy.';
        }

        $address = trim((string)($data['address'] ?? ''));
        if (empty($address)) {
            $errors['address'] = 'Mahalla va ko\'cha manzilini kiritish majburiy.';
        }

        // Tug'ilgan sana va guvohnoma ixtiyoriy, ECTP blankida kerak bo'ladi
        $birthDate = DateHelper::parse($data['birth_date'] ?? null);
        if (trim((string)($data['birth_date'] ?? '')) !== '' && (!$birthDate || $birthDate > date('Y-m-d', strtotime('-16 years')))) {
            $errors['birth_date'] = 'Tug\'ilgan sanani to\'g\'ri kiriting (dd-mm-yyyy).';
        }

        // 2. Transport vositalari mantiqi
        $vehicleMode = $data['vehicle_mode'] ?? null;
        $hasNoVehicle = $vehicleMode !== null ? $vehicleMode === 'none' : !empty($data['has_no_vehicle']);
        $newVehicleMode = $vehicleMode !== null ? $vehicleMode === 'new' : !empty($data['new_vehicle_mode']);

        $tractorModel = null;
        $tractorPlate = null;
        $tractorId = null;
        $trailerModel = null;
        $trailerPlate = null;
        $trailerId = null;

        if (!$hasNoVehicle) {
            if ($newVehicleMode) {
                // Yangi kiritilayotgan mashinalar
                $tractorModel = trim((string)($data['new_tractor_model'] ?? ''));
                $tractorPlate = strtoupper(trim(preg_replace('/\s+/', ' ', (string)($data['new_tractor_plate'] ?? ''))));
                
                $trailerModel = trim((string)($data['new_trailer_model'] ?? ''));
                $trailerPlate = strtoupper(trim(preg_replace('/\s+/', ' ', (string)($data['new_trailer_plate'] ?? ''))));

                if (empty($tractorPlate) && empty($trailerPlate)) {
                    $errors['vehicle'] = 'Tortuvchi yoki tirkama raqamlaridan kamida bittasini kiriting yoki "Mashina yo\'q"ni belgilang.';
                }
            } else {
                // Bog'langan avtopoezd juftligini biriktirish
                $pairTractorId = (int)($data['coupled_pair_id'] ?? 0);
                if ($pairTractorId > 0) {
                    $tractor = Vehicle::find($pairTractorId);
                    if ($tractor) {
                        $tractorId = $tractor['id'];
                        $tractorModel = $tractor['model'];
                        $tractorPlate = $tractor['plate_number'];

                        if (!empty($tractor['paired_vehicle_id'])) {
                            $trailer = Vehicle::find((int)$tractor['paired_vehicle_id']);
                            if ($trailer) {
                                $trailerId = $trailer['id'];
                                $trailerModel = $trailer['model'];
                                $trailerPlate = $trailer['plate_number'];
                            }
                        }
                    }
                }

                if (!$tractorId && !$trailerId) {
                    $errors['vehicle'] = 'Iltimos, mavjud avtopoezdni tanlang yoki "Mashina yo\'q"ni belgilang.';
                }
            }
        }

        // Kompaniya ixtiyoriy: bo'sh qoldirilsa haydovchi mustaqil saqlanadi
        $companyId = (int)($data['company_id'] ?? 0) ?: null;
        if ($companyId && !Company::find($companyId)) {
            $errors['company_id'] = 'Tanlangan kompaniya topilmadi.';
        }

        return [[
            'company_id' => $companyId,
            'full_name' => $fullName,
            'short_name' => $shortName,
            'passport_series' => $passportSeries,
            'passport_date' => $passportDate,
            'passport_issuer' => $passportIssuer,
            'region' => $region,
            'district' => $district,
            'address' => $address,
            'has_no_vehicle' => $hasNoVehicle ? 1 : 0,
            'tractor_model' => $tractorModel,
            'tractor_plate' => $tractorPlate,
            'tractor_id' => $tractorId,
            'trailer_model' => $trailerModel,
            'trailer_plate' => $trailerPlate,
            'trailer_id' => $trailerId,
            'birth_date' => $birthDate,
            'license_number' => trim((string)($data['license_number'] ?? '')) ?: null,
        ], $errors];
    }
}
