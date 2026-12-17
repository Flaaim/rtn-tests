<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product\Command\Archive;

use App\CourseAnswers\Test\Builder\ProductBuilder;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class ArchiveTest extends TestCase
{
    public function testArchive(): void
    {
        $product = new ProductBuilder()
            ->active()
            ->build();

        $product->archive();

        self::assertTrue($product->getStatus()->isArchived());
    }

    public function testArchiveAlready(): void
    {
        $product = new ProductBuilder()
            ->build();

        $product->archive();
        $product->archive();

        self::assertTrue($product->getStatus()->isArchived());
    }
}
