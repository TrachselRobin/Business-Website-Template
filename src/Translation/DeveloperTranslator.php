<?php

namespace App\Translation;

use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\DependencyInjection\Attribute\AutowireDecorated;
use Symfony\Component\Translation\MessageCatalogueInterface;
use Symfony\Component\Translation\TranslatorBagInterface;
use Symfony\Contracts\Translation\LocaleAwareInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AsDecorator(decorates: 'translator')]
class DeveloperTranslator implements
    TranslatorInterface,
    TranslatorBagInterface,
    LocaleAwareInterface
{
    public function __construct(
        #[AutowireDecorated]
        private readonly TranslatorInterface&TranslatorBagInterface&LocaleAwareInterface $translator
    ) {
    }

    /** @param array<string, mixed> $parameters */
    public function trans(
        ?string $id,
        array   $parameters = [],
        ?string $domain = null,
        ?string $locale = null
    ): string {
        $locale ??= $this->getLocale();

        if ($locale === 'dev') {
            return $id ?? '';
        }

        return $this->translator->trans(
            $id,
            $parameters,
            $domain,
            $locale
        );
    }

    public function getLocale(): string
    {
        return $this->translator->getLocale();
    }

    public function setLocale(string $locale): void
    {
        $this->translator->setLocale($locale);
    }

    public function getCatalogue(
        ?string $locale = null
    ): MessageCatalogueInterface {
        return $this->translator->getCatalogue($locale);
    }

    public function getCatalogues(): array
    {
        return $this->translator->getCatalogues();
    }
}
