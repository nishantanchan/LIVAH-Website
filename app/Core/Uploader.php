<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Safe image uploads: checks the real MIME type and image dimensions,
 * re-generates a random file name and only accepts JPEG, PNG and WebP.
 */
final class Uploader
{
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /** Turn $_FILES['x'] (single or multiple) into a flat list of file arrays. */
    public static function files(string $field): array
    {
        $f = $_FILES[$field] ?? null;
        if (!$f || !isset($f['error'])) {
            return [];
        }
        if (!is_array($f['error'])) {
            return $f['error'] === UPLOAD_ERR_NO_FILE ? [] : [$f];
        }
        $list = [];
        foreach ($f['error'] as $i => $error) {
            if ($error !== UPLOAD_ERR_NO_FILE) {
                $list[] = ['name' => $f['name'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $error, 'size' => $f['size'][$i]];
            }
        }
        return $list;
    }

    /**
     * Store one uploaded image in public/uploads/{folder}/.
     * Returns the relative path ("products/abc.jpg") or throws with a user-friendly message.
     */
    public static function image(array $file, string $folder): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new \RuntimeException('The image could not be uploaded. Please try again.');
        }
        $max = (int) config('uploads.max_bytes', 5 * 1024 * 1024);
        if ($file['size'] > $max) {
            throw new \RuntimeException('Each image must be smaller than ' . round($max / 1048576) . ' MB.');
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
            throw new \RuntimeException('Only JPG, PNG and WebP images are allowed.');
        }

        $folder = preg_replace('/[^a-z0-9_-]/', '', $folder);
        $dir = UPLOAD_PATH . '/' . $folder;
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new \RuntimeException('Upload folder is not writable.');
        }

        $name = bin2hex(random_bytes(16)) . '.' . self::TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], "$dir/$name")) {
            throw new \RuntimeException('The image could not be saved.');
        }
        @chmod("$dir/$name", 0644);
        return "$folder/$name";
    }

    /** Delete a previously uploaded file, refusing anything outside the uploads folder. */
    public static function delete(?string $relative): void
    {
        if (!$relative) {
            return;
        }
        $path = realpath(UPLOAD_PATH . '/' . $relative);
        $root = realpath(UPLOAD_PATH);
        if ($path && $root && str_starts_with($path, $root . DIRECTORY_SEPARATOR) && is_file($path)) {
            unlink($path);
        }
    }
}
