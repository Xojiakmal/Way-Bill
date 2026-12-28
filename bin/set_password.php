<?php

// Ofis parolini o'rnatadi yoki almashtiradi:
//   docker exec -it waybill_platform php bin/set_password.php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Auth.php';

use App\Core\Auth;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$interactive = stream_isatty(STDIN);
$ask = function (string $label) use ($interactive): string {
    echo $label;
    if ($interactive) {
        system('stty -echo');
    }
    $value = rtrim((string)fgets(STDIN), "\r\n");
    if ($interactive) {
        system('stty echo');
    }
    echo "\n";
    return $value;
};
if ($interactive) {
    register_shutdown_function(fn() => system('stty echo'));
}

$password = $ask('Yangi parol (yozganingiz ko\'rinmaydi): ');
if (mb_strlen($password) < Auth::MIN_LENGTH) {
    fwrite(STDERR, 'Parol kamida ' . Auth::MIN_LENGTH . " ta belgidan iborat bo'lsin.\n");
    exit(1);
}
if ($ask('Yana bir marta: ') !== $password) {
    fwrite(STDERR, "Parollar mos emas, hech narsa o'zgarmadi.\n");
    exit(1);
}

Auth::setPassword($password);
echo "Parol o'rnatildi. Oldin kirgan hamma qaytadan kiradi.\n";
