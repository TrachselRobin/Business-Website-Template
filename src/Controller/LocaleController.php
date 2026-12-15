<?php

namespace App\Controller;

use App\Enum\RoleName;
use App\Service\LocaleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LocaleController extends AbstractController
{
    #[Route('/locale/{locale}', name: 'app_locale_switch', methods: ['GET'])]
    public function switchLocale(string $locale, Request $request, LocaleService $localeService): Response
    {
        if ($locale === LocaleService::DEVELOPER_LOCALE) {
            $this->denyAccessUnlessGranted(RoleName::DEVELOPER->value);
        }

        if (!$localeService->selectLocale($request->getSession(), $locale)) {
            throw $this->createNotFoundException('Language not available.');
        }

        return $this->redirectToRoute('app_admin');
    }
}
