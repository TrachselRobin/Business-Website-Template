<?php

namespace App\Service;

use App\Entity\ContentField;
use App\Entity\Media;
use App\Enum\ContentFieldType;
use App\Repository\ContentFieldRepository;
use InvalidArgumentException;
use Symfony\Component\Asset\Packages;
use Throwable;

/** @phpstan-import-type FieldDefinition from ContentDefinitionRegistry */
final readonly class ContentService
{
    public function __construct(
        private ContentFieldRepository $fields,
        private ContentDefinitionRegistry $registry,
        private MediaStorage $mediaStorage,
        private Packages $assets,
    ) {
    }

    public function isImage(string $page, string $component, string $field): bool
    {
        return $this->registry->field($page, $component, $field)['type'] === ContentFieldType::IMAGE;
    }

    public function get(string $page, string $component, string $field): mixed
    {
        $definition = $this->registry->field($page, $component, $field);
        $contentField = $this->fields->findField($page, $component, $field);

        if ($definition['type'] === ContentFieldType::IMAGE) {
            $path = $contentField?->media
                ? MediaStorage::DIRECTORY . '/' . $contentField->media->id
                : $definition['default'];

            return $this->assets->getUrl($path);
        }

        return $contentField?->type === $definition['type']->value
            ? $contentField->value
            : $definition['default'];
    }

    public function save(string $page, string $component, string $field, mixed $value): void
    {
        $definition = $this->registry->field($page, $component, $field);
        if ($definition['type'] === ContentFieldType::IMAGE) {
            $media = $this->mediaStorage->storeImage($value);
            try {
                $this->saveField($page, $component, $field, ContentFieldType::IMAGE, null, $media);
            } catch (Throwable $exception) {
                $this->mediaStorage->discard($media);
                throw $exception;
            }

            return;
        }

        $this->validateValue($definition, $value);
        $this->saveField($page, $component, $field, $definition['type'], $value);
    }

    private function saveField(
        string $page,
        string $component,
        string $field,
        ContentFieldType $type,
        mixed $value,
        ?Media $media = null,
    ): void {
        $contentField = $this->fields->findField($page, $component, $field);
        if ($contentField === null) {
            $pageEntity = $this->fields->findOrCreatePage($page, $this->registry->page($page)['name']);
            $contentField = new ContentField($pageEntity, $component, $field, $type->value);
        }

        $contentField->type = $type->value;
        $contentField->value = $value;
        $contentField->media = $media;
        $this->fields->save($contentField);
    }

    /** @param FieldDefinition $definition */
    private function validateValue(array $definition, mixed $value): void
    {
        if ($definition['type'] === ContentFieldType::NUMBER) {
            if (!is_int($value) || $value < $definition['min'] || $value > $definition['max']) {
                throw new InvalidArgumentException('Invalid number');
            }

            return;
        }

        if ($definition['type'] === ContentFieldType::LINK) {
            if (!is_string($value) || !$this->isValidLink($value)) {
                throw new InvalidArgumentException('Use an HTTPS or HTTP URL, /path, #anchor, mailto: or tel:');
            }

            return;
        }

        $singleLine = $definition['type'] === ContentFieldType::TEXT;
        $maxLength = $singleLine ? 1000 : 20000;
        if (!is_string($value) || strlen($value) > $maxLength || ($singleLine && preg_match('/[\r\n]/', $value))) {
            throw new InvalidArgumentException('Invalid text');
        }
    }

    private function isValidLink(string $url): bool
    {
        if ($url === '') {
            return true;
        }

        if (strlen($url) > 2048 || preg_match('/[\x00-\x20\x7f\\\\]/', $url)) {
            return false;
        }

        return match (true) {
            str_starts_with($url, '/') => !str_starts_with($url, '//'),
            str_starts_with($url, '#') => true,
            str_starts_with($url, 'mailto:') => filter_var(substr($url, 7), FILTER_VALIDATE_EMAIL) !== false,
            str_starts_with($url, 'tel:') => preg_match('/^tel:\+?[0-9().-]+$/D', $url) === 1,
            default => preg_match('~^https?://~i', $url) === 1 && filter_var($url, FILTER_VALIDATE_URL) !== false,
        };
    }

    public function reset(string $page, string $component, string $field): void
    {
        $this->registry->field($page, $component, $field);
        $contentField = $this->fields->findField($page, $component, $field);
        if ($contentField !== null) {
            $this->fields->remove($contentField);
        }
    }
}
