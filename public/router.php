<?php

declare(strict_types=1);

/**
 * Router script for PHP's built-in development server:
 * php -S localhost:8000 -t public public/router.php
 */
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$candidate = __DIR__ . $uriPath;

// Block direct execution of any PHP file placed inside uploads/
if (str_starts_with($uriPath, '/uploads/') && preg_match('/\.(php|phtml|php3|php4|php5|phar)$/i', $uriPath)) {
    http_response_code(403);
    exit('Forbidden');
}

if ($uriPath !== '/' && is_file($candidate)) {
    return false;
}

require __DIR__ . '/index.php';
