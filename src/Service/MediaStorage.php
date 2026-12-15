<?php

namespace App\Service;

use App\Entity\Media;
use InvalidArgumentException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final readonly class MediaStorage
{
    public const DIRECTORY = 'uploads/media';
    private const MAX_BYTES = 10 * 1024 * 1024;
    private const MAX_PIXELS = 40_000_000;
    private const EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function __construct(
        #[Autowire('%kernel.project_dir%/public')]
        private string $publicDirectory,
    ) {
    }

    public function storeImage(mixed $upload): Media
    {
        if (!$upload instanceof UploadedFile || !$upload->isValid() || $upload->getSize() > self::MAX_BYTES) {
            throw new InvalidArgumentException('Invalid image or size exceeds 10 MB');
        }

        $mimeType = $this->validateImage($upload);
        $filename = bin2hex(random_bytes(24)) . '.' . self::EXTENSIONS[$mimeType];
        $media = new Media($filename, $mimeType, $upload->getSize());
        $upload->move($this->publicDirectory . '/' . self::DIRECTORY, $filename);

        return $media;
    }

    private function validateImage(UploadedFile $upload): string
    {
        $imageInfo = @getimagesize($upload->getPathname());
        $mimeType = $upload->getMimeType();

        if (!$imageInfo || !isset(self::EXTENSIONS[$mimeType]) || $imageInfo['mime'] !== $mimeType
            || $imageInfo[0] * $imageInfo[1] > self::MAX_PIXELS) {
            throw new InvalidArgumentException('Unsupported image');
        }

        return $mimeType;
    }

    public function discard(Media $media): void
    {
        $path = $this->publicDirectory . '/' . self::DIRECTORY . '/' . $media->id;
        if (is_file($path)) {
            unlink($path);
        }
    }
}
