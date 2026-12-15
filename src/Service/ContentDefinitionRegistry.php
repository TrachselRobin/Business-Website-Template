<?php

namespace App\Service;

use App\Entity\Page;
use App\Enum\ContentFieldType;
use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;

/**
 * @phpstan-type PageDefinition array{name: string, slug: string, template: string, components: array<string, string>}
 * @phpstan-type FieldDefinition array{type: ContentFieldType, default: string|int, min?: int, max?: int}
 */
final class ContentDefinitionRegistry
{
    private const IMAGE = ['type' => ContentFieldType::IMAGE, 'default' => 'images/placeholders/image.svg'];
    private const LINK = ['type' => ContentFieldType::LINK, 'default' => ''];
    private const TITLE = ['type' => ContentFieldType::TEXT, 'default' => 'Titel'];
    private const TEXT = ['type' => ContentFieldType::TEXTAREA, 'default' => 'Text'];
    private const ACTION = [
        'label' => ['type' => ContentFieldType::TEXT, 'default' => 'Mehr erfahren'],
        'url' => self::LINK,
    ];

    /** @var array<string, array<string, FieldDefinition>> */
    private readonly array $components;

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
        $intro = ['title' => self::TITLE, 'description' => self::TEXT];
        $imageText = ['image' => self::IMAGE] + $intro + self::ACTION;
        $column = ['title' => self::TITLE, 'text' => self::TEXT];

        $this->components = [
            'intro' => $intro,
            'image_text' => $imageText,
            'text_image' => $imageText,
            'contrast' => $imageText,
            'image_pair' => self::repeat(['image' => self::IMAGE], 2),
            'gallery' => self::repeat(['image' => self::IMAGE]),
            'columns' => self::repeat($column),
            'cards' => self::repeat(['image' => self::IMAGE] + $column + self::ACTION),
            'faq' => self::repeat([
                'title' => ['type' => ContentFieldType::TEXT, 'default' => 'Frage'],
                'text' => ['type' => ContentFieldType::TEXTAREA, 'default' => 'Antwort'],
            ]),
            'quote' => [
                'quote' => ['type' => ContentFieldType::TEXTAREA, 'default' => 'Zitat'],
                'author' => ['type' => ContentFieldType::TEXT, 'default' => 'Name'],
            ],
            'call_to_action' => $intro + self::ACTION,
            'statistics' => self::repeat([
                'title' => ['type' => ContentFieldType::TEXT, 'default' => '25'],
                'text' => ['type' => ContentFieldType::TEXTAREA, 'default' => 'Mitarbeiter'],
            ]),
            'social_links' => self::repeat([
                'image' => self::IMAGE,
                'title' => ['type' => ContentFieldType::TEXT, 'default' => 'Profil'],
                'url' => self::LINK,
            ]),
            'test' => [
                'image' => self::IMAGE,
                'title' => ['type' => ContentFieldType::TEXT, 'default' => 'Über unser Unternehmen'],
                'description' => ['type' => ContentFieldType::TEXTAREA, 'default' => 'Wir stehen für Qualität, Innovation und langjährige Erfahrung.'],
                'employees' => ['type' => ContentFieldType::NUMBER, 'default' => 25, 'min' => 0, 'max' => 100000],
                'employees_label' => ['type' => ContentFieldType::TEXT, 'default' => 'Mitarbeiter'],
            ],
        ];
    }

    /**
     * @param array<string, FieldDefinition> $fields
     * @return array<string, FieldDefinition>
     */
    private static function repeat(array $fields, int $count = 3): array
    {
        $definitions = [];
        for ($index = 1; $index <= $count; ++$index) {
            foreach ($fields as $key => $definition) {
                $definitions[$key . '_' . $index] = $definition;
            }
        }

        return $definitions;
    }

    /** @return array<string, PageDefinition> */
    public function pages(): array
    {
        $pages = [];
        $records = $this->entityManager->getRepository(Page::class)->findBy([], ['name' => 'ASC']);
        foreach ($records as $record) {
            if ($record->slug !== null) {
                $pages[$record->id] = $this->describe($record);
            }
        }

        return array_intersect_key($pages, ['home' => true]) + $pages;
    }

    /** @return PageDefinition|null */
    public function page(string $page): ?array
    {
        $record = $this->entityManager->find(Page::class, $page);

        return $record?->slug !== null ? $this->describe($record) : null;
    }

    /** @return PageDefinition */
    private function describe(Page $page): array
    {
        return [
            'name' => $page->name,
            'slug' => (string) $page->slug,
            'template' => 'website/home.html.twig',
            'components' => array_column($page->layouts ?? [], 'type', 'key'),
        ];
    }

    /** @return list<string> */
    public function layouts(): array
    {
        return array_keys($this->components);
    }

    /** @return FieldDefinition */
    public function field(string $page, string $component, string $field): array
    {
        $layout = $this->page($page)['components'][$component] ?? null;

        return $this->components[$layout][$field] ?? throw new InvalidArgumentException('Unknown field');
    }
}
