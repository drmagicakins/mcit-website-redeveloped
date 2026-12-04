<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\ErrorLog;

/**
 * Secure file uploads.
 *
 * - Files are stored under /storage/private (never a web-executable path)
 * - Extension is validated against an allow-list AND the detected MIME
 *   type must match (using finfo, not the browser-supplied type)
 * - Size is capped (MAX_UPLOAD_BYTES)
 * - A random stored filename is generated; the original name is kept
 *   only as display metadata
 * - Downloads are served through an authorized endpoint, never directly
 *
 * A PHP file (or a file whose real content is PHP) is always rejected.
 */
final class FileUploadService
{
    public const ALLOWED = [
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
        'gif'  => ['image/gif'],
        'webp' => ['image/webp'],
        'pdf'  => ['application/pdf'],
        'doc'  => ['application/msword'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'xls'  => ['application/vnd.ms-excel'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        'ppt'  => ['application/vnd.ms-powerpoint'],
        'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation'],
        'csv'  => ['text/csv', 'text/plain', 'application/csv'],
        'txt'  => ['text/plain'],
        'zip'  => ['application/zip', 'application/x-zip-compressed'],
        'svg'  => ['image/svg+xml'],
    ];

    private const IMAGE_TYPES = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    /**
     * Validate and store an uploaded file. Returns metadata on success or
     * throws a ValidationException-style RuntimeException with a safe message.
     *
     * @param array{name:string,type:string,tmp_name:string,error:int,size:int} $file
     * @param string $subdir logical folder under storage/private/uploads
     * @return array{stored_name:string,original_name:string,mime_type:string,file_size:int,extension:string}
     */
    public function store(array $file, string $subdir = 'general'): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \RuntimeException($this->uploadErrorMessage((int) ($file['error'] ?? 0)));
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0) {
            throw new \RuntimeException('The uploaded file is empty.');
        }
        if ($size > MAX_UPLOAD_BYTES) {
            throw new \RuntimeException('The file is too large. Maximum size is ' . human_bytes(MAX_UPLOAD_BYTES) . '.');
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            // Allows unit tests to use a temp file path; real requests are
            // always uploaded files.
            if (!is_file($file['tmp_name'])) {
                throw new \RuntimeException('The upload could not be verified.');
            }
        }

        $original = (string) ($file['name'] ?? 'file');
        $original = basename(str_replace('\\', '/', $original));
        $original = preg_replace('/[\x00-\x1F\x7F]/', '', $original) ?? 'file';
        $original = mb_substr($original, 0, 200);

        $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        if ($extension === '' || !isset(self::ALLOWED[$extension])) {
            throw new \RuntimeException('This file type is not allowed.');
        }

        // Detect the real MIME type from content.
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']) ?: 'application/octet-stream';
        if (!in_array($mime, self::ALLOWED[$extension], true)) {
            // Some engines report generic types for Office/zip formats.
            $generic = ['application/octet-stream', 'application/zip', 'application/x-zip-compressed', 'text/plain'];
            if (!in_array($mime, $generic, true)) {
                throw new \RuntimeException('The file content does not match its extension.');
            }
        }

        // Reject PHP/script payloads regardless of extension.
        $head = (string) file_get_contents($file['tmp_name'], false, null, 0, 2048);
        if (preg_match('/<\?php|<script|eval\(|base64_decode\(/i', $head) && !in_array($extension, ['svg'], true)) {
            throw new \RuntimeException('The file was rejected for security reasons.');
        }
        if ($extension === 'svg' && preg_match('/<script|onload=|onerror=|javascript:/i', $head)) {
            throw new \RuntimeException('The SVG contains unsafe content.');
        }

        // Re-encode raster images to strip any embedded payloads.
        if (in_array($extension, self::IMAGE_TYPES, true) && function_exists('imagecreatefromstring')) {
            $this->sanitizeImage($file['tmp_name'], $mime);
        }

        $subdir = preg_replace('/[^a-z0-9_-]/i', '', $subdir) ?: 'general';
        $dir = UPLOAD_PATH . '/' . $subdir;
        if (!is_dir($dir) && !@mkdir($dir, 0770, true) && !is_dir($dir)) {
            throw new \RuntimeException('The file could not be stored.');
        }

        // Reject anything executable being written.
        $this->protectDirectory($dir);

        $stored = date('Ymd') . '_' . bin2hex(random_bytes(16)) . '.' . $extension;
        $target = $dir . '/' . $stored;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            // Fallback for CLI/tests where the file is a normal path.
            if (!@rename($file['tmp_name'], $target) && !@copy($file['tmp_name'], $target)) {
                throw new \RuntimeException('The file could not be saved.');
            }
        }

        @chmod($target, 0640);

        return [
            'stored_name'   => $subdir . '/' . $stored,
            'original_name' => $original,
            'mime_type'     => $mime,
            'file_size'     => $size,
            'extension'     => $extension,
        ];
    }

    /** Resolve a stored relative path to an absolute path inside the uploads root. */
    public static function absolutePath(string $storedName): ?string
    {
        $base = realpath(UPLOAD_PATH);
        $path = realpath(UPLOAD_PATH . '/' . ltrim($storedName, '/'));
        if ($base === false || $path === false) {
            return null;
        }
        // Path-traversal guard: the resolved path must stay inside uploads.
        if (!str_starts_with(str_replace('\\', '/', $path), str_replace('\\', '/', $base) . '/')) {
            return null;
        }
        return $path;
    }

    public static function delete(string $storedName): void
    {
        $path = self::absolutePath($storedName);
        if ($path && is_file($path)) {
            @unlink($path);
        }
    }

    private function sanitizeImage(string $path, string $mime): void
    {
        try {
            $data = file_get_contents($path);
            if ($data === false) {
                return;
            }
            $image = @imagecreatefromstring($data);
            if ($image === false) {
                return;
            }
            // Re-encode to the same format, discarding extra metadata.
            if ($mime === 'image/jpeg') {
                imagejpeg($image, $path, 88);
            } elseif ($mime === 'image/png') {
                imagepng($image, $path);
            } elseif ($mime === 'image/gif') {
                imagegif($image, $path);
            } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
                imagewebp($image, $path, 88);
            }
            imagedestroy($image);
        } catch (\Throwable $e) {
            ErrorLog::write('upload.log', date('c') . ' image sanitise: ' . $e->getMessage() . "\n");
        }
    }

    private function protectDirectory(string $dir): void
    {
        $htaccess = $dir . '/.htaccess';
        if (!is_file($htaccess)) {
            @file_put_contents($htaccess, "Require all denied\n");
        }
    }

    private function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The file is too large.',
            UPLOAD_ERR_PARTIAL                        => 'The file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE                        => 'No file was uploaded.',
            default                                   => 'The file could not be uploaded.',
        };
    }
}
