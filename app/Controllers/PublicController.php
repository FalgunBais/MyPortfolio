<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Helpers;
use App\Core\Validator;
use App\Models\AchievementModel;
use App\Models\CertificationModel;
use App\Models\ContactModel;
use App\Models\EducationModel;
use App\Models\ExperienceModel;
use App\Models\ProfileModel;
use App\Models\ProjectModel;
use App\Models\SettingsModel;
use App\Models\SkillModel;
use App\Models\SocialLinkModel;

/**
 * Public-facing portfolio controller.
 */
final class PublicController
{
    public function home(): void
    {
        $settingsModel = new SettingsModel();
        $profile = (new ProfileModel())->get();
        $siteSettings = $settingsModel->getSiteSettings();
        $seo = $settingsModel->getSeoSettings();
        $sections = $settingsModel->getSections();
        $sectionsMap = $settingsModel->getSectionsMap();

        $skillCategories = (new SkillModel())->getSkillsWithCategories(true);
        $projects = (new ProjectModel())->all(true);
        $experiences = (new ExperienceModel())->all(true);
        $education = (new EducationModel())->all(true);
        $certifications = (new CertificationModel())->all(true);
        $achievements = (new AchievementModel())->all(true);
        $socialLinks = (new SocialLinkModel())->all(true);

        $categories = [];
        foreach ($projects as $p) {
            $cat = trim((string) ($p['category'] ?? ''));
            if ($cat !== '' && !in_array($cat, $categories, true)) {
                $categories[] = $cat;
            }
        }

        Helpers::render('public/home', [
            'profile' => $profile,
            'siteSettings' => $siteSettings,
            'seo' => $seo,
            'sections' => $sections,
            'sectionsMap' => $sectionsMap,
            'skillCategories' => $skillCategories,
            'projects' => $projects,
            'projectCategories' => $categories,
            'experiences' => $experiences,
            'education' => $education,
            'certifications' => $certifications,
            'achievements' => $achievements,
            'socialLinks' => $socialLinks,
            'pageTitle' => $seo['meta_title'] ?: ($profile['full_name'] . ' — Portfolio'),
            'pageDescription' => $seo['meta_description'] ?: ($profile['tagline'] ?? ''),
            'renderedAt' => time(),
        ], 'public');
    }

    public function projectDetail(array $params): void
    {
        $slug = (string) ($params['slug'] ?? '');
        $projectModel = new ProjectModel();
        $project = $projectModel->findBySlug($slug, true);

        if (!$project) {
            $this->notFound();
            return;
        }

        $settingsModel = new SettingsModel();
        $profile = (new ProfileModel())->get();
        $siteSettings = $settingsModel->getSiteSettings();
        $seo = $settingsModel->getSeoSettings();
        $sections = $settingsModel->getSections();
        $socialLinks = (new SocialLinkModel())->all(true);

        $allProjects = $projectModel->all(true);
        $relatedProjects = array_values(array_filter(
            $allProjects,
            static fn($item) => (int) $item['id'] !== (int) $project['id']
        ));
        $relatedProjects = array_slice($relatedProjects, 0, 2);

        Helpers::render('public/project', [
            'profile' => $profile,
            'siteSettings' => $siteSettings,
            'seo' => $seo,
            'sections' => $sections,
            'socialLinks' => $socialLinks,
            'project' => $project,
            'relatedProjects' => $relatedProjects,
            'pageTitle' => $project['title'] . ' — ' . ($profile['full_name'] ?? 'Portfolio'),
            'pageDescription' => $project['short_description'] ?? '',
            'ogImageOverride' => $project['thumbnail_path'] ?? null,
        ], 'public');
    }

    public function downloadResume(): void
    {
        $profile = (new ProfileModel())->get();
        $resumePath = (string) ($profile['resume_path'] ?? '');

        if ($resumePath === '') {
            $this->notFound('Resume PDF has not been uploaded yet. Upload one in Control Center > Resume Management.');
            return;
        }

        $fullPath = PUBLIC_ROOT . '/' . ltrim($resumePath, '/');
        if (!is_file($fullPath)) {
            $this->notFound('Resume file is unavailable.');
            return;
        }

        $downloadName = preg_replace('/[^a-zA-Z0-9._-]/', '_', (string) ($profile['resume_original_name'] ?: 'Falgun_Singh_Bais_Resume.pdf'));
        if (!str_ends_with(strtolower($downloadName), '.pdf')) {
            $downloadName .= '.pdf';
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $downloadName . '"');
        header('Content-Length: ' . (string) filesize($fullPath));
        header('Cache-Control: private, max-age=0, must-revalidate');
        readfile($fullPath);
        exit;
    }

    public function submitContact(): void
    {
        $isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');

        Csrf::verifyOrFail();

        // Honeypot anti-spam trap (field must stay empty)
        $honeypot = trim((string) ($_POST['website_url'] ?? ''));
        if ($honeypot !== '') {
            if ($isAjax) {
                Helpers::json(['ok' => true, 'message' => 'Thank you! Your message has been received.']);
            }
            Helpers::flash('success', 'Thank you! Your message has been received.');
            Helpers::redirect('/#contact');
        }

        // Minimum form dwell time check (prevents instant automated bots)
        $renderedAt = (int) ($_POST['_form_rendered_at'] ?? 0);
        if ($renderedAt > 0 && (time() - $renderedAt) < 2) {
            $msg = 'Please take a moment before submitting the form.';
            if ($isAjax) {
                Helpers::json(['ok' => false, 'error' => $msg], 429);
            }
            Helpers::flash('error', $msg);
            Helpers::redirect('/#contact');
        }

        $ip = Helpers::clientIp();
        $contactModel = new ContactModel();
        if ($contactModel->recentFromIpCount($ip, 600) >= 4) {
            $msg = 'Too many messages sent recently. Please wait a few minutes before sending another.';
            if ($isAjax) {
                Helpers::json(['ok' => false, 'error' => $msg], 429);
            }
            Helpers::flash('error', $msg);
            Helpers::redirect('/#contact');
        }

        $errors = [];
        $name = Validator::required(Validator::str($_POST['sender_name'] ?? '', 120), 'Name', $errors);
        $email = Validator::email(Validator::str($_POST['sender_email'] ?? '', 160), 'Email', $errors, true);
        $subject = Validator::required(Validator::str($_POST['subject'] ?? '', 200), 'Subject', $errors);
        $message = Validator::required(Validator::str($_POST['message'] ?? '', 4000), 'Message', $errors);

        if (mb_strlen($message) < 10) {
            $errors[] = 'Message must be at least 10 characters long.';
        }

        if (!empty($errors)) {
            $errMsg = implode(' ', $errors);
            if ($isAjax) {
                Helpers::json(['ok' => false, 'error' => $errMsg], 422);
            }
            Helpers::flash('error', $errMsg);
            Helpers::redirect('/#contact');
        }

        $contactModel->create([
            'sender_name' => $name,
            'sender_email' => $email,
            'subject' => $subject,
            'message' => $message,
            'ip_address' => $ip,
            'user_agent' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 250),
        ]);

        if ($isAjax) {
            Helpers::json([
                'ok' => true,
                'message' => 'Message sent successfully! Thank you for reaching out.',
                'csrf_token' => Csrf::token(),
            ]);
        }

        Helpers::flash('success', 'Message sent successfully! Thank you for reaching out.');
        Helpers::redirect('/#contact');
    }

    public function sitemap(): void
    {
        $projects = (new ProjectModel())->all(true);
        $seo = (new SettingsModel())->getSeoSettings();
        $base = rtrim((string) ($seo['canonical_base_url'] ?: Helpers::absoluteUrl('/')), '/');

        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        echo "  <url>\n";
        echo '    <loc>' . Helpers::e($base . '/') . "</loc>\n";
        echo '    <lastmod>' . date('Y-m-d') . "</lastmod>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>1.0</priority>\n";
        echo "  </url>\n";

        foreach ($projects as $project) {
            $lastmod = !empty($project['updated_at']) ? date('Y-m-d', strtotime((string) $project['updated_at'])) : date('Y-m-d');
            echo "  <url>\n";
            echo '    <loc>' . Helpers::e($base . '/project/' . $project['slug']) . "</loc>\n";
            echo '    <lastmod>' . $lastmod . "</lastmod>\n";
            echo "    <changefreq>monthly</changefreq>\n";
            echo "    <priority>0.8</priority>\n";
            echo "  </url>\n";
        }
        echo '</urlset>';
        exit;
    }

    public function robots(): void
    {
        $seo = (new SettingsModel())->getSeoSettings();
        $allowIndex = (int) ($seo['robots_index'] ?? 1) === 1;
        $base = rtrim((string) ($seo['canonical_base_url'] ?: Helpers::absoluteUrl('/')), '/');

        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\n";
        if ($allowIndex) {
            echo "Allow: /\n";
            echo "Disallow: /admin\n";
            echo "Disallow: /admin/\n";
        } else {
            echo "Disallow: /\n";
        }
        echo 'Sitemap: ' . $base . "/sitemap.xml\n";
        exit;
    }

    public function notFound(?string $customMessage = null): void
    {
        http_response_code(404);
        $settingsModel = new SettingsModel();
        $profile = (new ProfileModel())->get();
        $siteSettings = $settingsModel->getSiteSettings();
        $seo = $settingsModel->getSeoSettings();
        $sections = $settingsModel->getSections();
        $socialLinks = (new SocialLinkModel())->all(true);

        Helpers::render('public/404', [
            'profile' => $profile,
            'siteSettings' => $siteSettings,
            'seo' => $seo,
            'sections' => $sections,
            'socialLinks' => $socialLinks,
            'customMessage' => $customMessage ?? 'The page you are looking for could not be found or has been moved.',
            'pageTitle' => '404 — Page Not Found | ' . ($profile['full_name'] ?? 'Portfolio'),
            'pageDescription' => 'Page not found.',
        ], 'public');
    }
}
