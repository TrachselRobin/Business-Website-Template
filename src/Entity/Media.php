<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'cms_media')]
class Media
{
    #[ORM\Id, ORM\Column(length: 80)]
    public string $id;

    #[ORM\Column(length: 100)]
    public string $mime;

    #[ORM\Column]
    public int $size;

    public function __construct(string $id, string $mime, int $size)
    {
        $this->id = $id;
        $this->mime = $mime;
        $this->size = $size;
    }
}
