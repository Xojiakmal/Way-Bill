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
use App\Models\Waybill;

class WaybillController
{
    public function index(Request $request): void
    {
        $companyId = (int)$request->session('selected_company_id');
        $company = $companyId ? Company::find($companyId) : null;
        $companyFilter = $company ? (int)$company['id'] : null;

        $status = (string)$request->get('status', '');
        $status = isset(Waybill::STATUSES[$status]) ? $status : '';
        $search = trim((string)$request->get('search', ''));
        $page = max(1, (int)$request->get('page', 1));
        $perPage = 20;

        View::render('waybills/index', [
            'title' => 'Yo\'l varaqalari',
            'company' => $company,
            'waybills' => Waybill::all($companyFilter, $status ?: null, $search ?: null, $perPage, ($page - 1) * $perPage),
            'total' => Waybill::count($companyFilter, $status ?: null, $search ?: null),
            'status' => $status,
            'search' => $search,
            'page' => $page,
            'perPage' => $perPage
        ]);
    }

    public function create(Request $request): void
    {
        if (!Company::all()) {
            $request->setFlash('error', 'Yo\'l varaqasi uchun avval kompaniya qo\'shing.');
            Response::redirect('/companies');
        }

        $values = $request->pullSession('old_waybill_new') ?? [
            'company_id' => $request->session('selected_company_id') ?: Company::all()[0]['id'],
            'trip_type' => 'domestic',
            'issue_date' => date('d-m-Y'),
            'valid_from' => date('d-m-Y'),
            'valid_to' => date('d-m-Y'),
        ];
        $this->renderForm(null, $values);
    }

    public function edit(Request $request, string $id): void
    {
        $waybill = $this->findOrRedirect($request, $id, ['draft'], 'Faqat qoralama tahrirlanadi.');
        $values = $request->pullSession("old_waybill_{$waybill['id']}");
        if (!$values) {
            $values = $waybill;
            foreach (['issue_date', 'valid_from', 'valid_to'] as $field) {
                $values[$field] = DateHelper::display($waybill[$field]);
            }
        }
        $this->renderForm($waybill, $values);
    }

    private function renderForm(?array $waybill, array $values): void
    {
        View::render('waybills/form', [
            'title' => $waybill ? "Yo'l varaqasi {$waybill['number']}" : 'Yangi yo\'l varaqasi',
            'waybill' => $waybill,
            'values' => $values,
            'companyOptions' => array_column(Company::all(), 'name', 'id'),
            'formOptions' => Waybill::formOptions(),
            'lastReadings' => Waybill::lastReadings()
        ]);
    }

    public function store(Request $request): void
    {
        $input = $request->all();
        [$data, $errors] = $this->validateWaybill($input);
        if ($errors) {
            $request->setSession('old_waybill_new', $input);
            $request->setFlash('error', implode('<br>', $errors));
            Response::redirect('/waybills/create');
        }

        $created = Waybill::create($data + ['status' => 'draft']);
        $request->setFlash('success', "Yo'l varaqasi {$created['number']} qoralama sifatida saqlandi. Tekshirib, haydovchiga bering.");
        Response::redirect("/waybills/{$created['id']}");
    }

    public function update(Request $request, string $id): void
    {
        $waybill = $this->findOrRedirect($request, $id, ['draft'], 'Faqat qoralama tahrirlanadi.');
        $input = $request->all();
        [$data, $errors] = $this->validateWaybill($input);
        if ($errors) {
            $request->setSession("old_waybill_{$waybill['id']}", $input);
            $request->setFlash('error', implode('<br>', $errors));
            Response::redirect("/waybills/{$waybill['id']}/edit");
        }

        $this->save($request, $waybill, $data, 'Qoralama yangilandi.');
    }

    public function show(Request $request, string $id): void
    {
        $waybill = $this->findOrRedirect($request, $id);
        View::render('waybills/show', [
            'title' => "Yo'l varaqasi {$waybill['number']}",
            'waybill' => $waybill,
            'warnings' => $waybill['status'] === 'draft' ? $this->expiryWarnings($waybill) : [],
            'old' => $request->pullSession("old_waybill_close_{$waybill['id']}") ?? []
        ]);
    }

    public function print(Request $request, string $id): void
    {
        View::render('waybills/print', ['waybill' => $this->findOrRedirect($request, $id)], '');
    }

    /** Qoralamani haydovchiga berish */
    public function issue(Request $request, string $id): void
    {
        $waybill = $this->findOrRedirect($request, $id, ['draft'], 'Bu varaqa allaqachon berilgan yoki yopilgan.');

        // Ma'lumotlar qoralamadan keyin o'zgargan bo'lishi mumkin: qayta tekshirib, yangi nusxa olinadi
        [$data, $errors] = $this->validateWaybill($waybill);
        if ($data['odometer_start'] === null) {
            $errors['odometer_start'] = 'Berishdan oldin chiqishdagi spidometrni kiriting.';
        }
        if ($data['fuel_start'] === null) {
            $errors['fuel_start'] = 'Berishdan oldin chiqishdagi yoqilg\'i qoldig\'ini kiriting (bo\'sh bak bo\'lsa 0).';
        }
        if ($errors) {
            $request->setFlash('error', implode('<br>', $errors));
            Response::redirect("/waybills/{$waybill['id']}");
        }

        $warnings = $this->expiryWarnings($data);
        if ($warnings && $request->post('confirm_expired') !== '1') {
            $request->setFlash('error', 'Hujjat muddati bilan muammo bor. Varaqani berish uchun tasdiq belgisini qo\'ying.');
            Response::redirect("/waybills/{$waybill['id']}");
        }

        $data['status'] = 'issued';
        $data['issued_at'] = date('Y-m-d H:i');
        $data['expiry_warnings'] = $warnings ? implode("\n", $warnings) : null;
        $this->save($request, $waybill, $data, "Yo'l varaqasi {$waybill['number']} berildi.");
    }

    /** Reysdan qaytgach yopish */
    public function close(Request $request, string $id): void
    {
        $waybill = $this->findOrRedirect($request, $id, ['issued'], 'Faqat berilgan varaqa yopiladi.');
        $input = $request->all();
        $errors = [];

        $data = [
            'actual_departure' => DateHelper::parseDateTime($input['actual_departure'] ?? null),
            'actual_return' => DateHelper::parseDateTime($input['actual_return'] ?? null),
            'odometer_end' => $this->number($input, 'odometer_end', 'Qaytishdagi spidometr', $errors),
            'fuel_issued' => $this->number($input, 'fuel_issued', 'Berilgan yoqilg\'i', $errors) ?? 0,
            'fuel_end' => $this->number($input, 'fuel_end', 'Qaytishdagi yoqilg\'i', $errors),
        ];

        if (!$data['actual_departure'] || !$data['actual_return']) {
            $errors['time'] = 'Haqiqiy chiqish va qaytish vaqtini kiriting.';
        } elseif ($data['actual_return'] <= $data['actual_departure']) {
            $errors['time'] = 'Qaytish vaqti chiqish vaqtidan keyin bo\'lishi kerak.';
        }
        if ($data['odometer_end'] === null) {
            $errors['odometer_end'] ??= 'Qaytishdagi spidometrni kiriting.';
        } elseif ($data['odometer_end'] < (float)$waybill['odometer_start']) {
            $errors['odometer_end'] = "Qaytishdagi spidometr chiqishdagidan ({$waybill['odometer_start']} km) kam bo'la olmaydi.";
        }
        if ($data['fuel_end'] === null) {
            $errors['fuel_end'] ??= 'Qaytishdagi yoqilg\'i qoldig\'ini kiriting.';
        } elseif ($data['fuel_end'] > (float)$waybill['fuel_start'] + $data['fuel_issued']) {
            $errors['fuel_end'] = 'Qaytishdagi yoqilg\'i chiqishdagi qoldiq va berilgan yoqilg\'i yig\'indisidan ko\'p bo\'la olmaydi.';
        }

        if ($errors) {
            $request->setSession("old_waybill_close_{$waybill['id']}", $input);
            $request->setFlash('error', implode('<br>', $errors));
            Response::redirect("/waybills/{$waybill['id']}");
        }

        $data['status'] = 'closed';
        $data['closed_at'] = date('Y-m-d H:i');
        $this->save($request, $waybill, $data, "Yo'l varaqasi {$waybill['number']} yopildi.");
    }

    public function cancel(Request $request, string $id): void
    {
        $waybill = $this->findOrRedirect($request, $id, ['issued'], 'Faqat berilgan varaqa bekor qilinadi. Qoralamani o\'chirish mumkin.');
        $reason = trim((string)$request->post('cancel_reason', ''));
        if ($reason === '') {
            $request->setFlash('error', 'Bekor qilish sababini yozing.');
            Response::redirect("/waybills/{$waybill['id']}");
        }
        $this->save($request, $waybill, ['status' => 'cancelled', 'cancel_reason' => $reason], "Yo'l varaqasi {$waybill['number']} bekor qilindi.");
    }

    public function delete(Request $request, string $id): void
    {
        $waybill = $this->findOrRedirect($request, $id, ['draft'], 'Faqat qoralama o\'chiriladi. Berilgan varaqani bekor qiling.');
        if (Waybill::deleteDraft((int)$waybill['id'])) {
            $request->setFlash('success', "Qoralama {$waybill['number']} o'chirildi.");
        }
        Response::redirect('/waybills');
    }

    private function save(Request $request, array $waybill, array $data, string $message): void
    {
        if (Waybill::update($waybill, $data)) {
            $request->setFlash('success', $message);
        } else {
            $request->setFlash('error', 'Varaqa holati shu orada o\'zgargan, amal bajarilmadi.');
        }
        Response::redirect("/waybills/{$waybill['id']}");
    }

    private function findOrRedirect(Request $request, string $id, ?array $allowedStatuses = null, string $statusError = ''): array
    {
        $waybill = Waybill::find((int)$id);
        if (!$waybill) {
            $request->setFlash('error', 'Yo\'l varaqasi topilmadi.');
            Response::redirect('/waybills');
        }
        if ($allowedStatuses && !in_array($waybill['status'], $allowedStatuses, true)) {
            $request->setFlash('error', $statusError);
            Response::redirect("/waybills/{$waybill['id']}");
        }
        return $waybill;
    }

    /** Bo'sh qiymat uchun null, noto'g'ri yoki manfiy son uchun xato */
    private function number(array $input, string $key, string $label, array &$errors): ?float
    {
        $raw = str_replace([' ', ','], ['', '.'], trim((string)($input[$key] ?? '')));
        if ($raw === '') {
            return null;
        }
        if (!is_numeric($raw) || (float)$raw < 0) {
            $errors[$key] = "{$label}: musbat son kiriting.";
            return null;
        }
        return (float)$raw;
    }

    /**
     * Reys tugashidan oldin muddati tugaydigan hujjatlar. Bojxona tasdig'i faqat xalqaro tashuvda tekshiriladi.
     */
    private function expiryWarnings(array $data): array
    {
        $documents = [];
        foreach (['vehicle_id', 'trailer_id'] as $key) {
            $vehicle = !empty($data[$key]) ? Vehicle::find((int)$data[$key]) : null;
            if (!$vehicle) {
                continue;
            }
            $documents["{$vehicle['plate_number']} litsenziyasi"] = $vehicle['license_end_date'];
            if ($data['trip_type'] === 'international') {
                $documents["{$vehicle['plate_number']} bojxona tasdig'i"] = $vehicle['customs_end_date'];
            }
        }
        $unit = !empty($data['asmap_unit_id']) ? Asmap::find((int)$data['asmap_unit_id']) : null;
        if ($unit && !$unit['vehicle_is_balance']) {
            $documents["{$unit['vehicle_plate']} arenda shartnomasi"] = $unit['vehicle_lease_end_date'];
        }
        if ($unit && $unit['trailer_id'] && !$unit['trailer_is_balance']) {
            $documents["{$unit['trailer_plate']} arenda shartnomasi"] = $unit['trailer_lease_end_date'];
        }

        $warnings = [];
        foreach ($documents as $name => $endDate) {
            if ($endDate && $endDate < $data['valid_to']) {
                $verb = $endDate < date('Y-m-d') ? 'tugagan' : 'tugaydi';
                $warnings[] = "{$name} muddati " . DateHelper::display($endDate) . " da {$verb}";
            }
        }
        return $warnings;
    }

    /**
     * Formadagi (yoki bazadagi qoralama) qiymatlarni tekshiradi va haydovchi, mashina, kompaniya nusxasini qo'shadi.
     * @return array{0: array, 1: array} [saqlashga tayyor ma'lumot, xatolar]
     */
    private function validateWaybill(array $input): array
    {
        $errors = [];
        $text = fn(string $key) => trim((string)($input[$key] ?? '')) ?: null;

        $data = ['trip_type' => isset(Waybill::TRIP_TYPES[$input['trip_type'] ?? '']) ? $input['trip_type'] : 'domestic'];
        foreach (['issue_date' => 'Varaqa sanasi', 'valid_from' => 'Amal boshlanishi', 'valid_to' => 'Amal tugashi'] as $key => $label) {
            $data[$key] = DateHelper::parse($input[$key] ?? null);
            if (!$data[$key]) {
                $errors[$key] = "{$label} noto'g'ri (kun-oy-yil).";
            }
        }
        if ($data['valid_from'] && $data['valid_to'] && $data['valid_to'] < $data['valid_from']) {
            $errors['valid_to'] = 'Amal tugashi boshlanishidan oldin bo\'la olmaydi.';
        }

        // Kompaniya, haydovchi va transport
        $company = Company::find((int)($input['company_id'] ?? 0));
        $driver = Driver::find((int)($input['driver_id'] ?? 0));
        $vehicle = Vehicle::find((int)($input['vehicle_id'] ?? 0));
        $trailerId = (int)($input['trailer_id'] ?? 0);
        $trailer = $trailerId ? Vehicle::find($trailerId) : null;
        $unitId = (int)($input['asmap_unit_id'] ?? 0);
        $unit = $unitId ? Asmap::find($unitId) : null;

        if (!$company) {
            $errors['company_id'] = 'Kompaniyani tanlang.';
        }
        if (!$driver) {
            $errors['driver_id'] = 'Haydovchini tanlang.';
        } elseif ($company && $driver['company_id'] && (int)$driver['company_id'] !== (int)$company['id']) {
            $errors['driver_id'] = 'Haydovchi boshqa kompaniyaga tegishli.';
        }
        if (!$vehicle) {
            $errors['vehicle_id'] = 'Mashinani tanlang.';
        } elseif ($vehicle['type'] === Vehicle::TYPE_SEMI_TRAILER) {
            $errors['vehicle_id'] = 'Yarim tirkama asosiy mashina bo\'la olmaydi.';
        } elseif ($company && (int)$vehicle['company_id'] !== (int)$company['id']) {
            $errors['vehicle_id'] = 'Mashina boshqa kompaniyaga tegishli.';
        }
        if ($trailerId && !$trailer) {
            $errors['trailer_id'] = 'Tanlangan tirkama topilmadi.';
        } elseif ($trailer) {
            if ($trailer['type'] === Vehicle::TYPE_TRACTOR || $trailerId === (int)($vehicle['id'] ?? 0)) {
                $errors['trailer_id'] = 'Tirkama sifatida boshqa tirkama yoki yarim tirkamani tanlang.';
            } elseif ($company && (int)$trailer['company_id'] !== (int)$company['id']) {
                $errors['trailer_id'] = 'Tirkama boshqa kompaniyaga tegishli.';
            }
        }
        // Birlikdagi haydovchi yoki mashina almashtirilgan bo'lsa, varaqa bu birlikka bog'lanmaydi
        if ($unit && ((int)$unit['driver_id'] !== (int)($driver['id'] ?? 0)
            || (int)$unit['vehicle_id'] !== (int)($vehicle['id'] ?? 0)
            || (int)$unit['trailer_id'] !== $trailerId)) {
            $unit = null;
        }

        $data += [
            'company_id' => $company['id'] ?? null,
            'asmap_unit_id' => $unit['id'] ?? null,
            'driver_id' => $driver['id'] ?? null,
            'vehicle_id' => $vehicle['id'] ?? null,
            'trailer_id' => $trailer['id'] ?? null,
            'company_name' => $company['name'] ?? null,
            'company_inn' => $company['inn'] ?? null,
            'company_phone' => $company['phone'] ?? null,
            'asmap_number' => $unit['asmap_number'] ?? null,
            'driver_name' => $driver['full_name'] ?? null,
            'driver_short_name' => $driver['short_name'] ?? null,
            'vehicle_plate' => $vehicle['plate_number'] ?? null,
            'vehicle_model' => $vehicle['model'] ?? null,
            'vehicle_license' => $vehicle['license_number'] ?? null,
            'trailer_plate' => $trailer['plate_number'] ?? null,
            'trailer_model' => $trailer['model'] ?? null,
            'trailer_license' => $trailer['license_number'] ?? null,
        ];

        // Yo'nalish va yuk
        foreach (['route_from', 'route_to', 'customer', 'cargo_name', 'cmr_number', 'notes'] as $key) {
            $data[$key] = $text($key);
        }
        if (!$data['route_from'] || !$data['route_to']) {
            $errors['route'] = 'Yo\'nalishni kiriting (qayerdan va qayerga).';
        }
        $data['cargo_weight'] = $this->number($input, 'cargo_weight', 'Yuk og\'irligi', $errors);
        $data['planned_distance'] = $this->number($input, 'planned_distance', 'Masofa', $errors);
        $data['odometer_start'] = $this->number($input, 'odometer_start', 'Chiqishdagi spidometr', $errors);
        $data['fuel_start'] = $this->number($input, 'fuel_start', 'Yoqilg\'i qoldig\'i', $errors);
        $data['fuel_issued'] = $this->number($input, 'fuel_issued', 'Berilgan yoqilg\'i', $errors);

        // Sig'im tirkamada, yuk qismi o'zida bo'lgan mashinada esa uning Tirkama yozuvida turadi
        $capacity = (float)($trailer['max_weight'] ?? $vehicle['max_weight'] ?? 0);
        if (!$capacity && $vehicle && Vehicle::isBuiltInPair($vehicle)) {
            $capacity = (float)(Vehicle::find((int)$vehicle['paired_vehicle_id'])['max_weight'] ?? 0);
        }
        if ($capacity > 0 && $data['cargo_weight'] > $capacity) {
            $errors['cargo_weight'] = "Yuk og'irligi ({$data['cargo_weight']} t) ruxsat etilganidan ({$capacity} t) ko'p.";
        }

        // Reja vaqti
        foreach (['planned_departure' => 'Reja bo\'yicha chiqish', 'planned_return' => 'Reja bo\'yicha qaytish'] as $key => $label) {
            $data[$key] = DateHelper::parseDateTime($input[$key] ?? null);
            if (!$data[$key] && $text($key)) {
                $errors[$key] = "{$label} vaqti noto'g'ri.";
            }
        }
        if ($data['planned_departure'] && $data['planned_return'] && $data['planned_return'] <= $data['planned_departure']) {
            $errors['planned_return'] = 'Reja bo\'yicha qaytish chiqishdan keyin bo\'lishi kerak.';
        }

        return [$data, $errors];
    }
}
