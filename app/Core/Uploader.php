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
        if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            throw new \RuntimeException('This image is too large for the server. Please use a smaller file.');
        }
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

        $base = bin2hex(random_bytes(16));

        // Preferred: a resized WebP copy (fast to load, and camera metadata such as GPS location is dropped).
        $maxWidth = $folder === 'site' ? 2400 : 1600;
        if (self::saveOptimised($file['tmp_name'], $mime, "$dir/$base.webp", $maxWidth)) {
            @chmod("$dir/$base.webp", 0644);
            return "$folder/$base.webp";
        }

        // Fallback when the server cannot convert images: keep the original file.
        $name = $base . '.' . self::TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], "$dir/$name")) {
            throw new \RuntimeException('The image could not be saved.');
        }
        @chmod("$dir/$name", 0644);
        return "$folder/$name";
    }

    /** Re-encode an image as WebP, at most $maxWidth px wide, respecting the photo's rotation. False if not possible. */
    private static function saveOptimised(string $source, string $mime, string $target, int $maxWidth): bool
    {
        if (!function_exists('imagewebp') || !function_exists('imagecreatetruecolor')) {
            return false;
        }
        $size = @getimagesize($source);
        // Very large images would need too much memory to process; keep those as they are.
        if (!$size || $size[0] * $size[1] > 40_000_000) {
            return false;
        }

        $image = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($source),
            'image/png'  => @imagecreatefrompng($source),
            'image/webp' => @imagecreatefromwebp($source),
            default      => false,
        };
        if (!$image) {
            return false;
        }

        // Phone photos are often stored sideways with an "orientation" flag; apply it so they show upright.
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($source)['Orientation'] ?? 1);
            $rotated = match ($orientation) {
                3 => imagerotate($image, 180, 0),
                6 => imagerotate($image, -90, 0),
                8 => imagerotate($image, 90, 0),
                default => null,
            };
            if ($rotated) {
                $image = $rotated;
            }
        }

        $width = imagesx($image);
        $height = imagesy($image);
        if ($width > $maxWidth) {
            $newHeight = (int) round($height * $maxWidth / $width);
            $resized = imagecreatetruecolor($maxWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
            $image = $resized;
        } else {
            imagepalettetotruecolor($image);
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        $ok = @imagewebp($image, $target, 80);
        if (!$ok || !is_file($target) || filesize($target) === 0) {
            @unlink($target);
            return false;
        }
        return true;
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
