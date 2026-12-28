<?php

namespace App\Core;

class Response
{
    public static function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    public static function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /** Faqat shu saytning ichki yo'lini qaytaradi, tashqi manzil bo'lsa $default. */
    public static function internalPath(?string $url, string $default = '/'): string
    {
        $url = trim((string)$url);
        if ($url === '' || !preg_match('#^/(?![/\\\\])[^\x00-\x1f\\\\]*$#', $url)) {
            return $default;
        }
        return $url;
    }

    public static function back(string $default = '/'): void
    {
        $parts = parse_url($_SERVER['HTTP_REFERER'] ?? '') ?: [];
        $path = ($parts['path'] ?? '') . (isset($parts['query']) ? '?' . $parts['query'] : '');
        self::redirect(self::internalPath($path, $default));
    }
}
