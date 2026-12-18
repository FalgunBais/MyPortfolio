<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Per-session CSRF token manager using constant-time comparison.
 */
final class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY]) || !is_string($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . Helpers::e(self::token()) . '">';
    }

    public static function verify(?string $submitted = null): bool
    {
        $expected = $_SESSION[self::SESSION_KEY] ?? '';
        if (!is_string($expected) || $expected === '') {
            return false;
        }

        $candidate = $submitted
            ?? ($_POST['_csrf_token'] ?? null)
            ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);

        if (!is_string($candidate) || $candidate === '') {
            return false;
        }

        return hash_equals($expected, $candidate);
    }

    public static function verifyOrFail(): void
    {
        if (!self::verify()) {
            $isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
                || str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');

            if ($isAjax) {
                Helpers::json(['ok' => false, 'error' => 'Invalid or expired security token. Please refresh and try again.'], 403);
            }

            http_response_code(403);
            exit('Invalid or expired CSRF token. Please go back, refresh the page, and retry.');
        }
    }
}
