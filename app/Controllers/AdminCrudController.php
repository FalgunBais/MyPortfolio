<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Helpers;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\AchievementModel;
use App\Models\AdminModel;
use App\Models\CertificationModel;
use App\Models\ContactModel;
use App\Models\EducationModel;
use App\Models\ExperienceModel;
use App\Models\MediaModel;
use App\Models\ProfileModel;
use App\Models\ProjectModel;
use App\Models\SettingsModel;
use App\Models\SkillModel;
use App\Models\SocialLinkModel;
use InvalidArgumentException;

/**
 * Handles all 15 admin CRUD and configuration sections.
 */
final class AdminCrudController
{
    private function baseViewData(string $activeNav, string $title): array
    {
        return [
            'pageTitle' => $title,
            'activeNav' => $activeNav,
            'admin' => Auth::admin(),
            'siteSettings' => (new SettingsModel())->getSiteSettings(),
            'unreadCount' => (new ContactModel())->countUnread(),
        ];
    }

    // ------------------------------------------------------------------------
    // 1. Personal Information
    // ------------------------------------------------------------------------
    public function profile(): void
    {
        Auth::requireSetupOrAuth();
        Helpers::render('admin/profile', array_merge($this->baseViewData('profile', 'Personal Information'), [
            'profile' => (new ProfileModel())->get(),
        ]), 'admin');
    }

    public function saveProfile(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $profileModel = new ProfileModel();
        $mediaModel = new MediaModel();
        $profile = $profileModel->get();
        $id = (int) $profile['id'];

        $errors = [];
        $fullName = Validator::required(Validator::str($_POST['full_name'] ?? '', 150), 'Full Name', $errors);
        $heroDisplayName = Validator::str($_POST['hero_display_name'] ?? ($profile['hero_display_name'] ?? 'FALGUN BAIS'), 100) ?: 'FALGUN BAIS';
        $title = Validator::required(Validator::str($_POST['professional_title'] ?? '', 200), 'Professional Title', $errors);
        $university = Validator::str($_POST['university'] ?? '', 180);
        $gradYearRaw = trim((string) ($_POST['graduation_year'] ?? ''));
        $gradYear = $gradYearRaw !== '' ? Validator::intRange($gradYearRaw, 1980, 2050, 2027) : null;
        $location = Validator::str($_POST['location'] ?? '', 120);
        $email = Validator::email(Validator::str($_POST['email'] ?? '', 160), 'Email', $errors, false);
        $phone = Validator::str($_POST['phone'] ?? '', 40);
        $availabilityText = Validator::str($_POST['availability_text'] ?? '', 120);
        $isAvailable = Validator::boolFlag($_POST['is_available'] ?? 0);

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect('/admin/profile');
        }

        $profileModel->updatePersonal($id, [
            'full_name' => $fullName,
            'hero_display_name' => $heroDisplayName,
            'professional_title' => $title,
            'university' => $university,
            'graduation_year' => $gradYear,
            'location' => $location,
            'email' => $email,
            'phone' => $phone,
            'availability_text' => $availabilityText,
            'is_available' => $isAvailable,
        ]);

        if (!empty($_POST['remove_avatar'])) {
            $oldId = !empty($profile['avatar_media_id']) ? (int) $profile['avatar_media_id'] : null;
            $profileModel->setMediaField($id, 'avatar_media_id', null);
            $mediaModel->deleteById($oldId);
        } elseif (!empty($_FILES['avatar_image']) && Uploader::hasUpload($_FILES['avatar_image'])) {
            try {
                $uploaded = Uploader::uploadImage($_FILES['avatar_image'], 'avatars');
                $newMediaId = $mediaModel->create($uploaded, $fullName . ' profile photograph');
                $oldId = !empty($profile['avatar_media_id']) ? (int) $profile['avatar_media_id'] : null;
                $profileModel->setMediaField($id, 'avatar_media_id', $newMediaId);
                if ($oldId) {
                    $mediaModel->deleteById($oldId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('error', 'Avatar upload error: ' . $e->getMessage());
                Helpers::redirect('/admin/profile');
            }
        }

        Helpers::flash('success', 'Personal information updated.');
        Helpers::redirect('/admin/profile');
    }

    // ------------------------------------------------------------------------
    // 2. Hero Section & Background Media
    // ------------------------------------------------------------------------
    public function hero(): void
    {
        Auth::requireSetupOrAuth();
        Helpers::render('admin/hero', array_merge($this->baseViewData('hero', 'Hero & Background'), [
            'profile' => (new ProfileModel())->get(),
        ]), 'admin');
    }

    public function saveHero(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $profileModel = new ProfileModel();
        $settingsModel = new SettingsModel();
        $mediaModel = new MediaModel();
        $profile = $profileModel->get();
        $settings = $settingsModel->getSiteSettings();
        $settingsId = (int) $settings['id'];

        $rolesRaw = (string) ($_POST['animated_titles'] ?? '');
        $roles = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rolesRaw) ?: [])));

        $profileModel->updateHero((int) $profile['id'], [
            'hero_display_name' => Validator::str($_POST['hero_display_name'] ?? 'FALGUN BAIS', 100) ?: 'FALGUN BAIS',
            'tagline' => Validator::str($_POST['tagline'] ?? '', 255),
            'animated_titles' => json_encode($roles, JSON_UNESCAPED_UNICODE),
            'hero_intro' => Validator::str($_POST['hero_intro'] ?? '', 2000),
            'hero_cta_primary_text' => Validator::str($_POST['hero_cta_primary_text'] ?? 'Explore Portfolio', 80) ?: 'Explore Portfolio',
            'hero_cta_secondary_text' => Validator::str($_POST['hero_cta_secondary_text'] ?? 'Download Resume', 80) ?: 'Download Resume',
            'availability_text' => Validator::str($_POST['availability_text'] ?? '', 120),
            'is_available' => Validator::boolFlag($_POST['is_available'] ?? 0),
        ]);

        $bgType = in_array($_POST['hero_bg_type'] ?? '', ['artwork', 'image', 'video'], true)
            ? $_POST['hero_bg_type']
            : ($settings['hero_bg_type'] ?? 'artwork');
        $overlayOpacity = Validator::intRange($_POST['hero_overlay_opacity'] ?? 45, 0, 90, 45);
        $settingsModel->updateHeroVisuals($settingsId, $bgType, $overlayOpacity);

        if (!empty($_POST['remove_hero_bg'])) {
            $oldBgId = !empty($settings['hero_bg_media_id']) ? (int) $settings['hero_bg_media_id'] : null;
            $settingsModel->setMediaColumn($settingsId, 'hero_bg_media_id', null);
            $settingsModel->updateHeroVisuals($settingsId, 'artwork', $overlayOpacity);
            $mediaModel->deleteById($oldBgId);
        } elseif (!empty($_FILES['hero_bg_file']) && Uploader::hasUpload($_FILES['hero_bg_file'])) {
            try {
                $ext = strtolower(pathinfo((string) ($_FILES['hero_bg_file']['name'] ?? ''), PATHINFO_EXTENSION));
                if (in_array($ext, ['mp4', 'webm'], true)) {
                    $uploaded = Uploader::uploadVideo($_FILES['hero_bg_file'], 'backgrounds');
                    $newBgType = 'video';
                } else {
                    $uploaded = Uploader::uploadImage($_FILES['hero_bg_file'], 'backgrounds');
                    $newBgType = 'image';
                }
                $newId = $mediaModel->create($uploaded, 'Hero background media');
                $oldBgId = !empty($settings['hero_bg_media_id']) ? (int) $settings['hero_bg_media_id'] : null;
                $settingsModel->setMediaColumn($settingsId, 'hero_bg_media_id', $newId);
                $settingsModel->updateHeroVisuals($settingsId, $newBgType, $overlayOpacity);
                if ($oldBgId) {
                    $mediaModel->deleteById($oldBgId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('error', 'Hero background upload error: ' . $e->getMessage());
                Helpers::redirect('/admin/hero');
            }
        }

        Helpers::flash('success', 'Hero section and background updated.');
        Helpers::redirect('/admin/hero');
    }

    // ------------------------------------------------------------------------
    // 3. About Section
    // ------------------------------------------------------------------------
    public function about(): void
    {
        Auth::requireSetupOrAuth();
        Helpers::render('admin/about', array_merge($this->baseViewData('about', 'About Section'), [
            'profile' => (new ProfileModel())->get(),
        ]), 'admin');
    }

    public function saveAbout(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $profileModel = new ProfileModel();
        $mediaModel = new MediaModel();
        $profile = $profileModel->get();
        $id = (int) $profile['id'];

        $interests = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($_POST['about_interests'] ?? '')) ?: [])));
        $highlights = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($_POST['about_highlights'] ?? '')) ?: [])));

        $profileModel->updateAbout($id, [
            'about_heading' => Validator::str($_POST['about_heading'] ?? '', 160),
            'about_bio' => Validator::str($_POST['about_bio'] ?? '', 5000),
            'about_interests' => json_encode($interests, JSON_UNESCAPED_UNICODE),
            'about_highlights' => json_encode($highlights, JSON_UNESCAPED_UNICODE),
            'stat_one_value' => Validator::str($_POST['stat_one_value'] ?? '', 40),
            'stat_one_label' => Validator::str($_POST['stat_one_label'] ?? '', 80),
            'stat_two_value' => Validator::str($_POST['stat_two_value'] ?? '', 40),
            'stat_two_label' => Validator::str($_POST['stat_two_label'] ?? '', 80),
            'stat_three_value' => Validator::str($_POST['stat_three_value'] ?? '', 40),
            'stat_three_label' => Validator::str($_POST['stat_three_label'] ?? '', 80),
        ]);

        if (!empty($_POST['remove_about_image'])) {
            $oldId = !empty($profile['about_media_id']) ? (int) $profile['about_media_id'] : null;
            $profileModel->setMediaField($id, 'about_media_id', null);
            $mediaModel->deleteById($oldId);
        } elseif (!empty($_FILES['about_image']) && Uploader::hasUpload($_FILES['about_image'])) {
            try {
                $uploaded = Uploader::uploadImage($_FILES['about_image'], 'avatars');
                $newMediaId = $mediaModel->create($uploaded, ($profile['full_name'] ?? 'Profile') . ' about image');
                $oldId = !empty($profile['about_media_id']) ? (int) $profile['about_media_id'] : null;
                $profileModel->setMediaField($id, 'about_media_id', $newMediaId);
                if ($oldId) {
                    $mediaModel->deleteById($oldId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('error', 'About image upload error: ' . $e->getMessage());
                Helpers::redirect('/admin/about');
            }
        }

        Helpers::flash('success', 'About section updated.');
        Helpers::redirect('/admin/about');
    }

    // ------------------------------------------------------------------------
    // 4. Projects
    // ------------------------------------------------------------------------
    public function projects(): void
    {
        Auth::requireSetupOrAuth();
        $projectModel = new ProjectModel();
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
        $editing = $editId > 0 ? $projectModel->findById($editId) : null;

        Helpers::render('admin/projects', array_merge($this->baseViewData('projects', 'Manage Projects'), [
            'projects' => $projectModel->all(false),
            'editing' => $editing,
        ]), 'admin');
    }

    public function saveProject(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $projectModel = new ProjectModel();
        $mediaModel = new MediaModel();
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? $projectModel->findById($id) : null;

        $errors = [];
        $title = Validator::required(Validator::str($_POST['title'] ?? '', 160), 'Project Title', $errors);
        $shortDesc = Validator::required(Validator::str($_POST['short_description'] ?? '', 320), 'Short Description', $errors);
        $fullDesc = Validator::str($_POST['full_description'] ?? '', 10000);
        $category = Validator::required(Validator::str($_POST['category'] ?? '', 80), 'Category', $errors);
        $slug = Validator::str($_POST['slug'] ?? '', 180);
        $githubUrl = Validator::url(Validator::str($_POST['github_url'] ?? '', 255), 'GitHub URL', $errors, false);
        $liveUrl = Validator::url(Validator::str($_POST['live_url'] ?? '', 255), 'Live Demo URL', $errors, false);
        $isFeatured = Validator::boolFlag($_POST['is_featured'] ?? 0);
        $isVisible = Validator::boolFlag($_POST['is_visible'] ?? 0);
        $displayOrder = Validator::intRange($_POST['display_order'] ?? 0, 0, 9999, 0);

        $techRaw = (string) ($_POST['technologies'] ?? '');
        $technologies = array_values(array_filter(array_map('trim', explode(',', $techRaw))));

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect($id > 0 ? '/admin/projects?edit=' . $id : '/admin/projects');
        }

        $thumbnailId = $existing ? ($existing['thumbnail_media_id'] ? (int) $existing['thumbnail_media_id'] : null) : null;

        if ($existing && !empty($_POST['remove_thumbnail'])) {
            $projectModel->setThumbnail($id, null);
            $mediaModel->deleteById($thumbnailId);
            $thumbnailId = null;
        } elseif (!empty($_FILES['thumbnail']) && Uploader::hasUpload($_FILES['thumbnail'])) {
            try {
                $uploaded = Uploader::uploadImage($_FILES['thumbnail'], 'projects');
                $newThumbId = $mediaModel->create($uploaded, $title . ' thumbnail');
                $oldThumbId = $thumbnailId;
                $thumbnailId = $newThumbId;
                if ($existing && $oldThumbId) {
                    $projectModel->setThumbnail($id, $newThumbId);
                    $mediaModel->deleteById($oldThumbId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('error', 'Thumbnail upload error: ' . $e->getMessage());
                Helpers::redirect($id > 0 ? '/admin/projects?edit=' . $id : '/admin/projects');
            }
        }

        $payload = [
            'title' => $title,
            'slug' => $slug,
            'short_description' => $shortDesc,
            'full_description' => $fullDesc,
            'category' => $category,
            'thumbnail_media_id' => $thumbnailId,
            'github_url' => $githubUrl,
            'live_url' => $liveUrl,
            'is_featured' => $isFeatured,
            'is_visible' => $isVisible,
            'display_order' => $displayOrder,
        ];

        if ($existing) {
            $projectModel->update($id, $payload, $technologies);
            $projectModel->setThumbnail($id, $thumbnailId);
            $projectId = $id;
        } else {
            $projectId = $projectModel->create($payload, $technologies);
        }

        // Handle multiple gallery screenshots
        if (!empty($_FILES['gallery']['name']) && is_array($_FILES['gallery']['name'])) {
            $count = count($_FILES['gallery']['name']);
            $caption = Validator::str($_POST['gallery_caption'] ?? '', 255);
            for ($i = 0; $i < $count; $i++) {
                $file = [
                    'name' => $_FILES['gallery']['name'][$i] ?? '',
                    'type' => $_FILES['gallery']['type'][$i] ?? '',
                    'tmp_name' => $_FILES['gallery']['tmp_name'][$i] ?? '',
                    'error' => $_FILES['gallery']['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                    'size' => $_FILES['gallery']['size'][$i] ?? 0,
                ];
                if (!Uploader::hasUpload($file)) {
                    continue;
                }
                try {
                    $uploaded = Uploader::uploadImage($file, 'projects');
                    $mid = $mediaModel->create($uploaded, $title . ' screenshot');
                    $projectModel->addGalleryImage($projectId, $mid, $caption, $i + 1);
                } catch (InvalidArgumentException $e) {
                    Helpers::flash('warning', 'One screenshot skipped: ' . $e->getMessage());
                }
            }
        }

        Helpers::flash('success', $existing ? 'Project updated.' : 'Project created.');
        Helpers::redirect('/admin/projects?edit=' . $projectId);
    }

    public function deleteProject(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $id = (int) ($_POST['id'] ?? 0);
        $projectModel = new ProjectModel();
        $mediaModel = new MediaModel();
        $deleted = $projectModel->delete($id);

        if ($deleted) {
            if (!empty($deleted['thumbnail_media_id'])) {
                $mediaModel->deleteById((int) $deleted['thumbnail_media_id']);
            }
            foreach ($deleted['images'] ?? [] as $img) {
                $mediaModel->deleteById((int) $img['media_id']);
            }
            Helpers::flash('success', 'Project deleted.');
        }

        Helpers::redirect('/admin/projects');
    }

    public function deleteProjectGalleryImage(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $imageId = (int) ($_POST['image_id'] ?? 0);
        $projectId = (int) ($_POST['project_id'] ?? 0);

        $projectModel = new ProjectModel();
        $img = $projectModel->findGalleryImage($imageId);
        if ($img) {
            $projectModel->removeGalleryImage($imageId);
            (new MediaModel())->deleteById((int) $img['media_id']);
            Helpers::flash('success', 'Screenshot removed.');
        }

        Helpers::redirect('/admin/projects?edit=' . $projectId);
    }

    public function toggleProject(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $id = (int) ($_POST['id'] ?? 0);
        $field = (string) ($_POST['field'] ?? 'is_visible');
        $value = (int) ($_POST['value'] ?? 0);
        (new ProjectModel())->toggleFlag($id, $field, $value);

        Helpers::json(['ok' => true]);
    }

    public function reorderProjects(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $raw = file_get_contents('php://input');
        $decoded = json_decode((string) $raw, true);
        $ids = is_array($decoded['ids'] ?? null) ? $decoded['ids'] : ($_POST['ids'] ?? []);
        if (!is_array($ids)) {
            Helpers::json(['ok' => false, 'error' => 'Invalid order payload'], 400);
        }

        (new ProjectModel())->updateOrder($ids);
        Helpers::json(['ok' => true]);
    }

    // ------------------------------------------------------------------------
    // 5. Skills & Categories
    // ------------------------------------------------------------------------
    public function skills(): void
    {
        Auth::requireSetupOrAuth();
        $skillModel = new SkillModel();

        Helpers::render('admin/skills', array_merge($this->baseViewData('skills', 'Technical Skills'), [
            'categories' => $skillModel->getSkillsWithCategories(false),
            'allCategories' => $skillModel->getCategories(false),
        ]), 'admin');
    }

    public function saveSkillCategory(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $errors = [];
        $id = (int) ($_POST['id'] ?? 0);
        $name = Validator::required(Validator::str($_POST['name'] ?? '', 100), 'Category Name', $errors);
        $icon = Validator::str($_POST['icon'] ?? 'layers', 60) ?: 'layers';
        $description = Validator::str($_POST['description'] ?? '', 255);
        $order = Validator::intRange($_POST['display_order'] ?? 0, 0, 999, 0);
        $visible = Validator::boolFlag($_POST['is_visible'] ?? 1);

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect('/admin/skills');
        }

        $model = new SkillModel();
        $data = [
            'name' => $name,
            'icon' => $icon,
            'description' => $description,
            'display_order' => $order,
            'is_visible' => $visible,
        ];

        if ($id > 0) {
            $model->updateCategory($id, $data);
            Helpers::flash('success', 'Skill category updated.');
        } else {
            $model->createCategory($data);
            Helpers::flash('success', 'Skill category added.');
        }
        Helpers::redirect('/admin/skills');
    }

    public function deleteSkillCategory(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();
        (new SkillModel())->deleteCategory((int) ($_POST['id'] ?? 0));
        Helpers::flash('success', 'Skill category and its skills removed.');
        Helpers::redirect('/admin/skills');
    }

    public function saveSkill(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $errors = [];
        $id = (int) ($_POST['id'] ?? 0);
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $name = Validator::required(Validator::str($_POST['name'] ?? '', 100), 'Skill Name', $errors);
        if ($categoryId <= 0) {
            $errors[] = 'Skill category is required.';
        }

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect('/admin/skills');
        }

        $model = new SkillModel();
        $data = [
            'category_id' => $categoryId,
            'name' => $name,
            'icon' => Validator::str($_POST['icon'] ?? 'code-2', 60) ?: 'code-2',
            'proficiency' => Validator::intRange($_POST['proficiency'] ?? 80, 0, 100, 80),
            'display_order' => Validator::intRange($_POST['display_order'] ?? 0, 0, 999, 0),
            'is_visible' => Validator::boolFlag($_POST['is_visible'] ?? 1),
        ];

        if ($id > 0) {
            $model->updateSkill($id, $data);
            Helpers::flash('success', 'Skill updated.');
        } else {
            $model->createSkill($data);
            Helpers::flash('success', 'Skill added.');
        }
        Helpers::redirect('/admin/skills');
    }

    public function deleteSkill(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();
        (new SkillModel())->deleteSkill((int) ($_POST['id'] ?? 0));
        Helpers::flash('success', 'Skill deleted.');
        Helpers::redirect('/admin/skills');
    }

    // ------------------------------------------------------------------------
    // 6. Experience
    // ------------------------------------------------------------------------
    public function experience(): void
    {
        Auth::requireSetupOrAuth();
        $model = new ExperienceModel();
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;

        Helpers::render('admin/experience', array_merge($this->baseViewData('experience', 'Experience'), [
            'experiences' => $model->all(false),
            'editing' => $editId > 0 ? $model->findById($editId) : null,
        ]), 'admin');
    }

    public function saveExperience(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $model = new ExperienceModel();
        $mediaModel = new MediaModel();
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? $model->findById($id) : null;

        $errors = [];
        $role = Validator::required(Validator::str($_POST['role_title'] ?? '', 160), 'Role Title', $errors);
        $org = Validator::required(Validator::str($_POST['organization'] ?? '', 160), 'Organization', $errors);
        $start = Validator::required(Validator::str($_POST['start_date'] ?? '', 40), 'Start Date', $errors);

        $type = (string) ($_POST['experience_type'] ?? 'internship');
        if (!in_array($type, ['internship', 'work', 'leadership', 'volunteering'], true)) {
            $type = 'internship';
        }

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect('/admin/experience');
        }

        $logoId = $existing && !empty($existing['logo_media_id']) ? (int) $existing['logo_media_id'] : null;

        if ($existing && !empty($_POST['remove_logo'])) {
            $model->setLogo($id, null);
            $mediaModel->deleteById($logoId);
            $logoId = null;
        } elseif (!empty($_FILES['logo']) && Uploader::hasUpload($_FILES['logo'])) {
            try {
                $uploaded = Uploader::uploadImage($_FILES['logo'], 'logos');
                $newLogoId = $mediaModel->create($uploaded, $org . ' logo');
                $oldLogoId = $logoId;
                $logoId = $newLogoId;
                if ($existing && $oldLogoId) {
                    $model->setLogo($id, $newLogoId);
                    $mediaModel->deleteById($oldLogoId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('error', 'Logo upload error: ' . $e->getMessage());
                Helpers::redirect('/admin/experience');
            }
        }

        $data = [
            'role_title' => $role,
            'organization' => $org,
            'experience_type' => $type,
            'location' => Validator::str($_POST['location'] ?? '', 120),
            'logo_media_id' => $logoId,
            'start_date' => $start,
            'end_date' => Validator::str($_POST['end_date'] ?? '', 40),
            'is_current' => Validator::boolFlag($_POST['is_current'] ?? 0),
            'description' => Validator::str($_POST['description'] ?? '', 4000),
            'achievements' => Validator::str($_POST['achievements'] ?? '', 4000),
            'display_order' => Validator::intRange($_POST['display_order'] ?? 0, 0, 999, 0),
            'is_visible' => Validator::boolFlag($_POST['is_visible'] ?? 1),
        ];

        if ($existing) {
            $model->update($id, $data);
            $model->setLogo($id, $logoId);
            Helpers::flash('success', 'Experience entry updated.');
        } else {
            $model->create($data);
            Helpers::flash('success', 'Experience entry added.');
        }

        Helpers::redirect('/admin/experience');
    }

    public function deleteExperience(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();
        $deleted = (new ExperienceModel())->delete((int) ($_POST['id'] ?? 0));
        if ($deleted && !empty($deleted['logo_media_id'])) {
            (new MediaModel())->deleteById((int) $deleted['logo_media_id']);
        }
        Helpers::flash('success', 'Experience entry deleted.');
        Helpers::redirect('/admin/experience');
    }

    // ------------------------------------------------------------------------
    // 7. Education
    // ------------------------------------------------------------------------
    public function education(): void
    {
        Auth::requireSetupOrAuth();
        $model = new EducationModel();
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;

        Helpers::render('admin/education', array_merge($this->baseViewData('education', 'Education'), [
            'educationList' => $model->all(false),
            'editing' => $editId > 0 ? $model->findById($editId) : null,
        ]), 'admin');
    }

    public function saveEducation(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $errors = [];
        $id = (int) ($_POST['id'] ?? 0);
        $institution = Validator::required(Validator::str($_POST['institution'] ?? '', 180), 'Institution', $errors);
        $degree = Validator::required(Validator::str($_POST['degree'] ?? '', 180), 'Degree', $errors);
        $startYear = Validator::required(Validator::str($_POST['start_year'] ?? '', 20), 'Start Year', $errors);

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect('/admin/education');
        }

        $data = [
            'institution' => $institution,
            'degree' => $degree,
            'field_of_study' => Validator::str($_POST['field_of_study'] ?? '', 160),
            'score' => Validator::str($_POST['score'] ?? '', 80),
            'start_year' => $startYear,
            'end_year' => Validator::str($_POST['end_year'] ?? '', 20),
            'is_current' => Validator::boolFlag($_POST['is_current'] ?? 0),
            'description' => Validator::str($_POST['description'] ?? '', 3000),
            'display_order' => Validator::intRange($_POST['display_order'] ?? 0, 0, 999, 0),
            'is_visible' => Validator::boolFlag($_POST['is_visible'] ?? 1),
        ];

        $model = new EducationModel();
        if ($id > 0) {
            $model->update($id, $data);
            Helpers::flash('success', 'Education entry updated.');
        } else {
            $model->create($data);
            Helpers::flash('success', 'Education entry added.');
        }
        Helpers::redirect('/admin/education');
    }

    public function deleteEducation(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();
        (new EducationModel())->delete((int) ($_POST['id'] ?? 0));
        Helpers::flash('success', 'Education entry deleted.');
        Helpers::redirect('/admin/education');
    }

    // ------------------------------------------------------------------------
    // 8. Certifications
    // ------------------------------------------------------------------------
    public function certifications(): void
    {
        Auth::requireSetupOrAuth();
        $model = new CertificationModel();
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;

        Helpers::render('admin/certifications', array_merge($this->baseViewData('certifications', 'Certifications'), [
            'certifications' => $model->all(false),
            'editing' => $editId > 0 ? $model->findById($editId) : null,
        ]), 'admin');
    }

    public function saveCertification(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $model = new CertificationModel();
        $mediaModel = new MediaModel();
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? $model->findById($id) : null;

        $errors = [];
        $title = Validator::required(Validator::str($_POST['title'] ?? '', 180), 'Certification Title', $errors);
        $org = Validator::required(Validator::str($_POST['issuing_organization'] ?? '', 160), 'Issuing Organization', $errors);
        $credUrl = Validator::url(Validator::str($_POST['credential_url'] ?? '', 500), 'Credential URL', $errors, false);

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect('/admin/certifications');
        }

        $certMediaId = $existing && !empty($existing['certificate_media_id']) ? (int) $existing['certificate_media_id'] : null;

        if ($existing && !empty($_POST['remove_certificate'])) {
            $model->setCertificateMedia($id, null);
            $mediaModel->deleteById($certMediaId);
            $certMediaId = null;
        } elseif (!empty($_FILES['certificate_image']) && Uploader::hasUpload($_FILES['certificate_image'])) {
            try {
                $uploaded = Uploader::uploadImage($_FILES['certificate_image'], 'certificates');
                $newId = $mediaModel->create($uploaded, $title . ' certificate');
                $oldId = $certMediaId;
                $certMediaId = $newId;
                if ($existing && $oldId) {
                    $model->setCertificateMedia($id, $newId);
                    $mediaModel->deleteById($oldId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('error', 'Certificate upload error: ' . $e->getMessage());
                Helpers::redirect('/admin/certifications');
            }
        }

        $data = [
            'title' => $title,
            'issuing_organization' => $org,
            'issue_date' => Validator::str($_POST['issue_date'] ?? '', 40),
            'expiry_date' => Validator::str($_POST['expiry_date'] ?? '', 40),
            'credential_id' => Validator::str($_POST['credential_id'] ?? '', 120),
            'credential_url' => $credUrl,
            'certificate_media_id' => $certMediaId,
            'description' => Validator::str($_POST['description'] ?? '', 2500),
            'display_order' => Validator::intRange($_POST['display_order'] ?? 0, 0, 999, 0),
            'is_visible' => Validator::boolFlag($_POST['is_visible'] ?? 1),
        ];

        if ($existing) {
            $model->update($id, $data);
            $model->setCertificateMedia($id, $certMediaId);
            Helpers::flash('success', 'Certification updated.');
        } else {
            $model->create($data);
            Helpers::flash('success', 'Certification added.');
        }

        Helpers::redirect('/admin/certifications');
    }

    public function deleteCertification(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();
        $deleted = (new CertificationModel())->delete((int) ($_POST['id'] ?? 0));
        if ($deleted && !empty($deleted['certificate_media_id'])) {
            (new MediaModel())->deleteById((int) $deleted['certificate_media_id']);
        }
        Helpers::flash('success', 'Certification deleted.');
        Helpers::redirect('/admin/certifications');
    }

    // ------------------------------------------------------------------------
    // 9. Achievements
    // ------------------------------------------------------------------------
    public function achievements(): void
    {
        Auth::requireSetupOrAuth();
        $model = new AchievementModel();
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;

        Helpers::render('admin/achievements', array_merge($this->baseViewData('achievements', 'Achievements'), [
            'achievements' => $model->all(false),
            'editing' => $editId > 0 ? $model->findById($editId) : null,
        ]), 'admin');
    }

    public function saveAchievement(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $errors = [];
        $id = (int) ($_POST['id'] ?? 0);
        $title = Validator::required(Validator::str($_POST['title'] ?? '', 180), 'Achievement Title', $errors);

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect('/admin/achievements');
        }

        $data = [
            'title' => $title,
            'issuer' => Validator::str($_POST['issuer'] ?? '', 160),
            'achieved_date' => Validator::str($_POST['achieved_date'] ?? '', 40),
            'category' => Validator::str($_POST['category'] ?? '', 80),
            'badge_text' => Validator::str($_POST['badge_text'] ?? '', 60),
            'description' => Validator::str($_POST['description'] ?? '', 2500),
            'display_order' => Validator::intRange($_POST['display_order'] ?? 0, 0, 999, 0),
            'is_visible' => Validator::boolFlag($_POST['is_visible'] ?? 1),
        ];

        $model = new AchievementModel();
        if ($id > 0) {
            $model->update($id, $data);
            Helpers::flash('success', 'Achievement updated.');
        } else {
            $model->create($data);
            Helpers::flash('success', 'Achievement added.');
        }
        Helpers::redirect('/admin/achievements');
    }

    public function deleteAchievement(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();
        (new AchievementModel())->delete((int) ($_POST['id'] ?? 0));
        Helpers::flash('success', 'Achievement deleted.');
        Helpers::redirect('/admin/achievements');
    }

    // ------------------------------------------------------------------------
    // 10. Social Media Links
    // ------------------------------------------------------------------------
    public function socialLinks(): void
    {
        Auth::requireSetupOrAuth();
        Helpers::render('admin/social-links', array_merge($this->baseViewData('social', 'Social Media Links'), [
            'links' => (new SocialLinkModel())->all(false),
        ]), 'admin');
    }

    public function saveSocialLink(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $errors = [];
        $id = (int) ($_POST['id'] ?? 0);
        $platform = Validator::required(Validator::str($_POST['platform'] ?? '', 60), 'Platform', $errors);
        $label = Validator::required(Validator::str($_POST['label'] ?? '', 80), 'Label', $errors);
        $url = Validator::url(Validator::str($_POST['url'] ?? '', 500), 'URL', $errors, true);

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect('/admin/social-links');
        }

        $data = [
            'platform' => $platform,
            'label' => $label,
            'url' => $url,
            'icon' => Validator::str($_POST['icon'] ?? 'link', 60) ?: 'link',
            'display_order' => Validator::intRange($_POST['display_order'] ?? 0, 0, 999, 0),
            'is_visible' => Validator::boolFlag($_POST['is_visible'] ?? 1),
        ];

        $model = new SocialLinkModel();
        if ($id > 0) {
            $model->update($id, $data);
            Helpers::flash('success', 'Social link updated.');
        } else {
            $model->create($data);
            Helpers::flash('success', 'Social link added.');
        }
        Helpers::redirect('/admin/social-links');
    }

    public function deleteSocialLink(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();
        (new SocialLinkModel())->delete((int) ($_POST['id'] ?? 0));
        Helpers::flash('success', 'Social link removed.');
        Helpers::redirect('/admin/social-links');
    }

    // ------------------------------------------------------------------------
    // 11. Contact Messages
    // ------------------------------------------------------------------------
    public function messages(): void
    {
        Auth::requireSetupOrAuth();
        $filter = (string) ($_GET['filter'] ?? 'all');
        if (!in_array($filter, ['all', 'unread', 'read', 'archived'], true)) {
            $filter = 'all';
        }

        $model = new ContactModel();
        Helpers::render('admin/messages', array_merge($this->baseViewData('messages', 'Contact Messages'), [
            'messages' => $model->listByFilter($filter),
            'filter' => $filter,
        ]), 'admin');
    }

    public function messageAction(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $id = (int) ($_POST['id'] ?? 0);
        $action = (string) ($_POST['action'] ?? '');
        $filter = Validator::str($_POST['filter'] ?? 'all', 20);
        $model = new ContactModel();

        match ($action) {
            'mark_read' => $model->setReadStatus($id, true),
            'mark_unread' => $model->setReadStatus($id, false),
            'archive' => $model->setArchived($id, true),
            'unarchive' => $model->setArchived($id, false),
            'save_notes' => $model->saveNotes($id, Validator::str($_POST['admin_notes'] ?? '', 2000)),
            'delete' => $model->delete($id),
            default => null,
        };

        Helpers::flash('success', 'Message updated.');
        Helpers::redirect('/admin/messages?filter=' . urlencode($filter));
    }

    // ------------------------------------------------------------------------
    // 12. Resume Management
    // ------------------------------------------------------------------------
    public function resume(): void
    {
        Auth::requireSetupOrAuth();
        Helpers::render('admin/resume', array_merge($this->baseViewData('resume', 'Resume Management'), [
            'profile' => (new ProfileModel())->get(),
            'history' => (new MediaModel())->listResumes(),
        ]), 'admin');
    }

    public function saveResume(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $profileModel = new ProfileModel();
        $mediaModel = new MediaModel();
        $profile = $profileModel->get();
        $profileId = (int) $profile['id'];

        if (empty($_FILES['resume_pdf']) || !Uploader::hasUpload($_FILES['resume_pdf'])) {
            Helpers::flash('error', 'Please choose a PDF file to upload.');
            Helpers::redirect('/admin/resume');
        }

        try {
            $uploaded = Uploader::uploadPdf($_FILES['resume_pdf'], 'resumes');
            $newMediaId = $mediaModel->create($uploaded, ($profile['full_name'] ?? 'Portfolio') . ' Resume');
            $oldResumeId = !empty($profile['resume_media_id']) ? (int) $profile['resume_media_id'] : null;
            $profileModel->setMediaField($profileId, 'resume_media_id', $newMediaId);
            if ($oldResumeId) {
                $mediaModel->deleteById($oldResumeId);
            }
            Helpers::flash('success', 'Resume PDF uploaded and published.');
        } catch (InvalidArgumentException $e) {
            Helpers::flash('error', $e->getMessage());
        }

        Helpers::redirect('/admin/resume');
    }

    public function deleteResume(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $profileModel = new ProfileModel();
        $mediaModel = new MediaModel();
        $profile = $profileModel->get();

        $oldId = !empty($profile['resume_media_id']) ? (int) $profile['resume_media_id'] : null;
        $profileModel->setMediaField((int) $profile['id'], 'resume_media_id', null);
        $mediaModel->deleteById($oldId);

        Helpers::flash('success', 'Active resume removed.');
        Helpers::redirect('/admin/resume');
    }

    // ------------------------------------------------------------------------
    // 13. Website Customization
    // ------------------------------------------------------------------------
    public function settings(): void
    {
        Auth::requireSetupOrAuth();
        $settingsModel = new SettingsModel();

        Helpers::render('admin/settings', array_merge($this->baseViewData('settings', 'Website Customization'), [
            'sections' => $settingsModel->getSections(),
        ]), 'admin');
    }

    public function saveSettings(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $settingsModel = new SettingsModel();
        $mediaModel = new MediaModel();
        $settings = $settingsModel->getSiteSettings();
        $id = (int) $settings['id'];

        $navPost = is_array($_POST['nav_labels'] ?? null) ? $_POST['nav_labels'] : [];
        $cleanNavLabels = [];
        foreach ($navPost as $k => $v) {
            $cleanKey = preg_replace('/[^a-z0-9_-]/i', '', (string) $k);
            if ($cleanKey !== '') {
                $cleanNavLabels[$cleanKey] = Validator::str($v, 60);
            }
        }

        $allowedDisplayFonts = ['Anton', 'Bebas Neue', 'Oswald', 'Syne'];
        $allowedBodyFonts = ['Space Grotesk', 'Plus Jakarta Sans', 'Inter', 'DM Sans'];
        $allowedMonoFonts = ['JetBrains Mono', 'Space Mono', 'IBM Plex Mono'];

        $fontDisplay = in_array($_POST['font_display'] ?? '', $allowedDisplayFonts, true) ? $_POST['font_display'] : 'Anton';
        $fontBody = in_array($_POST['font_body'] ?? '', $allowedBodyFonts, true) ? $_POST['font_body'] : 'Space Grotesk';
        $fontMono = in_array($_POST['font_mono'] ?? '', $allowedMonoFonts, true) ? $_POST['font_mono'] : 'JetBrains Mono';

        $heroBgType = in_array($_POST['hero_bg_type'] ?? '', ['artwork', 'image', 'video'], true)
            ? $_POST['hero_bg_type']
            : ($settings['hero_bg_type'] ?? 'artwork');
        $defaultTheme = ($_POST['default_theme'] ?? 'dark') === 'light' ? 'light' : 'dark';

        $settingsModel->updateSiteSettings($id, [
            'site_name' => Validator::str($_POST['site_name'] ?? 'FALGUN BAIS', 120) ?: 'FALGUN BAIS',
            'logo_text' => Validator::str($_POST['logo_text'] ?? 'FB // 27', 60) ?: 'FB // 27',
            'bg_primary' => Helpers::sanitizeHex($_POST['bg_primary'] ?? '#08080c', '#08080c'),
            'bg_secondary' => Helpers::sanitizeHex($_POST['bg_secondary'] ?? '#100b20', '#100b20'),
            'accent_color' => Helpers::sanitizeHex($_POST['accent_color'] ?? '#ff497d', '#ff497d'),
            'accent_secondary' => Helpers::sanitizeHex($_POST['accent_secondary'] ?? '#38e8ff', '#38e8ff'),
            'accent_tertiary' => Helpers::sanitizeHex($_POST['accent_tertiary'] ?? '#ff985c', '#ff985c'),
            'accent_lavender' => Helpers::sanitizeHex($_POST['accent_lavender'] ?? '#a78bfa', '#a78bfa'),
            'text_primary' => Helpers::sanitizeHex($_POST['text_primary'] ?? '#fff1e6', '#fff1e6'),
            'font_display' => $fontDisplay,
            'font_body' => $fontBody,
            'font_mono' => $fontMono,
            'hero_bg_type' => $heroBgType,
            'hero_overlay_opacity' => Validator::intRange($_POST['hero_overlay_opacity'] ?? 45, 0, 90, 45),
            'enable_ambient_sound' => Validator::boolFlag($_POST['enable_ambient_sound'] ?? 0),
            'ambient_sound_label' => Validator::str($_POST['ambient_sound_label'] ?? 'VICE NIGHTS FM', 80) ?: 'VICE NIGHTS FM',
            'ambient_sound_volume' => Validator::intRange($_POST['ambient_sound_volume'] ?? 35, 5, 100, 35),
            'default_theme' => $defaultTheme,
            'allow_theme_toggle' => Validator::boolFlag($_POST['allow_theme_toggle'] ?? 0),
            'enable_preloader' => Validator::boolFlag($_POST['enable_preloader'] ?? 0),
            'enable_animations' => Validator::boolFlag($_POST['enable_animations'] ?? 0),
            'enable_parallax' => Validator::boolFlag($_POST['enable_parallax'] ?? 0),
            'enable_film_grain' => Validator::boolFlag($_POST['enable_film_grain'] ?? 0),
            'enable_neon_glow' => Validator::boolFlag($_POST['enable_neon_glow'] ?? 0),
            'footer_copyright' => Validator::str($_POST['footer_copyright'] ?? '', 255),
            'footer_subtext' => Validator::str($_POST['footer_subtext'] ?? '', 255),
            'nav_labels' => json_encode($cleanNavLabels, JSON_UNESCAPED_UNICODE),
            'contact_email_recipient' => Validator::str($_POST['contact_email_recipient'] ?? '', 160),
        ]);

        // Update section states & order
        $secData = is_array($_POST['sections'] ?? null) ? $_POST['sections'] : [];
        foreach ($secData as $secId => $fields) {
            $sid = (int) $secId;
            if ($sid <= 0 || !is_array($fields)) {
                continue;
            }
            $settingsModel->updateSection(
                $sid,
                Validator::str($fields['title'] ?? '', 120),
                Validator::str($fields['subtitle'] ?? '', 255),
                Validator::str($fields['nav_label'] ?? '', 60),
                Validator::boolFlag($fields['show_in_nav'] ?? 0),
                Validator::boolFlag($fields['is_enabled'] ?? 0),
                Validator::intRange($fields['display_order'] ?? 0, 0, 99, 0)
            );
        }

        // Handle site logo upload/removal
        if (!empty($_POST['remove_logo'])) {
            $oldLogoId = !empty($settings['logo_media_id']) ? (int) $settings['logo_media_id'] : null;
            $settingsModel->setMediaColumn($id, 'logo_media_id', null);
            $mediaModel->deleteById($oldLogoId);
        } elseif (!empty($_FILES['site_logo']) && Uploader::hasUpload($_FILES['site_logo'])) {
            try {
                $uploaded = Uploader::uploadImage($_FILES['site_logo'], 'branding');
                $newId = $mediaModel->create($uploaded, 'Site logo');
                $oldLogoId = !empty($settings['logo_media_id']) ? (int) $settings['logo_media_id'] : null;
                $settingsModel->setMediaColumn($id, 'logo_media_id', $newId);
                if ($oldLogoId) {
                    $mediaModel->deleteById($oldLogoId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('warning', 'Site logo skipped: ' . $e->getMessage());
            }
        }

        // Handle favicon upload/removal
        if (!empty($_POST['remove_favicon'])) {
            $oldFavId = !empty($settings['favicon_media_id']) ? (int) $settings['favicon_media_id'] : null;
            $settingsModel->setMediaColumn($id, 'favicon_media_id', null);
            $mediaModel->deleteById($oldFavId);
        } elseif (!empty($_FILES['site_favicon']) && Uploader::hasUpload($_FILES['site_favicon'])) {
            try {
                $uploaded = Uploader::uploadImage($_FILES['site_favicon'], 'branding', true);
                $newId = $mediaModel->create($uploaded, 'Site favicon');
                $oldFavId = !empty($settings['favicon_media_id']) ? (int) $settings['favicon_media_id'] : null;
                $settingsModel->setMediaColumn($id, 'favicon_media_id', $newId);
                if ($oldFavId) {
                    $mediaModel->deleteById($oldFavId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('warning', 'Favicon skipped: ' . $e->getMessage());
            }
        }

        // Handle Hero Background Image or Video upload/removal
        if (!empty($_POST['remove_hero_bg'])) {
            $oldHeroBgId = !empty($settings['hero_bg_media_id']) ? (int) $settings['hero_bg_media_id'] : null;
            $settingsModel->setMediaColumn($id, 'hero_bg_media_id', null);
            $settingsModel->updateHeroVisuals($id, 'artwork', Validator::intRange($_POST['hero_overlay_opacity'] ?? 45, 0, 90, 45));
            $mediaModel->deleteById($oldHeroBgId);
        } elseif (!empty($_FILES['hero_bg_file']) && Uploader::hasUpload($_FILES['hero_bg_file'])) {
            try {
                $ext = strtolower(pathinfo((string) ($_FILES['hero_bg_file']['name'] ?? ''), PATHINFO_EXTENSION));
                if (in_array($ext, ['mp4', 'webm'], true)) {
                    $uploaded = Uploader::uploadVideo($_FILES['hero_bg_file'], 'backgrounds');
                    $newType = 'video';
                } else {
                    $uploaded = Uploader::uploadImage($_FILES['hero_bg_file'], 'backgrounds');
                    $newType = 'image';
                }
                $newId = $mediaModel->create($uploaded, 'Hero background');
                $oldHeroBgId = !empty($settings['hero_bg_media_id']) ? (int) $settings['hero_bg_media_id'] : null;
                $settingsModel->setMediaColumn($id, 'hero_bg_media_id', $newId);
                $settingsModel->updateHeroVisuals($id, $newType, Validator::intRange($_POST['hero_overlay_opacity'] ?? 45, 0, 90, 45));
                if ($oldHeroBgId) {
                    $mediaModel->deleteById($oldHeroBgId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('warning', 'Hero background skipped: ' . $e->getMessage());
            }
        }

        // Handle Contact Background Image upload/removal
        if (!empty($_POST['remove_contact_bg'])) {
            $oldContactBgId = !empty($settings['contact_bg_media_id']) ? (int) $settings['contact_bg_media_id'] : null;
            $settingsModel->setMediaColumn($id, 'contact_bg_media_id', null);
            $mediaModel->deleteById($oldContactBgId);
        } elseif (!empty($_FILES['contact_bg_file']) && Uploader::hasUpload($_FILES['contact_bg_file'])) {
            try {
                $uploaded = Uploader::uploadImage($_FILES['contact_bg_file'], 'backgrounds');
                $newId = $mediaModel->create($uploaded, 'Contact background artwork');
                $oldContactBgId = !empty($settings['contact_bg_media_id']) ? (int) $settings['contact_bg_media_id'] : null;
                $settingsModel->setMediaColumn($id, 'contact_bg_media_id', $newId);
                if ($oldContactBgId) {
                    $mediaModel->deleteById($oldContactBgId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('warning', 'Contact background skipped: ' . $e->getMessage());
            }
        }

        // Handle Ambient Background Music upload/removal
        if (!empty($_POST['remove_ambient_audio'])) {
            $oldAudioId = !empty($settings['ambient_audio_media_id']) ? (int) $settings['ambient_audio_media_id'] : null;
            $settingsModel->setMediaColumn($id, 'ambient_audio_media_id', null);
            $mediaModel->deleteById($oldAudioId);
        } elseif (!empty($_FILES['ambient_audio_file']) && Uploader::hasUpload($_FILES['ambient_audio_file'])) {
            try {
                $uploaded = Uploader::uploadAudio($_FILES['ambient_audio_file'], 'audio');
                $newId = $mediaModel->create($uploaded, 'Ambient background audio');
                $oldAudioId = !empty($settings['ambient_audio_media_id']) ? (int) $settings['ambient_audio_media_id'] : null;
                $settingsModel->setMediaColumn($id, 'ambient_audio_media_id', $newId);
                if ($oldAudioId) {
                    $mediaModel->deleteById($oldAudioId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('warning', 'Ambient audio skipped: ' . $e->getMessage());
            }
        }

        Helpers::flash('success', 'Control Center visual & site settings saved.');
        Helpers::redirect('/admin/settings');
    }

    public function toggleSection(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $id = (int) ($_POST['id'] ?? 0);
        $enabled = (int) ($_POST['is_enabled'] ?? 0);
        (new SettingsModel())->toggleSection($id, $enabled);

        Helpers::json(['ok' => true]);
    }

    // ------------------------------------------------------------------------
    // 14. Account Settings
    // ------------------------------------------------------------------------
    public function account(): void
    {
        Auth::requireSetupOrAuth();
        Helpers::render('admin/account', $this->baseViewData('account', 'Account Settings'), 'admin');
    }

    public function saveAccount(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $admin = Auth::admin();
        if (!$admin) {
            Helpers::redirect('/admin/login');
        }

        $errors = [];
        $fullName = Validator::required(Validator::str($_POST['full_name'] ?? '', 120), 'Full Name', $errors);
        $username = Validator::required(Validator::str($_POST['username'] ?? '', 60), 'Username', $errors);
        $email = Validator::email(Validator::str($_POST['email'] ?? '', 160), 'Email', $errors, true);

        if (!preg_match('/^[a-zA-Z0-9_.-]{3,60}$/', $username)) {
            $errors[] = 'Username must be 3-60 valid characters.';
        }

        $adminModel = new AdminModel();
        if ($adminModel->existsUsernameOrEmailExcluding($username, $email, (int) $admin['id'])) {
            $errors[] = 'Username or email is already in use.';
        }

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect('/admin/account');
        }

        $adminModel->updateAccount((int) $admin['id'], $username, $email, $fullName);
        Helpers::flash('success', 'Account details updated.');
        Helpers::redirect('/admin/account');
    }

    public function changePassword(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $admin = Auth::admin();
        if (!$admin) {
            Helpers::redirect('/admin/login');
        }

        $current = (string) ($_POST['current_password'] ?? '');
        $newPass = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        if (!password_verify($current, (string) $admin['password_hash'])) {
            Helpers::flash('error', 'Current password is incorrect.');
            Helpers::redirect('/admin/account');
        }

        if (strlen($newPass) < 8) {
            Helpers::flash('error', 'New password must be at least 8 characters long.');
            Helpers::redirect('/admin/account');
        }

        if (!hash_equals($newPass, $confirm)) {
            Helpers::flash('error', 'New password confirmation does not match.');
            Helpers::redirect('/admin/account');
        }

        (new AdminModel())->updatePassword((int) $admin['id'], $newPass);
        session_regenerate_id(true);

        Helpers::flash('success', 'Password changed successfully.');
        Helpers::redirect('/admin/account');
    }

    // ------------------------------------------------------------------------
    // 15. SEO Settings
    // ------------------------------------------------------------------------
    public function seo(): void
    {
        Auth::requireSetupOrAuth();
        Helpers::render('admin/seo', array_merge($this->baseViewData('seo', 'SEO Settings'), [
            'seo' => (new SettingsModel())->getSeoSettings(),
        ]), 'admin');
    }

    public function saveSeo(): void
    {
        Auth::requireSetupOrAuth();
        Csrf::verifyOrFail();

        $settingsModel = new SettingsModel();
        $mediaModel = new MediaModel();
        $seo = $settingsModel->getSeoSettings();
        $id = (int) $seo['id'];

        $errors = [];
        $metaTitle = Validator::required(Validator::str($_POST['meta_title'] ?? '', 160), 'Meta Title', $errors);
        $metaDesc = Validator::required(Validator::str($_POST['meta_description'] ?? '', 320), 'Meta Description', $errors);
        $canonical = Validator::url(Validator::str($_POST['canonical_base_url'] ?? '', 255), 'Canonical Base URL', $errors, false);

        if (!empty($errors)) {
            Helpers::flash('error', implode(' ', $errors));
            Helpers::redirect('/admin/seo');
        }

        $settingsModel->updateSeoSettings($id, [
            'meta_title' => $metaTitle,
            'meta_description' => $metaDesc,
            'meta_keywords' => Validator::str($_POST['meta_keywords'] ?? '', 320),
            'og_title' => Validator::str($_POST['og_title'] ?? '', 160),
            'og_description' => Validator::str($_POST['og_description'] ?? '', 320),
            'twitter_card' => in_array($_POST['twitter_card'] ?? '', ['summary', 'summary_large_image'], true)
                ? $_POST['twitter_card']
                : 'summary_large_image',
            'twitter_handle' => Validator::str($_POST['twitter_handle'] ?? '', 60),
            'canonical_base_url' => rtrim($canonical, '/'),
            'robots_index' => Validator::boolFlag($_POST['robots_index'] ?? 0),
            'google_verification' => Validator::str($_POST['google_verification'] ?? '', 120),
        ]);

        if (!empty($_POST['remove_og_image'])) {
            $oldId = !empty($seo['og_image_media_id']) ? (int) $seo['og_image_media_id'] : null;
            $settingsModel->setSeoOgImage($id, null);
            $mediaModel->deleteById($oldId);
        } elseif (!empty($_FILES['og_image']) && Uploader::hasUpload($_FILES['og_image'])) {
            try {
                $uploaded = Uploader::uploadImage($_FILES['og_image'], 'branding');
                $newId = $mediaModel->create($uploaded, 'Open Graph preview image');
                $oldId = !empty($seo['og_image_media_id']) ? (int) $seo['og_image_media_id'] : null;
                $settingsModel->setSeoOgImage($id, $newId);
                if ($oldId) {
                    $mediaModel->deleteById($oldId);
                }
            } catch (InvalidArgumentException $e) {
                Helpers::flash('warning', 'OG image upload skipped: ' . $e->getMessage());
            }
        }

        Helpers::flash('success', 'SEO settings updated.');
        Helpers::redirect('/admin/seo');
    }
}
