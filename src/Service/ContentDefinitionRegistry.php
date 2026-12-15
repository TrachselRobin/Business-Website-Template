<?php

namespace App\Service;

use App\Enum\ContentFieldType;
use InvalidArgumentException;

/**
 * @phpstan-type PageDefinition array{name: string, template: string, components: array<string, string>}
 * @phpstan-type FieldDefinition array{type: ContentFieldType, default: string|int, min?: int, max?: int}
 */
final class ContentDefinitionRegistry
{
    private const PAGES = [
        'home' => [
            'name' => 'Startseite',
            'template' => 'website/home.html.twig',
            'components' => ['about_company' => 'test', 'our_team' => 'test'],
        ],
    ];

    private const COMPONENTS = [
        'test' => [
            'image' => ['type' => ContentFieldType::IMAGE, 'default' => 'images/placeholders/image.svg'],
            'title' => ['type' => ContentFieldType::TEXT, 'default' => 'Über unser Unternehmen'],
            'description' => ['type' => ContentFieldType::TEXTAREA, 'default' => 'Wir stehen für Qualität, Innovation und langjährige Erfahrung.'],
            'employees' => ['type' => ContentFieldType::NUMBER, 'default' => 25, 'min' => 0, 'max' => 100000],
            'employees_label' => ['type' => ContentFieldType::TEXT, 'default' => 'Mitarbeiter'],
        ],
    ];

    /** @return array<string, PageDefinition> */
    public function pages(): array
    {
        return self::PAGES;
    }

    /** @return PageDefinition|null */
    public function page(string $page): ?array
    {
        return self::PAGES[$page] ?? null;
    }

    /** @return FieldDefinition */
    public function field(string $page, string $component, string $field): array
    {
        $layout = self::PAGES[$page]['components'][$component] ?? null;

        return self::COMPONENTS[$layout][$field] ?? throw new InvalidArgumentException('Unknown field');
    }
}
