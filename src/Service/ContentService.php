<?php

namespace App\Service;

use App\Entity\{Page, ContentField, Media};
use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;
use Symfony\Component\Asset\Packages;

final class ContentService
{
    public function __construct(private EntityManagerInterface $em, private ContentDefinitionRegistry $registry, private Packages $assets)
    {
    }

    public function get(string $page, string $component, string $field): mixed
    {
        $definition = $this->registry->field($page, $component, $field);
        $row = $this->em->find(ContentField::class, ContentField::key($page, $component, $field));
        if ($definition['type'] === 'image') return $row?->media ? $this->assets->getUrl('uploads/media/' . $row->media->id) : $this->assets->getUrl($definition['default']);
        return $row && $row->type === $definition['type'] ? $row->value : $definition['default'];
    }

    public function save(string $page, string $component, string $field, mixed $value, ?Media $media = null): void
    {
        $d = $this->registry->field($page, $component, $field);
        if ($d['type'] === 'image') {
            if (!$media) throw new InvalidArgumentException('Image required');
        } elseif ($d['type'] === 'number') {
            if (!is_int($value) || $value < $d['min'] || $value > $d['max']) throw new InvalidArgumentException('Invalid number');
        } elseif (!is_string($value) || strlen($value) > ($d['type'] === 'text' ? 1000 : 20000) || ($d['type'] === 'text' && preg_match('/[\r\n]/', $value))) throw new InvalidArgumentException('Invalid text');
        $p = $this->em->find(Page::class, $page) ?? new Page($page, ContentDefinitionRegistry::PAGES[$page]['name']);
        $this->em->persist($p);
        $row = $this->em->find(ContentField::class, ContentField::key($page, $component, $field)) ?? new ContentField($p, $component, $field, $d['type']);
        $row->type = $d['type'];
        $row->value = $value;
        $row->media = $media;
        if ($media) $this->em->persist($media);
        $this->em->persist($row);
        $this->em->flush();
    }

    public function reset(string $page, string $component, string $field): void
    {
        $this->registry->field($page, $component, $field);
        if ($row = $this->em->find(ContentField::class, ContentField::key($page, $component, $field))) {
            $this->em->remove($row);
            $this->em->flush();
        }
    }
}
