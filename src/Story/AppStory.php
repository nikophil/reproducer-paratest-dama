<?php

namespace App\Story;

use App\Entity\SomeEntity;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;
use function Zenstruck\Foundry\Persistence\persistent_factory;

#[AsFixture(name: 'main')]
final class AppStory extends Story
{
    public function build(): void
    {
        persistent_factory(SomeEntity::class, fn(int $i) => ['name' => "name $i"])->many(10)->create();
    }
}
