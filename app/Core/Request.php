<?php

namespace App\Core;

class Request
{
    private array $get;
    private array $post;
    private array $server;
    private array $session;
    private ?array $jsonBody = null;

    public function __construct()
    {
        // Formalar faqat oddiy qiymat yuboradi, massivlar (?search[]=x) tashlab yuboriladi
        $this->get = array_filter($_GET, 'is_scalar');
        $this->post = array_filter($_POST, 'is_scalar');
        $this->server = $_SERVER;
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
                'cookie_secure' => !empty($_SERVER['HTTPS']),
                'use_strict_mode' => true,
                'gc_maxlifetime' => 43200,
            ]);
        }
        $this->session = &$_SESSION;
    }

    public function method(): string
    {
        return strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
    }

    public function isPost(): bool
    {
        return $this->method() === 'POST';
    }

    public function path(): string
    {
        $uri = $this->server['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH);
        return '/' . trim($path, '/');
    }

    public function get(string $key, $default = null)
    {
        return $this->get[$key] ?? $default;
    }

    public function post(string $key, $default = null)
    {
        return $this->post[$key] ?? $default;
    }

    public function input(string $key, $default = null)
    {
        if ($this->isPost()) {
            $json = $this->json();
            if ($json !== null && array_key_exists($key, $json)) {
                return $json[$key];
            }
            return $this->post[$key] ?? $this->get[$key] ?? $default;
        }
        return $this->get[$key] ?? $default;
    }

    public function all(): array
    {
        $json = $this->json();
        if ($json !== null) {
            return array_merge($this->get, $json);
        }
        return array_merge($this->get, $this->post);
    }

    public function json(): ?array
    {
        if ($this->jsonBody === null) {
            $input = file_get_contents('php://input');
            $decoded = json_decode($input, true);
            $this->jsonBody = is_array($decoded)
                ? array_filter($decoded, fn($v) => $v === null || is_scalar($v))
                : null;
        }
        return $this->jsonBody;
    }

    public function isAjax(): bool
    {
        return (!empty($this->server['HTTP_X_REQUESTED_WITH']) &&
                strtolower($this->server['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
               (isset($this->server['HTTP_ACCEPT']) &&
                strpos($this->server['HTTP_ACCEPT'], 'application/json') !== false);
    }

    // Session boshqaruvi
    public function session(string $key, $default = null)
    {
        return $this->session[$key] ?? $default;
    }

    public function setSession(string $key, $value): void
    {
        $this->session[$key] = $value;
    }

    public function removeSession(string $key): void
    {
        unset($this->session[$key]);
    }

    /** Sessiyadagi qiymatni bir marta o'qiydi va o'chiradi (xatodan keyin formani tiklash uchun). */
    public function pullSession(string $key, $default = null)
    {
        $value = $this->session[$key] ?? $default;
        unset($this->session[$key]);
        return $value;
    }

    public function setFlash(string $type, string $message): void
    {
        $this->session['flash'][$type] = $message;
    }

    public function getFlash(string $type): ?string
    {
        if (isset($this->session['flash'][$type])) {
            $msg = $this->session['flash'][$type];
            unset($this->session['flash'][$type]);
            return $msg;
        }
        return null;
    }
}
