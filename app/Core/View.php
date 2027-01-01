<?php

namespace App\Core;

class View
{
    /** @var string|null Page title set by the current route or view */
    protected static $title = null;

    /**
     * Set the page title (with an argument) or read it (without one).
     */
    public static function title(?string $title = null): ?string
    {
        if ($title !== null) {
            self::$title = $title;
        }

        return self::$title;
    }

    /**
     * Render app/Views/{$view}.php with $data extracted into local variables.
     * View names may only contain letters, digits, "_", "-" and "/" separators.
     */
    public static function render(string $view, array $data = []): void
    {
        $viewPath = self::path($view);

        if ($viewPath === null) {
            Response::setStatusCode(500);
            echo 'View not found: ' . htmlspecialchars($view, ENT_QUOTES, 'UTF-8');
            return;
        }

        (static function (string $__viewPath, array $__data): void {
            extract($__data, EXTR_SKIP);
            require $__viewPath;
        })($viewPath, $data);
    }

    public static function exists(string $view): bool
    {
        return self::path($view) !== null;
    }

    /**
     * Escape a value for HTML output.
     */
    public static function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    protected static function path(string $view): ?string
    {
        if (!preg_match('#^[A-Za-z0-9_-]+(/[A-Za-z0-9_-]+)*$#', $view)) {
            return null;
        }

        $viewPath = __DIR__ . '/../Views/' . $view . '.php';

        return is_file($viewPath) ? $viewPath : null;
    }
}
