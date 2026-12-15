<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'daily_usage')]
class DailyUsage
{
    #[ORM\Id, ORM\Column(length: 10)]
    public string $dateKey;

    #[ORM\Column(options: ['default' => 0])]
    public int $pageViews = 0;

    #[ORM\Column(options: ['default' => 0])]
    public int $signIns = 0;
}
