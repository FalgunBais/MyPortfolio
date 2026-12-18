<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Env;

/**
 * Shared utility helpers for escaping, URLs, flashes, and views.
 */
final class Helpers
{
    private static ?string $cachedBasePath = null;

    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function basePath(): string
    {
        if (self::$cachedBasePath !== null) {
            return self::$cachedBasePath;
        }

        // Detect subdirectory automatically (supports /, /MyPortfolio, and /MyPortfolio/public)
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $dir = str_replace('\\', '/', dirname($scriptName));

        if ($dir === '/' || $dir === '.' || $dir === '\\') {
            $dir = '';
        }

        if ($dir !== '' && str_ends_with($dir, '/public')) {
            $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
            $servedDirectlyFromPublic = ($requestPath === $dir || str_starts_with($requestPath, $dir . '/'));
            if (!$servedDirectlyFromPublic) {
                $dir = substr($dir, 0, -7);
            }
        }

        if ($dir === '' && Env::get('APP_URL')) {
            $parsed = parse_url((string) Env::get('APP_URL'), PHP_URL_PATH);
            if (is_string($parsed) && $parsed !== '/' && str_starts_with($_SERVER['REQUEST_URI'] ?? '/', rtrim($parsed, '/'))) {
                $dir = rtrim($parsed, '/');
            }
        }

        self::$cachedBasePath = $dir;
        return self::$cachedBasePath;
    }

    public static function url(string $path = '/'): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $clean = '/' . ltrim($path, '/');
        if ($clean === '/') {
            return self::basePath() !== '' ? self::basePath() . '/' : '/';
        }

        return self::basePath() . $clean;
    }

    public static function asset(string $path): string
    {
        return self::url('/' . ltrim($path, '/'));
    }

    public static function absoluteUrl(string $path = '/'): string
    {
        $configured = rtrim((string) Env::get('APP_URL', ''), '/');
        if ($configured !== '') {
            $clean = '/' . ltrim($path, '/');
            return $clean === '/' ? $configured . '/' : $configured . $clean;
        }

        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . '://' . $host . self::url($path);
    }

    public static function safeUrl(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return $fallback;
        }

        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return $url;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https', 'mailto'], true)) {
            return $url;
        }

        return $fallback;
    }

    public static function sanitizeHex(?string $color, string $default = '#6366f1'): string
    {
        $color = trim((string) $color);
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            return strtolower($color);
        }
        return $default;
    }

    public static function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        $text = trim($text, '-');
        return $text !== '' ? $text : 'item-' . bin2hex(random_bytes(3));
    }

    public static function redirect(string $path, int $status = 302): never
    {
        header('Location: ' . self::url($path), true, $status);
        exit;
    }

    public static function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function flash(string $type, string $message): void
    {
        $_SESSION['_flash'][] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    public static function consumeFlashes(): array
    {
        $flashes = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return is_array($flashes) ? $flashes : [];
    }

    public static function clientIp(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '127.0.0.1';
    }

    public static function render(string $viewPath, array $data = [], ?string $layout = null): void
    {
        $viewsDir = dirname(__DIR__) . '/Views';
        $fullView = $viewsDir . '/' . ltrim($viewPath, '/') . '.php';

        if (!is_file($fullView)) {
            throw new \RuntimeException("View not found: {$viewPath}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $fullView;
        $content = (string) ob_get_clean();

        if ($layout !== null) {
            $layoutFile = $viewsDir . '/layouts/' . $layout . '.php';
            if (!is_file($layoutFile)) {
                throw new \RuntimeException("Layout not found: {$layout}");
            }
            require $layoutFile;
            return;
        }

        echo $content;
    }

    public static function decodeJsonArray(?string $json, array $default = []): array
    {
        if ($json === null || trim($json) === '') {
            return $default;
        }
        $decoded = json_decode($json, true);
        return is_array($decoded) ? $decoded : $default;
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024, 1) . ' KB';
        }
        return round($bytes / 1048576, 2) . ' MB';
    }

    public static function isActivePath(string $currentPath, string $target): bool
    {
        return rtrim($currentPath, '/') === rtrim($target, '/');
    }
}
