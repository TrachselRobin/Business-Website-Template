<?php

namespace App\Twig;

use App\Service\ContentService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class ContentExtension extends AbstractExtension
{
    public function __construct(private ContentService $content)
    {
    }

    public function getFunctions(): array
    {
        return [new TwigFunction('content_field', [$this->content, 'get'])];
    }
}
