<?php

namespace App\Controller;

use App\Enum\RoleName;
use App\Service\ContentDefinitionRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/** @phpstan-import-type PageDefinition from ContentDefinitionRegistry */
#[IsGranted(RoleName::ADMIN->value)]
final class AdminPageController extends AbstractController
{
    public function __construct(private readonly ContentDefinitionRegistry $registry)
    {
    }

    #[Route('/admin/pages', name: 'admin_pages', methods: ['GET'])]
    public function pages(): Response
    {
        if (!$this->isGranted(RoleName::DEVELOPER->value)) {
            return $this->redirectToRoute('admin_page_edit', ['page' => 'home']);
        }

        return $this->render('admin/pages/index.html.twig', ['pages' => $this->registry->pages()]);
    }

    #[Route('/admin/pages/{page}', name: 'admin_page_edit', methods: ['GET'])]
    public function edit(string $page): Response
    {
        $this->definition($page);

        return $this->render('admin/pages/edit.html.twig', ['page' => $page]);
    }

    #[Route('/admin/preview/{page}', name: 'admin_page_preview', methods: ['GET'])]
    public function preview(string $page): Response
    {
        $definition = $this->definition($page);
        $response = $this->render($definition['template'], [
            'page_key' => $page,
            'definition' => $definition,
            'edit_mode' => true,
        ]);
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        return $response;
    }

    /** @return PageDefinition */
    private function definition(string $page): array
    {
        return $this->registry->page($page) ?? throw $this->createNotFoundException();
    }
}
