<?php

namespace App\Core;

use App\Database\Database;

/**
 * Bitta ofis paroli bilan himoya.
 *
 * Parol xeshi storage/password.hash da turadi (gitga tushmaydi), bin/set_password.php bilan o'rnatiladi.
 * Parol o'rnatilmagan bo'lsa tizim ogohlantirish bilan ochiq ishlaydi, lekin bazaga Excel'dan
 * haqiqiy shartnomalar kiritilgan bo'lsa parolsiz umuman ochilmaydi.
 */
class Auth
{
    public const MIN_LENGTH = 8;
    private const MAX_ATTEMPTS = 5;
    private const LOCK_SECONDS = 60;
    private const IDLE_SECONDS = 43200; // 12 soat ishlatilmasa qayta kirish so'raladi

    public static function enabled(): bool
    {
        return self::hash() !== '';
    }

    public static function setPassword(string $password): void
    {
        $file = self::path('password.hash');
        $temp = $file . '.new';
        if (file_put_contents($temp, password_hash($password, PASSWORD_DEFAULT)) === false || !chmod($temp, 0600) || !rename($temp, $file)) {
            throw new \RuntimeException('Parolni storage/ ichiga yozib bo\'lmadi.');
        }
    }

    /** Barcha marshrutlardan oldin chaqiriladi. Ruxsat bo'lmasa so'rovni shu yerda tugatadi. */
    public static function guard(Request $request): void
    {
        if ($request->method() === 'POST' && !self::validToken($request)) {
            self::deny($request, 419, 'Sahifa eskirgan. Qaytadan urinib ko\'ring.', function () use ($request) {
                $request->setFlash('error', 'Sahifa eskirgan edi, ma\'lumot saqlanmadi. Qaytadan urinib ko\'ring.');
                Response::back('/');
            });
        }

        if (!self::enabled()) {
            if (self::hasImportedData()) {
                self::deny($request, 503, 'Tizim yopiq: parol o\'rnatilmagan.', function () {
                    http_response_code(503);
                    View::render('login', ['locked' => true], '');
                    exit;
                });
            }
            return;
        }

        if ($request->path() === '/login' || self::check($request)) {
            return;
        }

        self::deny($request, 401, 'Tizimga kiring.', function () use ($request) {
            $next = $request->method() === 'GET' ? ($_SERVER['REQUEST_URI'] ?? '/') : '/';
            Response::redirect('/login' . ($next !== '/' ? '?next=' . rawurlencode($next) : ''));
        });
    }

    public static function check(Request $request): bool
    {
        $valid = hash_equals(self::fingerprint(), (string)$request->session('auth', ''))
            && time() - (int)$request->session('auth_seen', 0) < self::IDLE_SECONDS;
        if ($valid) {
            $request->setSession('auth_seen', time());
        }
        return $valid;
    }

    /** Muvaffaqiyatli bo'lsa null, aks holda foydalanuvchiga ko'rsatiladigan xato. */
    public static function attempt(Request $request, string $password): ?string
    {
        // Fayl qulflanib turadi: parallel so'rovlar cheklovni chetlab o'tolmaydi
        $file = fopen(self::path('login_attempts.json'), 'c+');
        if (!$file || !flock($file, LOCK_EX)) {
            throw new \RuntimeException('Kirish urinishlarini hisoblab bo\'lmadi.');
        }

        $now = time();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '-';
        $attempts = json_decode((string)stream_get_contents($file), true) ?: [];
        $attempts = array_filter($attempts, fn($a) => $now - $a['at'] < self::LOCK_SECONDS);

        if (($attempts[$ip]['count'] ?? 0) >= self::MAX_ATTEMPTS) {
            $wait = self::LOCK_SECONDS - ($now - $attempts[$ip]['at']);
            return "Juda ko'p noto'g'ri urinish. {$wait} soniyadan keyin qayta kiriting.";
        }

        $ok = password_verify($password, self::hash());
        if ($ok) {
            unset($attempts[$ip]);
        } else {
            $attempts[$ip] = ['count' => ($attempts[$ip]['count'] ?? 0) + 1, 'at' => $now];
        }
        ftruncate($file, 0);
        rewind($file);
        fwrite($file, json_encode($attempts));
        fclose($file);

        if (!$ok) {
            return 'Parol noto\'g\'ri.';
        }

        session_regenerate_id(true);
        $request->setSession('auth', self::fingerprint());
        $request->setSession('auth_seen', $now);
        $request->removeSession('csrf');
        return null;
    }

    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    /** Sahifadagi har bir POST formaga yashirin token qo'shadi. */
    public static function protectForms(string $html): string
    {
        return preg_replace_callback(
            '/<form\b[^>]*\bmethod="POST"[^>]*>/i',
            fn($m) => $m[0] . '<input type="hidden" name="_token" value="' . self::token() . '">',
            $html
        ) ?? $html;
    }

    private static function validToken(Request $request): bool
    {
        $token = (string)($_SESSION['csrf'] ?? '');
        return $token !== '' && hash_equals($token, (string)$request->post('_token', ''));
    }

    /** Bazada Excel'dan kiritilgan haqiqiy ma'lumot bormi. */
    private static function hasImportedData(): bool
    {
        return (bool)Database::getConnection()->query("SELECT 1 FROM contracts WHERE source = 'excel' LIMIT 1")->fetchColumn();
    }

    private static function deny(Request $request, int $status, string $message, callable $page): void
    {
        if ($request->isAjax()) {
            Response::json(['success' => false, 'message' => $message, 'error' => $message], $status);
        }
        $page();
        exit;
    }

    /** Parol almashsa, eski sessiyalar o'z-o'zidan yopiladi. */
    private static function fingerprint(): string
    {
        return hash('sha256', self::hash());
    }

    private static function hash(): string
    {
        $file = self::path('password.hash');
        if (!file_exists($file)) {
            return '';
        }
        $hash = file_get_contents($file);
        // Fayl bor-u o'qilmasa, "parol yo'q" deb ochib yuborilmaydi
        if ($hash === false || trim($hash) === '') {
            throw new \RuntimeException('storage/password.hash o\'qilmadi yoki bo\'sh.');
        }
        return trim($hash);
    }

    private static function path(string $name): string
    {
        return dirname(__DIR__, 2) . '/storage/' . $name;
    }
}
