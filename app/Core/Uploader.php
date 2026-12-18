<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Env;
use InvalidArgumentException;
use RuntimeException;

/**
 * Secure file upload handler for images, PDFs, hero videos, and ambient audio.
 */
final class Uploader
{
    private const ALLOWED_BUCKETS = [
        'avatars',
        'projects',
        'certificates',
        'logos',
        'branding',
        'resumes',
        'backgrounds',
        'audio',
    ];

    private const IMAGE_MIME_MAP = [
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'webp' => ['image/webp'],
        'gif' => ['image/gif'],
    ];

    private const FAVICON_MIME_MAP = [
        'ico' => ['image/x-icon', 'image/vnd.microsoft.icon', 'application/octet-stream'],
    ];

    private const VIDEO_MIME_MAP = [
        'mp4' => ['video/mp4'],
        'webm' => ['video/webm'],
    ];

    private const AUDIO_MIME_MAP = [
        'mp3' => ['audio/mpeg', 'audio/mp3'],
        'ogg' => ['audio/ogg', 'application/ogg'],
        'wav' => ['audio/wav', 'audio/x-wav', 'audio/wave'],
    ];

    public static function hasUpload(array $file): bool
    {
        return isset($file['error']) && (int) $file['error'] !== UPLOAD_ERR_NO_FILE;
    }

    public static function uploadImage(array $file, string $bucket, bool $allowIco = false): array
    {
        if (!in_array($bucket, self::ALLOWED_BUCKETS, true) || in_array($bucket, ['resumes', 'audio'], true)) {
            throw new InvalidArgumentException('Invalid upload destination.');
        }

        $maxSize = Env::int('MAX_IMAGE_SIZE', 5242880);
        self::assertBasicUpload($file, $maxSize);

        $originalName = basename((string) ($file['name'] ?? 'image'));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $allowedMap = self::IMAGE_MIME_MAP;
        if ($allowIco) {
            $allowedMap = array_merge($allowedMap, self::FAVICON_MIME_MAP);
        }

        if (!array_key_exists($ext, $allowedMap)) {
            $exts = implode(', ', array_keys($allowedMap));
            throw new InvalidArgumentException("Unsupported image extension. Allowed: {$exts}.");
        }

        $tmpPath = (string) $file['tmp_name'];
        $mime = self::detectMime($tmpPath);

        if (!in_array($mime, $allowedMap[$ext], true)) {
            throw new InvalidArgumentException('Uploaded file content does not match an allowed image format.');
        }

        if ($ext !== 'ico') {
            $imgInfo = @getimagesize($tmpPath);
            if ($imgInfo === false || empty($imgInfo[0]) || empty($imgInfo[1])) {
                throw new InvalidArgumentException('Invalid or corrupted image file.');
            }
        }

        return self::moveValidatedFile($tmpPath, $originalName, $ext, $mime, (int) $file['size'], $bucket, 'image');
    }

    public static function uploadPdf(array $file, string $bucket = 'resumes'): array
    {
        if ($bucket !== 'resumes') {
            throw new InvalidArgumentException('Invalid document upload destination.');
        }

        $maxSize = Env::int('MAX_RESUME_SIZE', 10485760);
        self::assertBasicUpload($file, $maxSize);

        $originalName = basename((string) ($file['name'] ?? 'resume.pdf'));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if ($ext !== 'pdf') {
            throw new InvalidArgumentException('Only PDF files (.pdf) are allowed for resume uploads.');
        }

        $tmpPath = (string) $file['tmp_name'];
        $mime = self::detectMime($tmpPath);
        if (!in_array($mime, ['application/pdf', 'application/x-pdf'], true)) {
            throw new InvalidArgumentException('Invalid PDF MIME signature.');
        }

        $handle = @fopen($tmpPath, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Unable to read uploaded file.');
        }
        $header = fread($handle, 5);
        fclose($handle);

        if ($header !== '%PDF-') {
            throw new InvalidArgumentException('File does not contain a valid PDF header.');
        }

        return self::moveValidatedFile($tmpPath, $originalName, 'pdf', 'application/pdf', (int) $file['size'], $bucket, 'document');
    }

    public static function uploadVideo(array $file, string $bucket = 'backgrounds'): array
    {
        if ($bucket !== 'backgrounds') {
            throw new InvalidArgumentException('Invalid video upload destination.');
        }

        $maxSize = Env::int('MAX_VIDEO_SIZE', 31457280);
        self::assertBasicUpload($file, $maxSize);

        $originalName = basename((string) ($file['name'] ?? 'background.mp4'));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!array_key_exists($ext, self::VIDEO_MIME_MAP)) {
            throw new InvalidArgumentException('Unsupported video format. Allowed: MP4, WebM.');
        }

        $tmpPath = (string) $file['tmp_name'];
        $mime = self::detectMime($tmpPath);
        if (!in_array($mime, self::VIDEO_MIME_MAP[$ext], true)) {
            throw new InvalidArgumentException('Uploaded video content does not match MP4 or WebM signature.');
        }

        return self::moveValidatedFile($tmpPath, $originalName, $ext, $mime, (int) $file['size'], $bucket, 'video');
    }

    public static function uploadAudio(array $file, string $bucket = 'audio'): array
    {
        if ($bucket !== 'audio') {
            throw new InvalidArgumentException('Invalid audio upload destination.');
        }

        $maxSize = Env::int('MAX_AUDIO_SIZE', 15728640);
        self::assertBasicUpload($file, $maxSize);

        $originalName = basename((string) ($file['name'] ?? 'ambient.mp3'));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!array_key_exists($ext, self::AUDIO_MIME_MAP)) {
            throw new InvalidArgumentException('Unsupported audio format. Allowed: MP3, OGG, WAV.');
        }

        $tmpPath = (string) $file['tmp_name'];
        $mime = self::detectMime($tmpPath);
        if (!in_array($mime, self::AUDIO_MIME_MAP[$ext], true)) {
            throw new InvalidArgumentException('Uploaded audio content does not match an allowed audio format.');
        }

        return self::moveValidatedFile($tmpPath, $originalName, $ext, $mime, (int) $file['size'], $bucket, 'audio');
    }

    public static function deleteRelativeFile(string $relativePath): void
    {
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (!str_starts_with($clean, 'uploads/')) {
            return;
        }

        $publicRoot = realpath(dirname(__DIR__, 2) . '/public');
        if ($publicRoot === false) {
            return;
        }

        $target = realpath($publicRoot . '/' . $clean);
        $uploadsRoot = realpath($publicRoot . '/uploads');

        if ($target !== false && $uploadsRoot !== false && str_starts_with($target, $uploadsRoot . DIRECTORY_SEPARATOR) && is_file($target)) {
            @unlink($target);
        }
    }

    private static function assertBasicUpload(array $file, int $maxBytes): void
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            $message = match ($error) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Uploaded file exceeds the maximum allowed upload size.',
                UPLOAD_ERR_PARTIAL => 'File upload was interrupted. Please try again.',
                UPLOAD_ERR_NO_FILE => 'No file was selected.',
                default => 'File upload failed with error code ' . $error . '.',
            };
            throw new InvalidArgumentException($message);
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new InvalidArgumentException('Invalid upload source.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            throw new InvalidArgumentException('File size must be between 1 byte and ' . Helpers::formatBytes($maxBytes) . '.');
        }
    }

    private static function detectMime(string $tmpPath): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo === false) {
            throw new RuntimeException('Fileinfo extension is unavailable.');
        }
        $mime = finfo_file($finfo, $tmpPath) ?: 'application/octet-stream';
        finfo_close($finfo);
        return $mime;
    }

    private static function moveValidatedFile(
        string $tmpPath,
        string $originalName,
        string $ext,
        string $mime,
        int $size,
        string $bucket,
        string $mediaType
    ): array {
        $publicRoot = dirname(__DIR__, 2) . '/public';
        $destDir = $publicRoot . '/uploads/' . $bucket;

        if (!is_dir($destDir) && !mkdir($destDir, 0755, true) && !is_dir($destDir)) {
            throw new RuntimeException('Unable to create upload directory.');
        }

        $randomName = bin2hex(random_bytes(16)) . '.' . $ext;
        $destPath = $destDir . '/' . $randomName;

        if (!move_uploaded_file($tmpPath, $destPath)) {
            throw new RuntimeException('Failed to store uploaded file on disk.');
        }

        @chmod($destPath, 0644);

        return [
            'original_name' => mb_substr($originalName, 0, 250),
            'file_name' => $randomName,
            'file_path' => 'uploads/' . $bucket . '/' . $randomName,
            'mime_type' => $mime,
            'file_size' => $size,
            'media_type' => $mediaType,
        ];
    }
}
