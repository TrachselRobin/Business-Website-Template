<?php

namespace App\Controller;

use App\Enum\RoleName;
use App\Service\ContentDefinitionRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class WebsiteController extends AbstractController
{
    #[Route('/', name: 'website_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('website/home.html.twig', ['edit_mode' => false]);
    }

    #[Route('/admin/pages', name: 'admin_pages', methods: ['GET'])]
    #[IsGranted(RoleName::ADMIN->value)]
    public function pages(): Response
    {
        return $this->render('admin/pages/index.html.twig', ['pages' => ContentDefinitionRegistry::PAGES]);
    }

    #[Route('/admin/pages/{page}', name: 'admin_page_edit', methods: ['GET'])]
    #[IsGranted(RoleName::ADMIN->value)]
    public function edit(string $page): Response
    {
        $this->definition($page);
        return $this->render('admin/pages/edit.html.twig', ['page' => $page]);
    }

    #[Route('/admin/preview/{page}', name: 'admin_page_preview', methods: ['GET'])]
    #[IsGranted(RoleName::ADMIN->value)]
    public function preview(string $page): Response
    {
        $r = $this->render($this->definition($page)['template'], ['edit_mode' => true]);
        $r->headers->set('Cache-Control', 'private, no-store');
        $r->headers->set('X-Frame-Options', 'SAMEORIGIN');
        return $r;
    }

    private function definition(string $page): array
    {
        return ContentDefinitionRegistry::PAGES[$page] ?? throw $this->createNotFoundException();
    }
}
