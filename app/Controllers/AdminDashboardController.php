<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helpers;
use App\Models\AchievementModel;
use App\Models\CertificationModel;
use App\Models\ContactModel;
use App\Models\EducationModel;
use App\Models\ExperienceModel;
use App\Models\MediaModel;
use App\Models\ProfileModel;
use App\Models\ProjectModel;
use App\Models\SettingsModel;
use App\Models\SkillModel;

/**
 * Admin dashboard overview with real database stats, recent messages, and quick controls.
 */
final class AdminDashboardController
{
    public function dashboard(): void
    {
        Auth::requireSetupOrAuth();

        $projectModel = new ProjectModel();
        $skillModel = new SkillModel();
        $contactModel = new ContactModel();
        $settingsModel = new SettingsModel();

        $stats = [
            'projects_total' => $projectModel->countAll(),
            'projects_visible' => $projectModel->countVisible(),
            'skills_total' => $skillModel->countSkills(),
            'messages_total' => $contactModel->countAll(),
            'messages_unread' => $contactModel->countUnread(),
            'experiences_total' => count((new ExperienceModel())->all(false)),
            'education_total' => count((new EducationModel())->all(false)),
            'certifications_total' => count((new CertificationModel())->all(false)),
            'achievements_total' => count((new AchievementModel())->all(false)),
            'media_total' => (new MediaModel())->countAll(),
        ];

        Helpers::render('admin/dashboard', [
            'pageTitle' => 'Dashboard Overview',
            'activeNav' => 'dashboard',
            'admin' => Auth::admin(),
            'profile' => (new ProfileModel())->get(),
            'siteSettings' => $settingsModel->getSiteSettings(),
            'sections' => $settingsModel->getSections(),
            'stats' => $stats,
            'recentMessages' => $contactModel->recent(5),
            'unreadCount' => $stats['messages_unread'],
        ], 'admin');
    }
}
