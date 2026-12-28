<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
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
        
        $nextSeqNumber = Driver::getNextContractSeqNumber();
        $companies = Company::all();
        $coupledPairs = Vehicle::getCoupledPairs();
        $oldInput = $request->session('old_driver_input', []);

        View::render('drivers/create', [
            'title' => 'Yangi haydovchi qo\'shish',
            'selectedCompany' => $selectedCompany,
            'companies' => $companies,
            'coupledPairs' => $coupledPairs,
            'nextSeqNumber' => $nextSeqNumber,
            'oldInput' => $oldInput
        ]);
    }

    public function store(Request $request): void
    {
        $data = $request->all();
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

        $passportDate = $this->parseDate($data['passport_date'] ?? null);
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

        // Mehnat shartnomasi tartib raqami
        $seqNumber = (int)($data['contract_seq_number'] ?? 0);
        if ($seqNumber <= 0) {
            $seqNumber = Driver::getNextContractSeqNumber();
        }

        // 2. Transport vositalari mantiqi
        $hasNoVehicle = !empty($data['has_no_vehicle']);
        $newVehicleMode = !empty($data['new_vehicle_mode']);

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

        if (!empty($errors)) {
            $request->setSession('old_driver_input', $data);
            $request->setFlash('error', implode('<br>', $errors));
            Response::back();
        }

        // Kompaniya ID sini aniqlash
        $companyId = !empty($data['company_id']) ? (int)$data['company_id'] : (int)$request->session('selected_company_id', 0);
        if ($companyId <= 0) {
            $companyId = null;
        }

        $driverData = [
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
            'lease_contract_number' => trim((string)($data['lease_contract_number'] ?? '')) ?: null,
            'contract_seq_number' => $seqNumber,
        ];

        Driver::create($driverData);
        $request->removeSession('old_driver_input');
        $request->setFlash('success', "Haydovchi \"{$fullName}\" muvaffaqiyatli saqlandi! (Mehnat shartnomasi № {$seqNumber})");

        Response::redirect('/drivers');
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

    public function delete(Request $request, string $id): void
    {
        $driver = Driver::find((int)$id);
        if ($driver) {
            Driver::delete((int)$id);
            $request->setFlash('success', "Haydovchi \"{$driver['full_name']}\" o'chirildi.");
        } else {
            $request->setFlash('error', 'Haydovchi topilmadi.');
        }

        Response::redirect('/drivers');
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
            $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $year = $matches[3];
            return "{$year}-{$month}-{$day}";
        }

        $ts = strtotime($clean);
        return $ts ? date('Y-m-d', $ts) : null;
    }
}
