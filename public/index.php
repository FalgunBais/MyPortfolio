<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

use App\Config\Env;
use App\Controllers\AdminAuthController;
use App\Controllers\AdminCrudController;
use App\Controllers\AdminDashboardController;
use App\Controllers\PublicController;
use App\Core\Helpers;
use App\Core\Router;

$router = new Router();

// Public Routes
$router->get('/', [PublicController::class, 'home']);
$router->get('/project/{slug}', [PublicController::class, 'projectDetail']);
$router->get('/resume', [PublicController::class, 'downloadResume']);
$router->post('/contact', [PublicController::class, 'submitContact']);
$router->get('/sitemap.xml', [PublicController::class, 'sitemap']);
$router->get('/robots.txt', [PublicController::class, 'robots']);

// Admin Auth & First-Time Setup
$router->get('/admin', [AdminAuthController::class, 'index']);
$router->get('/admin/setup', [AdminAuthController::class, 'setupForm']);
$router->post('/admin/setup', [AdminAuthController::class, 'setupSubmit']);
$router->get('/admin/login', [AdminAuthController::class, 'loginForm']);
$router->post('/admin/login', [AdminAuthController::class, 'loginSubmit']);
$router->post('/admin/logout', [AdminAuthController::class, 'logout']);

// Admin Dashboard
$router->get('/admin/dashboard', [AdminDashboardController::class, 'dashboard']);

// 1. Personal Info
$router->get('/admin/profile', [AdminCrudController::class, 'profile']);
$router->post('/admin/profile', [AdminCrudController::class, 'saveProfile']);

// 2. Hero Section
$router->get('/admin/hero', [AdminCrudController::class, 'hero']);
$router->post('/admin/hero', [AdminCrudController::class, 'saveHero']);

// 3. About Section
$router->get('/admin/about', [AdminCrudController::class, 'about']);
$router->post('/admin/about', [AdminCrudController::class, 'saveAbout']);

// 4. Projects
$router->get('/admin/projects', [AdminCrudController::class, 'projects']);
$router->post('/admin/projects/save', [AdminCrudController::class, 'saveProject']);
$router->post('/admin/projects/delete', [AdminCrudController::class, 'deleteProject']);
$router->post('/admin/projects/delete-image', [AdminCrudController::class, 'deleteProjectGalleryImage']);
$router->post('/admin/projects/toggle', [AdminCrudController::class, 'toggleProject']);
$router->post('/admin/projects/reorder', [AdminCrudController::class, 'reorderProjects']);

// 5. Skills
$router->get('/admin/skills', [AdminCrudController::class, 'skills']);
$router->post('/admin/skills/category/save', [AdminCrudController::class, 'saveSkillCategory']);
$router->post('/admin/skills/category/delete', [AdminCrudController::class, 'deleteSkillCategory']);
$router->post('/admin/skills/save', [AdminCrudController::class, 'saveSkill']);
$router->post('/admin/skills/delete', [AdminCrudController::class, 'deleteSkill']);

// 6. Experience
$router->get('/admin/experience', [AdminCrudController::class, 'experience']);
$router->post('/admin/experience/save', [AdminCrudController::class, 'saveExperience']);
$router->post('/admin/experience/delete', [AdminCrudController::class, 'deleteExperience']);

// 7. Education
$router->get('/admin/education', [AdminCrudController::class, 'education']);
$router->post('/admin/education/save', [AdminCrudController::class, 'saveEducation']);
$router->post('/admin/education/delete', [AdminCrudController::class, 'deleteEducation']);

// 8. Certifications
$router->get('/admin/certifications', [AdminCrudController::class, 'certifications']);
$router->post('/admin/certifications/save', [AdminCrudController::class, 'saveCertification']);
$router->post('/admin/certifications/delete', [AdminCrudController::class, 'deleteCertification']);

// 9. Achievements
$router->get('/admin/achievements', [AdminCrudController::class, 'achievements']);
$router->post('/admin/achievements/save', [AdminCrudController::class, 'saveAchievement']);
$router->post('/admin/achievements/delete', [AdminCrudController::class, 'deleteAchievement']);

// 10. Social Media Links
$router->get('/admin/social-links', [AdminCrudController::class, 'socialLinks']);
$router->post('/admin/social-links/save', [AdminCrudController::class, 'saveSocialLink']);
$router->post('/admin/social-links/delete', [AdminCrudController::class, 'deleteSocialLink']);

// 11. Contact Messages
$router->get('/admin/messages', [AdminCrudController::class, 'messages']);
$router->post('/admin/messages/action', [AdminCrudController::class, 'messageAction']);

// 12. Resume Management
$router->get('/admin/resume', [AdminCrudController::class, 'resume']);
$router->post('/admin/resume/upload', [AdminCrudController::class, 'saveResume']);
$router->post('/admin/resume/delete', [AdminCrudController::class, 'deleteResume']);

// 13. Website Customization
$router->get('/admin/settings', [AdminCrudController::class, 'settings']);
$router->post('/admin/settings', [AdminCrudController::class, 'saveSettings']);
$router->post('/admin/settings/toggle-section', [AdminCrudController::class, 'toggleSection']);

// 14. Account Settings
$router->get('/admin/account', [AdminCrudController::class, 'account']);
$router->post('/admin/account/update', [AdminCrudController::class, 'saveAccount']);
$router->post('/admin/account/password', [AdminCrudController::class, 'changePassword']);

// 15. SEO Settings
$router->get('/admin/seo', [AdminCrudController::class, 'seo']);
$router->post('/admin/seo', [AdminCrudController::class, 'saveSeo']);

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $router->dispatch($method, $uriPath, static function (): void {
        (new PublicController())->notFound();
    });
} catch (\Throwable $e) {
    error_log('Application error: ' . $e->getMessage());
    http_response_code(500);
    if (Env::bool('APP_DEBUG', false)) {
        echo '<h1>Application Error</h1><p>' . Helpers::e($e->getMessage()) . '</p>';
    } else {
        echo '<h1>500 — Internal Server Error</h1><p>Something went wrong. Please try again shortly.</p>';
    }
}
