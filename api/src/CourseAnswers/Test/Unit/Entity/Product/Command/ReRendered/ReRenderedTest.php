<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product\Command\ReRendered;

use App\CourseAnswers\Event\Product\ProductReRendered;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class ReRenderedTest extends TestCase
{
    public function testReRendered(): void
    {
        $product = new ProductBuilder()
            ->withFilePath('test.pdf')
            ->build();

        $product->reRenderFile('test1.pdf');

        self::assertEquals('test1.pdf', $product->getFilePath());

        $messages = $product->releaseEvents();

        self::assertCount(1, $messages);
        $message = end($messages);

        self::assertInstanceOf(ProductReRendered::class, $message);
    }
}
