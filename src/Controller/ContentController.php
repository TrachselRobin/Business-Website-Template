<?php

namespace App\Controller;

use App\Enum\RoleName;
use App\Service\ContentService;
use InvalidArgumentException;
use JsonException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(RoleName::ADMIN->value)]
final class ContentController extends AbstractController
{
    #[Route('/admin/content/{page}/{component}/{field}', name: 'admin_content_save', methods: ['POST', 'DELETE'])]
    public function save(
        string         $page,
        string         $component,
        string         $field,
        Request        $request,
        ContentService $content,
    ): JsonResponse
    {
        if (!$this->isCsrfTokenValid('cms_edit', $request->headers->get('X-CSRF-Token'))) {
            return $this->json(['error' => 'Invalid CSRF token'], Response::HTTP_FORBIDDEN);
        }

        try {
            if ($request->isMethod('DELETE')) {
                $content->reset($page, $component, $field);
            } else {
                $value = $content->isImage($page, $component, $field)
                    ? $request->files->get('image')
                    : $this->readJsonValue($request);

                $content->save($page, $component, $field, $value);
            }

            return $this->json(['value' => $content->get($page, $component, $field)]);
        } catch (InvalidArgumentException|JsonException $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }

    private function readJsonValue(Request $request): mixed
    {
        $payload = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

        return $payload['value'] ?? null;
    }
}
