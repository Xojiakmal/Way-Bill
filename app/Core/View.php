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

        // Barcha uzatilgan ma'lumotlarni o'zgaruvchilarga ajratamiz
        extract($data);

        $viewFile = dirname(__DIR__) . "/Views/{$template}.php";
        if (!file_exists($viewFile)) {
            die("View fayli topilmadi: {$template}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = dirname(__DIR__) . "/Views/{$layout}.php";
            if (file_exists($layoutFile)) {
                require $layoutFile;
                return;
            }
        }

        echo $content;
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
