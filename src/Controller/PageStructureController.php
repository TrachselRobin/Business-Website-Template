<?php

namespace App\Controller;

use App\Entity\Page;
use App\Enum\RoleName;
use App\Service\ContentDefinitionRegistry;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(RoleName::DEVELOPER->value)]
#[Route('/developer/pages', name: 'developer_pages_', methods: ['POST'])]
final class PageStructureController extends AbstractController
{
    #[Route('/save', name: 'save')]
    #[IsCsrfTokenValid('page_save')]
    public function save(Request $request, EntityManagerInterface $entityManager): RedirectResponse
    {
        $name = trim($request->request->getString('name'));
        $id = $request->request->getString('id');
        $slug = $id === 'home' ? '' : trim($request->request->getString('slug'));
        $reserved = ['admin', 'developer', 'locale', 'invitation', 'assets', 'uploads', 'bundles', 'build'];

        if ($name === '' || mb_strlen($name) > 160 || strlen($slug) > 80
            || in_array($slug, $reserved, true)
            || ($id !== 'home' && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug))) {
            $this->addFlash('error', 'cms.invalid');

            return $this->redirectToRoute('admin_pages');
        }

        $page = $id === ''
            ? new Page('page_' . bin2hex(random_bytes(12)), $name)
            : ($entityManager->find(Page::class, $id) ?? throw $this->createNotFoundException());

        $page->name = $name;
        $page->slug = $slug;
        $entityManager->persist($page);

        try {
            $entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            $this->addFlash('error', 'cms.invalid');
        }

        return $this->redirectToRoute('admin_pages');
    }

    #[Route('/{id}/layout', name: 'layout')]
    #[IsCsrfTokenValid('page_layout')]
    public function layout(
        string $id,
        Request $request,
        EntityManagerInterface $entityManager,
        ContentDefinitionRegistry $registry,
    ): RedirectResponse {
        $page = $entityManager->find(Page::class, $id) ?? throw $this->createNotFoundException();
        $layouts = $page->layouts ?? [];
        $action = $request->request->getString('action');
        if ($action === 'add') {
            $type = $request->request->getString('type');
            if (!in_array($type, $registry->layouts(), true)) {
                throw $this->createNotFoundException();
            }

            $layouts[] = ['type' => $type, 'key' => 'block_' . bin2hex(random_bytes(12))];
        } else {
            $key = $request->request->getString('key');
            $index = array_search($key, array_column($layouts, 'key'), true);
            if ($index === false) {
                throw $this->createNotFoundException();
            }

            $target = match ($action) {
                'up' => max(0, $index - 1),
                'down' => min(count($layouts) - 1, $index + 1),
                'remove' => null,
                default => throw $this->createNotFoundException(),
            };
            $item = array_splice($layouts, $index, 1);
            if ($target !== null) {
                array_splice($layouts, $target, 0, $item);
            }
        }

        $page->layouts = $layouts;
        $entityManager->flush();

        return $this->redirectToRoute('admin_pages', ['open' => $id, '_fragment' => $id]);
    }
}
