<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

class MediaLibrary
{
    /**
     * @return array{
     *     original_name: string,
     *     stored_name: string,
     *     mime_type: string,
     *     file_size: int,
     *     width: int,
     *     height: int,
     *     storage_path: string,
     *     hash: string
     * }
     */
    public function ingestImage(UploadedFile $file): array
    {
        if (! $file->isValid()) {
            throw new RuntimeException('The uploaded file is not valid.');
        }

        $config = cms_config();
        $tmpPath = $file->getTempName();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpPath) ?: '';

        if (! array_key_exists($mimeType, $config->allowedImageMimes)) {
            throw new RuntimeException('Only JPEG, PNG, and WebP images are allowed.');
        }

        $binary = file_get_contents($tmpPath);
        if ($binary === false) {
            throw new RuntimeException('Unable to read the uploaded file.');
        }

        $imageInfo = getimagesizefromstring($binary);
        if ($imageInfo === false) {
            throw new RuntimeException('The uploaded file is not a recognized image.');
        }

        [$width, $height] = $imageInfo;
        if ($width > $config->maxImageWidth || $height > $config->maxImageHeight) {
            throw new RuntimeException('The uploaded image is too large.');
        }

        $hash = hash('sha256', $binary);
        $extension = $config->allowedImageMimes[$mimeType];
        $storageDir = rtrim(WRITEPATH . 'uploads/media', DIRECTORY_SEPARATOR);
        $originalDir = $storageDir . DIRECTORY_SEPARATOR . 'original';
        $processedDir = $storageDir . DIRECTORY_SEPARATOR . 'processed';

        if (! is_dir($originalDir) && ! mkdir($originalDir, 0770, true) && ! is_dir($originalDir)) {
            throw new RuntimeException('Unable to create the media storage directory.');
        }

        if (! is_dir($processedDir) && ! mkdir($processedDir, 0770, true) && ! is_dir($processedDir)) {
            throw new RuntimeException('Unable to create the media storage directory.');
        }

        $storedName = bin2hex(random_bytes(16)) . '.' . $extension;
        $originalPath = $originalDir . DIRECTORY_SEPARATOR . $storedName;
        $processedPath = $processedDir . DIRECTORY_SEPARATOR . $storedName;

        if (! copy($tmpPath, $originalPath)) {
            throw new RuntimeException('Unable to store the uploaded file.');
        }

        $this->reencode($binary, $mimeType, $processedPath);

        return [
            'original_name' => $file->getClientName(),
            'stored_name'   => $storedName,
            'mime_type'     => $mimeType,
            'file_size'     => (int) ($file->getSize() ?? filesize($processedPath) ?? 0),
            'width'         => $width,
            'height'        => $height,
            'storage_path'  => str_replace(WRITEPATH, '', $processedPath),
            'hash'          => $hash,
        ];
    }

    private function reencode(string $binary, string $mimeType, string $destination): void
    {
        $image = imagecreatefromstring($binary);
        if ($image === false) {
            throw new RuntimeException('The uploaded image could not be processed.');
        }

        try {
            $saved = match ($mimeType) {
                'image/jpeg' => imagejpeg($image, $destination, 85),
                'image/png'  => imagepng($image, $destination, 6),
                'image/webp' => imagewebp($image, $destination, 82),
                default      => false,
            };
        } finally {
            imagedestroy($image);
        }

        if (! $saved) {
            throw new RuntimeException('The uploaded image could not be re-encoded.');
        }
    }
}
