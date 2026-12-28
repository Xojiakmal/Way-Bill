<?php

namespace App\Core;

class View
{
    public static function render(string $template, array $data = [], string $layout = 'layout'): void
    {
        // Global sessiya va yordamchi o'zgaruvchilar
        $request = new Request();
        $flashSuccess = $request->getFlash('success');
        $flashError = $request->getFlash('error');
        $flashInfo = $request->getFlash('info');

        // Barcha uzatilgan ma'lumotlarni o'zgaruvchilarga ajratamiz
        extract($data);

        $viewFile = dirname(__DIR__) . "/Views/{$template}.php";
        if (!file_exists($viewFile)) {
            die("View fayli topilmadi: {$template}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        ob_start([Auth::class, 'protectForms']);

        if ($layout) {
            $layoutFile = dirname(__DIR__) . "/Views/{$layout}.php";
            if (file_exists($layoutFile)) {
                require $layoutFile;
                return;
            }
        }

        echo $content;
    }

    /** Xabarni escape qiladi, faqat qator ajratuvchi <br> saqlanadi. */
    public static function flashHtml(string $message): string
    {
        return str_replace('&lt;br&gt;', '<br>', htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
    }

    /** Qiymatni <script> ichiga xavfsiz JSON qilib chiqarish uchun. */
    public static function js($value): string
    {
        return json_encode(
            $value,
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE
        ) ?: 'null';
    }

    public static function partial(string $partial, array $data = []): void
    {
        extract($data);
        $partialFile = dirname(__DIR__) . "/Views/partials/{$partial}.php";
        if (file_exists($partialFile)) {
            require $partialFile;
        }
    }
}
