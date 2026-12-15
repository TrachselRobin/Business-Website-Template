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

        $singleLine = $definition['type'] === ContentFieldType::TEXT;
        $maxLength = $singleLine ? 1000 : 20000;
        if (!is_string($value) || strlen($value) > $maxLength || ($singleLine && preg_match('/[\r\n]/', $value))) {
            throw new InvalidArgumentException('Invalid text');
        }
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
