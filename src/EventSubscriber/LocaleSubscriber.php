<?php

namespace App\EventSubscriber;

use App\Enum\RoleName;
use App\Service\LocaleService;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Translation\LocaleSwitcher;

class LocaleSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly Security       $security,
        private readonly LocaleSwitcher $localeSwitcher,
        private readonly LocaleService  $localeService
    ) {
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        if (!$request->hasPreviousSession()) {
            return;
        }

        $session = $request->getSession();
        $defaultLocale = $request->getDefaultLocale();

        $locale = $session->get('_locale', $defaultLocale);

        if ($locale === LocaleService::DEVELOPER_LOCALE && !$this->security->isGranted(RoleName::DEVELOPER->value)) {
            $locale = $session->get('_normal_locale', $defaultLocale);
        }

        if ($locale !== LocaleService::DEVELOPER_LOCALE && !$this->localeService->isAvailable($locale)) {
            $locale = $defaultLocale;
        }

        $session->set('_locale', $locale);

        $request->setLocale($locale);
        $this->localeSwitcher->setLocale($locale);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 0],
        ];
    }
}
