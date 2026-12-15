<?php

namespace App\EventSubscriber;

use App\Repository\UsageRepository;
use Doctrine\DBAL\Exception;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

final readonly class UsageSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private UsageRepository $usage,
        private LoggerInterface $logger,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::RESPONSE => ['onResponse', -100],
            LoginSuccessEvent::class => 'onLogin',
        ];
    }

    public function onResponse(ResponseEvent $event): void
    {
        $request = $event->getRequest();
        if (!$event->isMainRequest() || !$request->isMethod('GET') || !$event->getResponse()->isSuccessful()
            || !str_starts_with((string) $request->attributes->get('_route'), 'website_')
            || str_contains($request->headers->get('Sec-Purpose', ''), 'prefetch')
            || $request->headers->get('Purpose') === 'prefetch'
            || $request->headers->has('X-Sec-Purpose')) {
            return;
        }

        $this->record($this->usage->recordPageView(...));
    }

    public function onLogin(LoginSuccessEvent $event): void
    {
        if ($event->getFirewallName() === 'main') {
            $this->record($this->usage->recordSignIn(...));
        }
    }

    private function record(callable $increment): void
    {
        try {
            $increment();
        } catch (Exception $exception) {
            // An unavailable counter must not interrupt a page request or login.
            $this->logger->warning('Could not record website usage.', ['exception' => $exception]);
        }
    }
}
