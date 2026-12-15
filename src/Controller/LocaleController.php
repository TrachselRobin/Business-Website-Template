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
    #[Route(
        '/locale/{locale}',
        name: 'app_locale_switch',
        methods: ['GET']
    )]
    public function switchLocale(
        string        $locale,
        Request       $request,
        LocaleService $localeService
    ): Response
    {
        $session = $request->getSession();

        if ($locale === 'dev') {
            $this->denyAccessUnlessGranted(RoleName::DEVELOPER->value);
        } else {
            if (!$localeService->isAvailable($locale)) {
                throw $this->createNotFoundException(
                    'Language not available.'
                );
            }

            $session->set('_normal_locale', $locale);
        }

        $session->set('_locale', $locale);

        return $this->redirectToRoute('app_admin');
    }
}
