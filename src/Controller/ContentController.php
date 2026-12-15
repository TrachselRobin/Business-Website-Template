<?php

namespace App\Controller;

use App\Entity\Media;
use App\Enum\RoleName;
use App\Service\{ContentService, ContentDefinitionRegistry};
use InvalidArgumentException;
use JsonException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\{Request, JsonResponse};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(RoleName::ADMIN->value)]
final class ContentController extends AbstractController
{
    #[Route('/admin/content/{page}/{component}/{field}', name: 'admin_content_save', methods: ['POST', 'DELETE'])]
    public function save(string $page, string $component, string $field, Request $request, ContentService $content, ContentDefinitionRegistry $registry): JsonResponse
    {
        if (!$this->isCsrfTokenValid('cms_edit', $request->headers->get('X-CSRF-Token', ''))) return $this->json(['error' => 'Invalid CSRF token'], 403);
        $filePath = null;
        try {
            $d = $registry->field($page, $component, $field);
            if ($request->isMethod('DELETE')) $content->reset($page, $component, $field);
            elseif ($d['type'] === 'image') {
                $file = $request->files->get('image');
                if (!$file instanceof UploadedFile || !$file->isValid() || $file->getSize() > 10 * 1024 * 1024) throw new InvalidArgumentException('Invalid image or size exceeds 10 MB');
                $info = @getimagesize($file->getPathname());
                $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                $mime = $file->getMimeType();
                if (!$info || !isset($extensions[$mime]) || $info['mime'] !== $mime || $info[0] * $info[1] > 40000000) throw new InvalidArgumentException('Unsupported image');
                $name = bin2hex(random_bytes(24)) . '.' . $extensions[$mime];
                $dir = $this->getParameter('kernel.project_dir') . '/public/uploads/media';
                $size = $file->getSize();
                $file->move($dir, $name);
                $filePath = $dir . '/' . $name;
                $content->save($page, $component, $field, null, new Media($name, $mime, $size));
                $filePath = null;
            } else {
                $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
                $content->save($page, $component, $field, $data['value'] ?? null);
            }
            return $this->json(['value' => $content->get($page, $component, $field)]);
        } catch (InvalidArgumentException|JsonException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        } finally {
            if ($filePath && is_file($filePath)) unlink($filePath);
        }
    }
}
