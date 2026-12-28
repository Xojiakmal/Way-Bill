<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Company;

class CompanyController
{
    public function index(Request $request): void
    {
        $search = $request->get('search', '');
        $page = max(1, (int)$request->get('page', 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $total = Company::countAll($search ?: null);
        $companies = Company::allPaginated($perPage, $offset, $search ?: null);

        $selectedId = $request->session('selected_company_id');
        $selectedCompany = $selectedId ? Company::find((int)$selectedId) : null;

        View::render('companies/index', [
            'title' => 'Kompaniyalar ro\'yxati',
            'companies' => $companies,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'search' => $search,
            'selectedCompany' => $selectedCompany
        ]);
    }

    public function edit(Request $request, string $id): void
    {
        $company = Company::find((int)$id);
        if (!$company) {
            $request->setFlash('error', 'Kompaniya topilmadi.');
            Response::redirect('/companies');
        }

        View::render('companies/edit', [
            'title' => 'Kompaniyani tahrirlash',
            'company' => $company,
            'values' => $request->pullSession("old_company_edit_{$company['id']}") ?? $company,
            'backUrl' => Response::internalPath((string)$request->get('return'), '/companies')
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $company = Company::find((int)$id);
        if (!$company) {
            $request->setFlash('error', 'Kompaniya topilmadi.');
            Response::redirect('/companies');
        }

        [$companyData, $errors] = $this->validateCompanyData($request);
        if (!empty($errors)) {
            $request->setSession("old_company_edit_{$company['id']}", $request->all());
            $request->setFlash('error', implode('<br>', $errors));
            Response::back("/companies/{$company['id']}/edit");
        }

        Company::update((int)$company['id'], $companyData);
        $request->setFlash('success', "Kompaniya \"{$companyData['name']}\" ma'lumotlari yangilandi.");
        Response::redirect(Response::internalPath((string)$request->input('redirect'), '/companies'));
    }

    public function select(Request $request): void
    {
        $companyId = (int) $request->input('company_id');
        $company = Company::find($companyId);

        if ($company) {
            $request->setSession('selected_company_id', $company['id']);
            $request->setFlash('success', "Tanlandi: \"{$company['name']}\"");
        } else {
            $request->setFlash('error', "Kompaniya topilmadi!");
        }

        $redirect = $request->input('redirect', '/vehicles');
        Response::redirect(Response::internalPath((string)$redirect, '/vehicles'));
    }

    public function clear(Request $request): void
    {
        $request->removeSession('selected_company_id');
        $request->setFlash('info', "Barcha kompaniyalar bo'yicha ko'rish rejimi faollashdi.");
        Response::redirect(Response::internalPath((string)$request->input('redirect', '/vehicles'), '/vehicles'));
    }

    public function store(Request $request): void
    {
        [$companyData, $errors] = $this->validateCompanyData($request);

        if (!empty($errors)) {
            if ($request->isAjax()) {
                Response::json(['success' => false, 'error' => implode(' ', $errors), 'errors' => $errors], 422);
            }
            $request->setFlash('error', implode('<br>', $errors));
            Response::back('/companies');
        }

        $id = Company::create($companyData);
        $company = Company::find($id);

        // Yangi yaratilgan kompaniyani avtomatik faol qilib tanlaymiz
        $request->setSession('selected_company_id', $id);
        $request->setFlash('success', "Yangi kompaniya \"{$companyData['name']}\" muvaffaqiyatli qo'shildi va tanlandi!");

        if ($request->isAjax()) {
            Response::json([
                'success' => true,
                'message' => "Kompaniya muvaffaqiyatli qo'shildi!",
                'company' => $company
            ]);
        }

        Response::redirect('/vehicles');
    }

    public function search(Request $request): void
    {
        $query = (string)$request->get('q', '');
        $companies = Company::search($query);

        Response::json([
            'success' => true,
            'companies' => $companies,
            'selected_id' => $request->session('selected_company_id')
        ]);
    }

    /** @return array{0: array, 1: array} [tayyor ma'lumot, xatolar] */
    private function validateCompanyData(Request $request): array
    {
        $data = [];
        foreach (['name', 'inn', 'bank_account', 'bank_name', 'mfo', 'director_name', 'contact_person', 'phone', 'email', 'address'] as $field) {
            $data[$field] = trim((string)$request->input($field, '')) ?: null;
        }

        $errors = [];
        if (mb_strlen((string)$data['name']) < 2) {
            $errors['name'] = "Kompaniya nomini kiriting (kamida 2 ta harf).";
        }
        if ($data['inn'] && !preg_match('/^\d{9}$/', $data['inn'])) {
            $errors['inn'] = "STIR (INN) 9 ta raqamdan iborat bo'lishi kerak!";
        }
        if ($data['bank_account'] && !preg_match('/^\d{20}$/', $data['bank_account'])) {
            $errors['bank_account'] = "Bank hisobraqami 20 ta raqamdan iborat bo'lishi kerak!";
        }
        if ($data['mfo'] && !preg_match('/^\d{5}$/', $data['mfo'])) {
            $errors['mfo'] = "Bank MFO kodi 5 ta raqamdan iborat bo'lishi kerak!";
        }

        return [$data, $errors];
    }
}
