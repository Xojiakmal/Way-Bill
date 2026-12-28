<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\View;
use App\Models\Company;
use App\Models\Deadline;

class DeadlineController
{
    public function index(Request $request): void
    {
        // Filtr tanlanmagan bo'lsa, tizimda tanlangan kompaniya ishlatiladi
        $companyId = (int)$request->get('company', $request->session('selected_company_id') ?? 0);
        $type = (string)$request->get('type', '');
        $status = (string)$request->get('status', '');

        $rows = Deadline::all($companyId ?: null, $type ?: null);
        $counts = Deadline::counts($rows);

        if (isset($counts[$status])) {
            $rows = array_values(array_filter($rows, fn($row) => $row['expiry']['status'] === $status));
        } else {
            $status = '';
        }

        $page = max(1, (int)$request->get('page', 1));
        $perPage = 20;

        View::render('deadlines/index', [
            'title' => 'Hujjatlar muddati',
            'rows' => array_slice($rows, ($page - 1) * $perPage, $perPage),
            'counts' => $counts,
            'companies' => Company::all(),
            'companyId' => $companyId,
            'type' => $type,
            'status' => $status,
            'total' => count($rows),
            'page' => $page,
            'perPage' => $perPage
        ]);
    }
}
