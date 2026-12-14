<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Intl\Locales;

class LocaleService
{
    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir
    )
    {
    }

    public function getAvailableLocales(): array
    {
        $languages = [];

        $files = glob(
            $this->projectDir . '/translations/messages.*.yaml'
        ) ?: [];

        foreach ($files as $file) {
            $locale = explode('.', basename($file))[1];

            if ($locale === 'dev' || !Locales::exists($locale)) {
                continue;
            }

            $languages[$locale] = ucfirst(
                Locales::getName($locale, $locale)
            );
        }

        asort($languages);

        return $languages;
    }

    public function isAvailable(string $locale): bool
    {
        return array_key_exists(
            $locale,
            $this->getAvailableLocales()
        );
    }
}
