<?php
declare(strict_types=1);

/** Validates and stores an uploaded logo image. */
final class Upload
{
    private const MAX_BYTES = 2 * 1024 * 1024;
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    /**
     * @return string path relative to the site root, e.g. "uploads/clients/ab12.png"
     * @throws RuntimeException with a message safe to show the admin
     */
    public static function logo(array $file): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            throw new RuntimeException('Please choose a logo image.');
        }
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > self::MAX_BYTES) {
            throw new RuntimeException('The image is too large. Maximum size is 2 MB.');
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('The upload failed. Please try again.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
            throw new RuntimeException('Please upload a JPG, PNG, WebP or GIF image.');
        }

        $dir = ROOT_DIR . '/uploads/clients';
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            throw new RuntimeException('The uploads folder could not be created on the server.');
        }

        $name = bin2hex(random_bytes(10)) . '.' . self::TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], "$dir/$name")) {
            throw new RuntimeException('The image could not be saved on the server.');
        }
        return "uploads/clients/$name";
    }

    /** Delete a previously uploaded file (only inside uploads/). */
    public static function delete(string $relative): void
    {
        if (strpos($relative, 'uploads/clients/') !== 0 || strpos($relative, '..') !== false) {
            return; // built-in logos under assets/ are left alone
        }
        $path = ROOT_DIR . '/' . $relative;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
