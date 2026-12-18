<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Server-side validation helpers.
 */
final class Validator
{
    public static function str(mixed $val, int $maxLength = 5000): string
    {
        $text = trim((string) ($val ?? ''));
        if (mb_strlen($text) > $maxLength) {
            $text = mb_substr($text, 0, $maxLength);
        }
        return $text;
    }

    public static function required(string $value, string $fieldName, array &$errors): string
    {
        if ($value === '') {
            $errors[] = "{$fieldName} is required.";
        }
        return $value;
    }

    public static function email(string $value, string $fieldName, array &$errors, bool $required = true): string
    {
        if ($value === '') {
            if ($required) {
                $errors[] = "{$fieldName} is required.";
            }
            return '';
        }

        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "{$fieldName} must be a valid email address.";
        }

        return $value;
    }

    public static function url(string $value, string $fieldName, array &$errors, bool $required = false): string
    {
        if ($value === '') {
            if ($required) {
                $errors[] = "{$fieldName} is required.";
            }
            return '';
        }

        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            $errors[] = "{$fieldName} must be a valid URL (starting with http:// or https://).";
            return $value;
        }

        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
        if (!in_array($scheme, ['http', 'https'], true)) {
            $errors[] = "{$fieldName} must use http or https.";
        }

        return $value;
    }

    public static function intRange(mixed $val, int $min, int $max, int $default = 0): int
    {
        if (!is_numeric($val)) {
            return $default;
        }
        $num = (int) $val;
        return max($min, min($max, $num));
    }

    public static function boolFlag(mixed $val): int
    {
        return !empty($val) && $val !== '0' && $val !== 'false' ? 1 : 0;
    }
}
