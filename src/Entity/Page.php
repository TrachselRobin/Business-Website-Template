<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'cms_page')]
class Page
{
    #[ORM\Id, ORM\Column(length: 80)]
    public string $id;

    #[ORM\Column(length: 160)]
    public string $name;

    public function __construct(string $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }
}
