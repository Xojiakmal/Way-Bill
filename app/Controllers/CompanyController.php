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
        Response::redirect($redirect);
    }

    public function clear(Request $request): void
    {
        $request->removeSession('selected_company_id');
        $request->setFlash('info', "Barcha kompaniyalar bo'yicha ko'rish rejimi faollashdi.");
        Response::redirect($request->input('redirect', '/vehicles'));
    }

    public function store(Request $request): void
    {
        $name = trim((string)$request->input('name', ''));

        if (empty($name)) {
            if ($request->isAjax()) {
                Response::json(['success' => false, 'error' => 'Kompaniya nomini kiritish majburiy!'], 422);
            }
            $request->setFlash('error', 'Kompaniya nomini kiritish majburiy!');
            Response::back();
        }

        if (mb_strlen($name) < 2) {
            if ($request->isAjax()) {
                Response::json(['success' => false, 'error' => 'Kompaniya nomi kamida 2 ta harfdan iborat bo\'lishi kerak!'], 422);
            }
            $request->setFlash('error', 'Kompaniya nomi kamida 2 ta harfdan iborat bo\'lishi kerak!');
            Response::back();
        }

        $inn = trim((string)$request->input('inn', ''));
        if (!empty($inn) && !preg_match('/^\d{9}$/', $inn)) {
            $request->setFlash('error', 'STIR (INN) 9 ta raqamdan iborat bo\'lishi kerak!');
            Response::back();
        }

        $bankAccount = trim((string)$request->input('bank_account', ''));
        if (!empty($bankAccount) && !preg_match('/^\d{20}$/', $bankAccount)) {
            $request->setFlash('error', 'Bank hisobraqami 20 ta raqamdan iborat bo\'lishi kerak!');
            Response::back();
        }

        $mfo = trim((string)$request->input('mfo', ''));
        if (!empty($mfo) && !preg_match('/^\d{5}$/', $mfo)) {
            $request->setFlash('error', 'Bank MFO kodi 5 ta raqamdan iborat bo\'lishi kerak!');
            Response::back();
        }

        $companyData = [
            'name' => $name,
            'inn' => $inn ?: null,
            'bank_account' => $bankAccount ?: null,
            'bank_name' => trim((string)$request->input('bank_name', '')) ?: null,
            'mfo' => $mfo ?: null,
            'director_name' => trim((string)$request->input('director_name', '')) ?: null,
            'contact_person' => trim((string)$request->input('contact_person', '')) ?: null,
            'phone' => trim((string)$request->input('phone', '')) ?: null,
            'email' => trim((string)$request->input('email', '')) ?: null,
        ];

        $id = Company::create($companyData);
        $company = Company::find($id);

        // Yangi yaratilgan kompaniyani avtomatik faol qilib tanlaymiz
        $request->setSession('selected_company_id', $id);
        $request->setFlash('success', "Yangi kompaniya \"{$name}\" muvaffaqiyatli qo'shildi va tanlandi!");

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
}
