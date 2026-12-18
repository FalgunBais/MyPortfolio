<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Database;
use App\Config\Env;
use App\Models\AdminModel;
use PDO;

/**
 * Session-based admin authentication, session hardening, and login rate limiting.
 */
final class Auth
{
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 900; // 15 minutes

    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $lifetime = Env::int('SESSION_LIFETIME', 7200);
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (int) ($_SERVER['SERVER_PORT'] ?? 80) === 443;
        $secure = Env::bool('SESSION_SECURE', false) && $isHttps;

        $sessionName = preg_replace('/[^a-zA-Z0-9_]/', '', (string) Env::get('SESSION_NAME', 'portfolio_admin_session')) ?: 'portfolio_admin_session';
        session_name($sessionName);

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.gc_maxlifetime', (string) $lifetime);

        session_start();

        if (isset($_SESSION['_last_activity']) && (time() - (int) $_SESSION['_last_activity']) > $lifetime) {
            self::logout();
            self::startSession();
            Helpers::flash('warning', 'Your session expired due to inactivity. Please sign in again.');
            return;
        }

        if (self::check()) {
            $_SESSION['_last_activity'] = time();
        }
    }

    public static function check(): bool
    {
        return !empty($_SESSION['_admin_id']) && is_int($_SESSION['_admin_id']);
    }

    public static function adminId(): ?int
    {
        return self::check() ? (int) $_SESSION['_admin_id'] : null;
    }

    public static function admin(): ?array
    {
        if (!self::check()) {
            return null;
        }

        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $model = new AdminModel();
        $admin = $model->findById((int) $_SESSION['_admin_id']);
        if (!$admin) {
            self::logout();
            return null;
        }

        $cached = $admin;
        return $cached;
    }

    public static function loginAdmin(array $admin): void
    {
        session_regenerate_id(true);
        $_SESSION['_admin_id'] = (int) $admin['id'];
        $_SESSION['_admin_username'] = (string) $admin['username'];
        $_SESSION['_last_activity'] = time();
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    public static function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
    }

    public static function requireSetupOrAuth(): void
    {
        $adminModel = new AdminModel();
        if ($adminModel->countAll() === 0) {
            Helpers::redirect('/admin/setup');
        }

        if (!self::check()) {
            Helpers::flash('warning', 'Please sign in to access the admin dashboard.');
            Helpers::redirect('/admin/login');
        }
    }

    public static function isRateLimited(string $ip, string $username): ?int
    {
        $pdo = Database::connection();
        $cutoff = date('Y-m-d H:i:s', time() - self::LOCKOUT_SECONDS);

        $stmt = $pdo->prepare(
            'SELECT COUNT(*) AS fail_count, MAX(attempted_at) AS last_attempt
             FROM login_attempts
             WHERE was_successful = 0
               AND attempted_at >= :cutoff
               AND (ip_address = :ip OR (username <> "" AND username = :username))'
        );
        $stmt->execute([
            ':cutoff' => $cutoff,
            ':ip' => $ip,
            ':username' => mb_strtolower(trim($username)),
        ]);

        $row = $stmt->fetch();
        $count = (int) ($row['fail_count'] ?? 0);

        if ($count >= self::MAX_ATTEMPTS && !empty($row['last_attempt'])) {
            $unlockAt = strtotime((string) $row['last_attempt']) + self::LOCKOUT_SECONDS;
            $remaining = max(1, $unlockAt - time());
            return $remaining;
        }

        return null;
    }

    public static function recordLoginAttempt(string $ip, string $username, bool $success): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO login_attempts (ip_address, username, attempted_at, was_successful)
             VALUES (:ip, :username, :attempted_at, :success)'
        );
        $stmt->execute([
            ':ip' => $ip,
            ':username' => mb_strtolower(trim($username)),
            ':attempted_at' => date('Y-m-d H:i:s'),
            ':success' => $success ? 1 : 0,
        ]);

        if ($success) {
            $clear = $pdo->prepare(
                'DELETE FROM login_attempts WHERE was_successful = 0 AND (ip_address = :ip OR username = :username)'
            );
            $clear->execute([
                ':ip' => $ip,
                ':username' => mb_strtolower(trim($username)),
            ]);
        }
    }
}
