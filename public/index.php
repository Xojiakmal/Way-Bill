<?php

declare(strict_types=1);

// Xatoliklarni ko'rsatish sozlamalari
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
date_default_timezone_set('Asia/Tashkent');

// Kutilmagan xato: tafsiloti logga yoziladi, foydalanuvchiga umumiy xabar chiqadi
set_exception_handler(function (Throwable $e) {
    error_log((string)$e);
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code(500);
    }
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Serverda xatolik yuz berdi.', 'error' => 'Serverda xatolik yuz berdi.']);
        return;
    }
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Xatolik</title>'
        . '<p style="font-family:sans-serif;margin:3rem">Serverda xatolik yuz berdi. <a href="/">Bosh sahifaga qaytish</a></p>';
});

// Autoloading: PSR-4 uslubida App\... ni app/... ga bog'laymiz
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\CompanyController;
use App\Controllers\VehicleController;
use App\Controllers\DriverController;
use App\Controllers\AsmapController;
use App\Controllers\DeadlineController;
use App\Controllers\WaybillController;
use App\Controllers\ContractController;

$request = new Request();
$router = new Router();

// Asosiy sahifa - mashinalar bo'limiga yo'naltirish
$router->get('/', function (Request $req) {
    Response::redirect('/vehicles');
});

// Kompaniyalar
$router->get('/companies', [CompanyController::class, 'index']);
$router->post('/companies', [CompanyController::class, 'store']);
$router->get('/companies/{id}/edit', [CompanyController::class, 'edit']);
$router->post('/companies/{id}/update', [CompanyController::class, 'update']);
$router->post('/companies/select', [CompanyController::class, 'select']);
$router->post('/companies/clear', [CompanyController::class, 'clear']);
$router->get('/api/companies/search', [CompanyController::class, 'search']);

// Mashinalar
$router->get('/vehicles', [VehicleController::class, 'index']);
$router->get('/vehicles/create', [VehicleController::class, 'create']);
$router->post('/vehicles', [VehicleController::class, 'store']);
$router->get('/vehicles/{id}', [VehicleController::class, 'show']);
$router->get('/vehicles/{id}/edit', [VehicleController::class, 'edit']);
$router->post('/vehicles/{id}/update', [VehicleController::class, 'update']);
$router->post('/vehicles/{id}/delete', [VehicleController::class, 'delete']);
$router->get('/api/vehicles/check-plate', [VehicleController::class, 'checkPlate']);

// Haydovchilar
$router->get('/drivers', [DriverController::class, 'index']);
$router->get('/drivers/create', [DriverController::class, 'create']);
$router->post('/drivers', [DriverController::class, 'store']);
$router->get('/drivers/{id}', [DriverController::class, 'show']);
$router->get('/drivers/{id}/edit', [DriverController::class, 'edit']);
$router->post('/drivers/{id}/update', [DriverController::class, 'update']);
$router->post('/drivers/{id}/delete', [DriverController::class, 'delete']);

// ASMAP (Xalqaro avtopoezdlar)
$router->get('/asmap', [AsmapController::class, 'index']);
$router->get('/asmap/create', [AsmapController::class, 'create']);
$router->post('/asmap', [AsmapController::class, 'store']);
$router->get('/asmap/{id}', [AsmapController::class, 'show']);
$router->get('/asmap/{id}/edit', [AsmapController::class, 'edit']);
$router->post('/asmap/{id}/update', [AsmapController::class, 'update']);
$router->post('/asmap/{id}/delete', [AsmapController::class, 'delete']);

// Hujjatlar muddati
$router->get('/deadlines', [DeadlineController::class, 'index']);

// Yo'l varaqalari
$router->get('/waybills', [WaybillController::class, 'index']);
$router->get('/waybills/create', [WaybillController::class, 'create']);
$router->post('/waybills', [WaybillController::class, 'store']);
$router->get('/waybills/{id}', [WaybillController::class, 'show']);
$router->get('/waybills/{id}/edit', [WaybillController::class, 'edit']);
$router->get('/waybills/{id}/print', [WaybillController::class, 'print']);
$router->post('/waybills/{id}/update', [WaybillController::class, 'update']);
$router->post('/waybills/{id}/issue', [WaybillController::class, 'issue']);
$router->post('/waybills/{id}/close', [WaybillController::class, 'close']);
$router->post('/waybills/{id}/cancel', [WaybillController::class, 'cancel']);
$router->post('/waybills/{id}/delete', [WaybillController::class, 'delete']);

// Haydovchi shartnomalari
$router->get('/contracts', [ContractController::class, 'index']);
$router->get('/contracts/create', [ContractController::class, 'create']);
$router->post('/contracts', [ContractController::class, 'store']);
$router->get('/contracts/{id}', [ContractController::class, 'show']);
$router->get('/contracts/{id}/edit', [ContractController::class, 'edit']);
$router->get('/contracts/{id}/print', [ContractController::class, 'print']);
$router->post('/contracts/{id}/update', [ContractController::class, 'update']);
$router->post('/contracts/{id}/cancel', [ContractController::class, 'cancel']);

// Kirish
$router->get('/login', [AuthController::class, 'form']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

// Parol va forma tokeni har qanday marshrutdan oldin tekshiriladi
Auth::guard($request);
$router->dispatch($request);

