<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $view, array $vars = []): string
    {
        $path = __DIR__ . '/../Views/' . ltrim($view, '/') . '.php';
        if (!is_file($path)) {
            throw new \RuntimeException("View not found: {$view}");
        }
        extract($vars, EXTR_SKIP);
        ob_start();
        require $path;
        return (string) ob_get_clean();
    }
}

