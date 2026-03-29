<?php

declare(strict_types=1);

namespace App\Helpers;

class Upload
{
    public static function saveImage(array $file): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Erreur lors du téléversement de l\'image.');
        }

        $maxSize = 2 * 1024 * 1024;
        if (($file['size'] ?? 0) > $maxSize) {
            throw new \RuntimeException('L\'image ne doit pas dépasser 2 Mo.');
        }

        $allowedMime = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $mime = mime_content_type($file['tmp_name']);
        if (!isset($allowedMime[$mime])) {
            throw new \RuntimeException('Format d\'image non autorisé. Utilisez JPG, PNG ou WEBP.');
        }

        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0777, true);
        }

        $filename = uniqid('prod_', true) . '.' . $allowedMime[$mime];
        $destination = UPLOAD_DIR . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \RuntimeException('Impossible d\'enregistrer l\'image envoyée.');
        }

        return $filename;
    }

    public static function delete(?string $filename): void
    {
        if (!$filename) {
            return;
        }

        $filePath = UPLOAD_DIR . '/' . $filename;
        if (is_file($filePath)) {
            unlink($filePath);
        }
    }
}
