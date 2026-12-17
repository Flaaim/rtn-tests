<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product\Command\Rename;

use App\CourseAnswers\Service\SlugGenerator\ProductSlugGenerator;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use DomainException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class RenameTest extends TestCase
{
    public function testRename(): void
    {
        $product = new ProductBuilder()
            ->withName('Работы на высоте')
            ->build();
        $slugGenerator = new ProductSlugGenerator();
        $newName = 'Работы повышенной опасности';
        $newCipher = 'ОТ 1237.5';

        $newSlug = $slugGenerator->generate($newName, $newCipher);
        $product->rename($newName, $newCipher, $newSlug);

        self::assertEquals($newName, $product->getName());
        self::assertEquals($newSlug, $product->getSlug());
    }

    public function testRenameActive(): void
    {
        $product = new ProductBuilder()
            ->withName('Первая помощь')
            ->active()
            ->build();

        $slugGenerator = new ProductSlugGenerator();
        $newName = 'Работы повышенной опасности';
        $newCipher = 'ОТ 1237.5';

        $newSlug = $slugGenerator->generate($newName, $newCipher);
        self::expectException(DomainException::class);
        self::expectExceptionMessage('Can not rename active product.');

        $product->rename($newName, $newCipher, $newSlug);
    }
}
