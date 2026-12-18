<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Helpers;
use App\Core\Validator;
use App\Models\AdminModel;

/**
 * First-time admin setup, rate-limited login, and secure logout.
 */
final class AdminAuthController
{
    public function index(): void
    {
        $adminModel = new AdminModel();
        if ($adminModel->countAll() === 0) {
            Helpers::redirect('/admin/setup');
        }

        if (Auth::check()) {
            Helpers::redirect('/admin/dashboard');
        }

        Helpers::redirect('/admin/login');
    }

    public function setupForm(): void
    {
        $adminModel = new AdminModel();
        if ($adminModel->countAll() > 0) {
            Helpers::flash('info', 'Admin account is already configured. Please sign in.');
            Helpers::redirect('/admin/login');
        }

        Helpers::render('admin/setup', [
            'pageTitle' => 'First-Time Admin Setup',
            'old' => [],
        ]);
    }

    public function setupSubmit(): void
    {
        Csrf::verifyOrFail();

        $adminModel = new AdminModel();
        if ($adminModel->countAll() > 0) {
            Helpers::flash('error', 'Initial setup has already been completed.');
            Helpers::redirect('/admin/login');
        }

        $errors = [];
        $fullName = Validator::required(Validator::str($_POST['full_name'] ?? '', 120), 'Full Name', $errors);
        $username = Validator::required(Validator::str($_POST['username'] ?? '', 60), 'Username', $errors);
        $email = Validator::email(Validator::str($_POST['email'] ?? '', 160), 'Email', $errors, true);
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirmation'] ?? '');

        if (!preg_match('/^[a-zA-Z0-9_.-]{3,60}$/', $username)) {
            $errors[] = 'Username must be 3-60 characters using letters, numbers, dots, underscores, or hyphens.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }

        if (!hash_equals($password, $confirm)) {
            $errors[] = 'Password confirmation does not match.';
        }

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::render('admin/setup', [
                'pageTitle' => 'First-Time Admin Setup',
                'old' => [
                    'full_name' => $fullName,
                    'username' => $username,
                    'email' => $email,
                ],
            ]);
            return;
        }

        $adminId = $adminModel->create($username, $email, $fullName, $password);
        $admin = $adminModel->findById($adminId);
        if ($admin) {
            $adminModel->recordLogin($adminId, Helpers::clientIp());
            Auth::loginAdmin($admin);
        }

        Helpers::flash('success', 'Administrator account created securely. Welcome to your dashboard!');
        Helpers::redirect('/admin/dashboard');
    }

    public function loginForm(): void
    {
        $adminModel = new AdminModel();
        if ($adminModel->countAll() === 0) {
            Helpers::redirect('/admin/setup');
        }

        if (Auth::check()) {
            Helpers::redirect('/admin/dashboard');
        }

        Helpers::render('admin/login', [
            'pageTitle' => 'Admin Sign In',
        ]);
    }

    public function loginSubmit(): void
    {
        Csrf::verifyOrFail();

        $adminModel = new AdminModel();
        if ($adminModel->countAll() === 0) {
            Helpers::redirect('/admin/setup');
        }

        $identifier = Validator::str($_POST['identifier'] ?? '', 160);
        $password = (string) ($_POST['password'] ?? '');
        $ip = Helpers::clientIp();

        $lockRemaining = Auth::isRateLimited($ip, $identifier);
        if ($lockRemaining !== null) {
            $minutes = (int) ceil($lockRemaining / 60);
            Helpers::flash('error', "Too many failed login attempts. Please try again in {$minutes} minute(s).");
            Helpers::redirect('/admin/login');
        }

        if ($identifier === '' || $password === '') {
            Helpers::flash('error', 'Username/Email and password are required.');
            Helpers::redirect('/admin/login');
        }

        $admin = $adminModel->findByIdentifier($identifier);
        if (!$admin || !password_verify($password, (string) $admin['password_hash'])) {
            Auth::recordLoginAttempt($ip, $identifier, false);
            Helpers::flash('error', 'Invalid credentials. Please verify your username/email and password.');
            Helpers::redirect('/admin/login');
        }

        if (password_needs_rehash((string) $admin['password_hash'], PASSWORD_DEFAULT)) {
            $adminModel->updatePassword((int) $admin['id'], $password);
        }

        Auth::recordLoginAttempt($ip, $identifier, true);
        $adminModel->recordLogin((int) $admin['id'], $ip);
        Auth::loginAdmin($admin);

        Helpers::flash('success', 'Signed in successfully.');
        Helpers::redirect('/admin/dashboard');
    }

    public function logout(): void
    {
        Csrf::verifyOrFail();
        Auth::logout();
        Auth::startSession();
        Helpers::flash('success', 'You have been signed out.');
        Helpers::redirect('/admin/login');
    }
}
