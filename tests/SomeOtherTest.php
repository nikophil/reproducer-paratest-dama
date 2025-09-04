<?php

namespace App\Tests;

use App\Entity\SomeEntity;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Zenstruck\Foundry\Test\Factories;

use function Zenstruck\Foundry\Persistence\repository;

class SomeOtherTest extends KernelTestCase
{
    use Factories;

    public static function provide_data_1(): iterable
    {
        yield [repository(SomeEntity::class)->random()];
    }

    #[Test]
    #[DataProvider('provide_data_1')]
    public function some_test_1(SomeEntity $entity): void
    {
        repository(SomeEntity::class)->assert()->exists(['id' => $entity->id]);
    }

    public static function provide_data_2(): iterable
    {
        yield [repository(SomeEntity::class)->random()];
    }

    #[Test]
    #[DataProvider('provide_data_2')]
    public function some_test(SomeEntity $entity): void
    {
        repository(SomeEntity::class)->assert()->exists(['id' => $entity->id]);
    }
}
