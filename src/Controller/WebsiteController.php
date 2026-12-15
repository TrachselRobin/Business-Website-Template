<?php

namespace App\Controller;

use App\Entity\Page;
use App\Service\ContentDefinitionRegistry;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WebsiteController extends AbstractController
{
    #[Route('/', name: 'website_home', methods: ['GET'])]
    #[Route('/{slug}', name: 'website_page', requirements: ['slug' => '[a-z0-9]+(?:-[a-z0-9]+)*'], methods: ['GET'], priority: -10)]
    public function show(EntityManagerInterface $entityManager, ContentDefinitionRegistry $registry, string $slug = ''): Response
    {
        $page = $entityManager->getRepository(Page::class)->findOneBy(['slug' => $slug]);
        if ($page === null) {
            throw $this->createNotFoundException();
        }

        $definition = $registry->page($page->id) ?? throw $this->createNotFoundException();

        return $this->render($definition['template'], [
            'page_key' => $page->id,
            'definition' => $definition,
            'edit_mode' => false,
        ]);
    }
}
