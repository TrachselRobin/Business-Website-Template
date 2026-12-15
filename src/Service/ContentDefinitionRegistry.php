<?php

namespace App\Service;

use InvalidArgumentException;

final class ContentDefinitionRegistry
{
    public const PAGES = ['home' => ['name' => 'Startseite', 'template' => 'website/home.html.twig', 'components' => ['about_company' => 'test', 'our_team' => 'test']]];
    public const COMPONENTS = ['test' => [
        'image' => ['type' => 'image', 'default' => 'images/placeholders/image.svg'],
        'title' => ['type' => 'text', 'default' => 'Über unser Unternehmen'],
        'description' => ['type' => 'textarea', 'default' => 'Wir stehen für Qualität, Innovation und langjährige Erfahrung.'],
        'employees' => ['type' => 'number', 'default' => 25, 'min' => 0, 'max' => 100000],
        'employees_label' => ['type' => 'text', 'default' => 'Mitarbeiter'],
    ]];

    public function field(string $page, string $component, string $field): array
    {
        $layout = self::PAGES[$page]['components'][$component] ?? null;
        return self::COMPONENTS[$layout][$field] ?? throw new InvalidArgumentException('Unknown field');
    }
}
