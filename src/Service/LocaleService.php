<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Intl\Locales;

class LocaleService
{
    public const DEVELOPER_LOCALE = 'dev';

    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir
    ) {
    }

    public function selectLocale(SessionInterface $session, string $locale): bool
    {
        if ($locale !== self::DEVELOPER_LOCALE) {
            if (!$this->isAvailable($locale)) {
                return false;
            }

            $session->set('_normal_locale', $locale);
        }

        $session->set('_locale', $locale);

        return true;
    }

    /** @return array<string, string> */
    public function getAvailableLocales(): array
    {
        $languages = [];

        $files = glob(
            $this->projectDir . '/translations/messages.*.yaml'
        ) ?: [];

        foreach ($files as $file) {
            $locale = explode('.', basename($file))[1];

            if ($locale === self::DEVELOPER_LOCALE || !Locales::exists($locale)) {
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
