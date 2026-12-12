<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product\Command\ChangeName;

use App\CourseAnswers\Service\SlugGenerator\SlugGeneratorByName;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class ChangeNameTest extends TestCase
{
    public function testChangeName(): void
    {
        $product = new ProductBuilder()
            ->withName('Работы на высоте')
            ->build();
        $slugGenerator = new SlugGeneratorByName();
        $newName = 'Работы повышенной опасности';

        $newSlug = $slugGenerator->generate($newName);
        $product->changeName($newName, $newSlug);

        self::assertEquals($newName, $product->getName());
        self::assertEquals($newSlug, $product->getSlug());
    }
}
