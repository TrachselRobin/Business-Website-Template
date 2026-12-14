<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

class RandomImageService
{
    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    )
    {
    }

    public function getRandomImage(string $folder): ?string
    {
        $directory = $this->projectDir . '/assets/images/' . $folder;

        $images = glob(
            $directory . '/*.{jpg,jpeg,png,webp,avif}',
            GLOB_BRACE
        );

        if (!$images) {
            return null;
        }

        return 'images/' . $folder . '/' .
            basename($images[array_rand($images)]);
    }
}
