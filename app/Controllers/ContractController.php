<?php

namespace App\Controllers;

use App\Core\DateHelper;
use App\Core\Request;
use App\Core\Response;
use App\Core\Transliterator;
use App\Core\View;
use App\Models\Company;
use App\Models\Contract;
use App\Models\ContractDocument;
use App\Models\Driver;
use App\Models\Vehicle;

class ContractController
{
    private const DATE_FIELDS = ['contract_date', 'valid_until', 'passport_date', 'birth_date'];

    public function index(Request $request): void
    {
        // Filtr tanlanmagan bo'lsa, tizimda tanlangan kompaniya ishlatiladi
        $filters = [
            'company_id' => (int)$request->get('company', $request->session('selected_company_id') ?? 0),
            'driver_id' => (int)$request->get('driver', 0),
            'year' => (int)$request->get('year', 0),
            'status' => (string)$request->get('status', ''),
            'search' => trim((string)$request->get('search', '')),
        ];
        if (!isset(Contract::STATUSES[$filters['status']])) {
            $filters['status'] = '';
        }
        $page = max(1, (int)$request->get('page', 1));
        $perPage = 20;

        View::render('contracts/index', [
            'title' => 'Shartnomalar',
            'contracts' => Contract::all($filters, $perPage, ($page - 1) * $perPage),
            'total' => Contract::count($filters),
            'filters' => $filters,
            'filterDriver' => $filters['driver_id'] ? Driver::find($filters['driver_id']) : null,
            'companies' => Company::all(),
            'years' => Contract::years(),
            'page' => $page,
            'perPage' => $perPage
        ]);
    }

    /** ?driver=ID haydovchini tanlab ochadi, ?from=ID eski shartnomani uzaytiradi */
    public function create(Request $request): void
    {
        if (!Company::all()) {
            $request->setFlash('error', 'Shartnoma uchun avval kompaniya qo\'shing.');
            Response::redirect('/companies');
        }

        $previous = Contract::find((int)$request->get('from', 0));
        $values = $request->pullSession('old_contract_new');
        if (!$values) {
            $values = $previous ? $this->renewalValues($previous) : [
                'company_id' => $request->session('selected_company_id'),
                'driver_id' => (int)$request->get('driver', 0) ?: null,
                'autofill' => 1,
            ];
            $values += [
                'contract_date' => date('d-m-Y'),
                'valid_until' => date('31-12-Y'),
                'suffix' => '23', // LKO bazasidagi raqamlar shu qo'shimcha bilan yuritiladi
                'rent_amount' => Contract::DEFAULT_RENT,
            ];
        }
        $this->renderForm(null, $values, $previous);
    }

    /** Uzaytirish: rekvizitlar eski shartnomadan olinadi, raqam, sana va muddat yangi */
    private function renewalValues(array $previous): array
    {
        $values = $this->displayValues($previous);
        foreach (['number', 'labor_number', 'contract_date', 'valid_until', 'cancel_reason'] as $field) {
            unset($values[$field]);
        }
        return $values;
    }

    private function displayValues(array $contract): array
    {
        foreach (self::DATE_FIELDS as $field) {
            $contract[$field] = DateHelper::display($contract[$field]);
        }
        return $contract;
    }

    public function edit(Request $request, string $id): void
    {
        $contract = $this->findOrRedirect($request, $id, true);
        $values = $request->pullSession("old_contract_{$contract['id']}") ?: $this->displayValues($contract);
        $this->renderForm($contract, $values);
    }

    private function renderForm(?array $contract, array $values, ?array $previous = null): void
    {
        View::render('contracts/form', [
            'title' => $contract ? "Shartnoma № {$contract['full_number']}" : 'Yangi shartnoma',
            'contract' => $contract,
            'previous' => $previous,
            'values' => $values,
            'nextNumber' => $contract ? null : Contract::nextNumber(),
            'formOptions' => Contract::formOptions()
        ]);
    }

    public function store(Request $request): void
    {
        $input = $request->all();
        [$data, $number, $errors] = $this->validateContract($input);
        $created = $errors ? null : Contract::create($data, $number);
        if (!$errors && !$created) {
            $errors['number'] = "№ {$number}/{$data['suffix']} band. Boshqa raqam yozing yoki maydonni bo'sh qoldiring.";
        }
        if ($errors) {
            $request->setSession('old_contract_new', $input);
            $request->setFlash('error', implode('<br>', $errors));
            Response::back('/contracts/create');
        }

        $request->setFlash('success', "Shartnoma № {$created['number']}/{$data['suffix']} saqlandi.");
        Response::redirect("/contracts/{$created['id']}");
    }

    public function show(Request $request, string $id): void
    {
        $contract = $this->findOrRedirect($request, $id);
        $problems = [];
        foreach (array_keys(ContractDocument::TYPES) as $type) {
            foreach (array_keys(ContractDocument::LANGS) as $lang) {
                $problems[$type][$lang] = ContractDocument::problems($contract, $type, $lang);
            }
        }
        View::render('contracts/show', [
            'title' => "Shartnoma № {$contract['full_number']}",
            'contract' => $contract,
            'langs' => ContractDocument::langs($contract),
            'problems' => $problems,
            'workStarted' => Contract::firstDate($contract),
            'old' => $request->pullSession("old_print_{$contract['id']}") ?: []
        ]);
    }

    /** ?doc_attorney=1&lang_attorney=ru yoki hammasiga bitta: ?docs=attorney,labor&lang=en */
    public function print(Request $request, string $id): void
    {
        $contract = $this->findOrRedirect($request, $id);
        $listed = explode(',', (string)$request->get('docs', ''));
        $docs = array_values(array_filter(array_keys(ContractDocument::TYPES), fn($type) => $request->get("doc_{$type}") || in_array($type, $listed, true)));
        $langs = ContractDocument::langs($contract);
        foreach ($docs as $type) {
            $lang = $request->get("lang_{$type}") ?? $request->get('lang') ?? $langs[$type];
            $langs[$type] = isset(ContractDocument::LANGS[$lang]) ? $lang : 'ru';
        }

        $errors = $docs ? [] : ['Kamida bitta hujjatni tanlang.'];
        $attestation = null;
        if (in_array('attestation', $docs, true)) {
            [$attestation, $errors] = ContractDocument::attestation($contract, $request->all());
        }
        if ($errors) {
            $request->setSession("old_print_{$contract['id']}", ['selected' => $docs] + $request->all());
            $request->setFlash('error', implode('<br>', $errors));
            Response::redirect("/contracts/{$contract['id']}");
        }

        Contract::saveDocLangs((int)$contract['id'], $langs);
        $problems = [];
        foreach ($docs as $type) {
            $problems[$type] = ContractDocument::problems($contract, $type, $langs[$type]);
        }
        View::render('contracts/print', [
            'contract' => $contract,
            'docs' => array_intersect_key($langs, array_flip($docs)),
            'attestation' => $attestation,
            'problems' => $problems
        ], '');
    }

    public function update(Request $request, string $id): void
    {
        $contract = $this->findOrRedirect($request, $id, true);
        $input = $request->all();
        [$data, $number, $errors] = $this->validateContract($input, $contract);
        if (!$errors && !Contract::update($contract, $data, $number)) {
            $errors['number'] = 'Saqlanmadi: bu raqam band yoki shartnoma shu orada bekor qilingan.';
        }
        if ($errors) {
            $request->setSession("old_contract_{$contract['id']}", $input);
            $request->setFlash('error', implode('<br>', $errors));
            Response::redirect("/contracts/{$contract['id']}/edit");
        }

        $request->setFlash('success', 'Shartnoma yangilandi.');
        Response::redirect("/contracts/{$contract['id']}");
    }

    public function cancel(Request $request, string $id): void
    {
        $contract = $this->findOrRedirect($request, $id, true);
        $reason = trim((string)$request->input('cancel_reason', ''));
        if ($reason === '') {
            $request->setFlash('error', 'Bekor qilish sababini yozing.');
        } elseif (Contract::update($contract, ['status' => 'cancelled', 'cancel_reason' => $reason])) {
            $request->setFlash('success', "Shartnoma № {$contract['full_number']} bekor qilindi.");
        }
        Response::redirect("/contracts/{$contract['id']}");
    }

    private function findOrRedirect(Request $request, string $id, bool $onlyActive = false): array
    {
        $contract = Contract::find((int)$id);
        if (!$contract) {
            $request->setFlash('error', 'Shartnoma topilmadi.');
            Response::redirect('/contracts');
        }
        if ($onlyActive && $contract['status'] !== 'active') {
            $request->setFlash('error', 'Bekor qilingan shartnoma o\'zgartirilmaydi.');
            Response::redirect("/contracts/{$contract['id']}");
        }
        return $contract;
    }

    /** @return array{0: array, 1: int|null, 2: array} [tayyor ma'lumot, raqam, xatolar] */
    private function validateContract(array $input, ?array $contract = null): array
    {
        $text = fn(string $name) => trim(preg_replace('/\s+/u', ' ', (string)($input[$name] ?? ''))) ?: null;
        $errors = [];
        $data = [];

        foreach ([
            'company_name_ru', 'company_name_en', 'company_inn', 'company_address_ru', 'company_address_en', 'bank_account',
            'bank_name_ru', 'bank_name_en', 'mfo', 'company_phone', 'company_email', 'director_ru', 'director_en',
            'driver_name', 'driver_short_name', 'passport_issuer_ru', 'passport_issuer_en', 'driver_address_ru', 'driver_address_en',
            'license_number', 'tractor_model', 'tractor_plate', 'trailer_model', 'trailer_plate', 'place_ru', 'place_en',
        ] as $field) {
            $data[$field] = $text($field);
        }

        // Bitta tilda yozilgan bo'lsa, ikkinchisi o'zi to'ladi
        foreach (['company_address', 'bank_name', 'director', 'driver_address', 'place', 'company_name', 'passport_issuer'] as $field) {
            foreach (['ru' => 'en', 'en' => 'ru'] as $lang => $other) {
                $data["{$field}_{$lang}"] ??= match ($field) {
                    'company_name' => Transliterator::company($data["{$field}_{$other}"], $lang),
                    'passport_issuer' => Transliterator::issuer($data["{$field}_{$other}"], $lang),
                    default => $lang === 'ru' ? Transliterator::ru($data["{$field}_{$other}"]) : Transliterator::en($data["{$field}_{$other}"]),
                } ?: null;
            }
        }

        $data['company_id'] = (int)($input['company_id'] ?? 0) ?: null;
        if (!$data['company_id'] || !Company::find($data['company_id'])) {
            $errors['company_id'] = 'Kompaniyani tanlang.';
        } elseif (!$data['company_name_ru']) {
            $errors['company_name'] = 'Kompaniya nomini yozing.';
        }
        $data['driver_id'] = (int)($input['driver_id'] ?? 0) ?: null;
        if (!$data['driver_id'] || !Driver::find($data['driver_id'])) {
            $errors['driver_id'] = 'Haydovchini tanlang.';
        } elseif (!$data['driver_name']) {
            $errors['driver_name'] = 'Haydovchi ismini yozing.';
        }

        // Mashina ro'yxatdan tanlanmagan bo'lsa ham raqami matn sifatida saqlanadi
        foreach (['tractor', 'trailer'] as $kind) {
            $vehicleId = (int)($input["{$kind}_id"] ?? 0);
            $data["{$kind}_id"] = $vehicleId && Vehicle::find($vehicleId) ? $vehicleId : null;
            $data["{$kind}_plate"] = $data["{$kind}_plate"] ? mb_strtoupper($data["{$kind}_plate"]) : null;
        }

        foreach (self::DATE_FIELDS as $field) {
            $data[$field] = DateHelper::parse($input[$field] ?? null);
        }
        if (!$data['contract_date']) {
            $errors['contract_date'] = 'Shartnoma sanasini to\'g\'ri kiriting (dd-mm-yyyy).';
        }
        if (!$data['valid_until']) {
            $errors['valid_until'] = 'Amal qilish muddatini to\'g\'ri kiriting (dd-mm-yyyy).';
        } elseif ($data['contract_date'] && $data['valid_until'] < $data['contract_date']) {
            $errors['valid_until'] = 'Muddat shartnoma sanasidan oldin tugay olmaydi.';
        }
        foreach (['passport_date' => 'Pasport sanasi', 'birth_date' => 'Tug\'ilgan sana'] as $field => $label) {
            if ($text($field) && (!$data[$field] || $data[$field] > date('Y-m-d'))) {
                $errors[$field] = "{$label} noto'g'ri.";
            }
        }

        $passport = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$text('passport_number')));
        $data['passport_number'] = $passport === '' ? null : substr($passport, 0, 2) . ' ' . substr($passport, 2);
        if ($passport !== '' && !preg_match('/^[A-Z]{2}\d{7}$/', $passport)) {
            $errors['passport_number'] = 'Pasport formati noto\'g\'ri (masalan: AA 1234567).';
        }
        foreach (['company_inn' => ['/^\d{9}$/', 'STIR 9 ta'], 'bank_account' => ['/^\d{20}$/', 'Hisobraqam 20 ta'], 'mfo' => ['/^\d{5}$/', 'MFO 5 ta']] as $field => [$pattern, $label]) {
            if ($data[$field] && !preg_match($pattern, $data[$field])) {
                $errors[$field] = "{$label} raqamdan iborat bo'lishi kerak.";
            }
        }

        $data['suffix'] = (string)$text('suffix');
        if (!preg_match('/^[\p{L}\d-]{0,10}$/u', $data['suffix'])) {
            $errors['suffix'] = 'Qo\'shimcha faqat harf va raqamdan iborat bo\'lsin.';
        }
        $rent = preg_replace('/\s+/u', '', (string)$text('rent_amount'));
        $data['rent_amount'] = (int)$rent;
        if (!preg_match('/^\d{1,12}$/', $rent) || $data['rent_amount'] < 1) {
            $errors['rent_amount'] = 'Ijara haqini butun son bilan yozing.';
        }

        $number = null;
        if ($text('number') !== null) {
            $number = preg_match('/^[1-9]\d{0,8}$/', $text('number')) ? (int)$text('number') : null;
            if ($number === null) {
                $errors['number'] = 'Shartnoma raqami musbat butun son bo\'lsin.';
            }
        } elseif ($contract) {
            $errors['number'] = 'Shartnoma raqamini yozing.';
        }

        // Eski bazada mehnat shartnomasi raqami boshqacha bo'lishi mumkin, raqam o'zgarsa bittaga keltiriladi
        if ($contract && $number !== (int)$contract['number']) {
            $data['labor_number'] = null;
        }

        return [$data, $number, $errors];
    }
}
