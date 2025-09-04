<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class SomeEntity
{
    #[ORM\Id]
    #[ORM\Column]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    public ?int $id = null;

    public function __construct(
        #[ORM\Column()]
        private string $name
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }
}
