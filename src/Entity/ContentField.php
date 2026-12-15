<?php

namespace App\Entity;

use App\Repository\ContentFieldRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContentFieldRepository::class)]
#[ORM\Table(name: 'cms_field')]
class ContentField
{
    #[ORM\Id, ORM\Column(length: 64)]
    public string $id;

    #[ORM\ManyToOne, ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    public Page $page;

    #[ORM\Column(length: 80)]
    public string $componentKey;

    #[ORM\Column(length: 80)]
    public string $fieldKey;

    #[ORM\Column(length: 12)]
    public string $type;

    #[ORM\Column(type: 'json', nullable: true)]
    public mixed $value = null;

    #[ORM\ManyToOne]
    public ?Media $media = null;

    public function __construct(Page $page, string $component, string $field, string $type)
    {
        $this->id = self::key($page->id, $component, $field);
        $this->page = $page;
        $this->componentKey = $component;
        $this->fieldKey = $field;
        $this->type = $type;
    }

    public static function key(string $page, string $component, string $field): string
    {
        return hash('sha256', json_encode([$page, $component, $field], JSON_THROW_ON_ERROR));
    }
}
