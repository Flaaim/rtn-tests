<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product\Command\ChangeCategory;

use App\CourseAnswers\Test\Builder\ProductBuilder;
use DomainException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class ChangeCategoryTest extends TestCase
{
    public function testChangeCategory(): void
    {
        $product = new ProductBuilder()
            ->withCategoryId('9bae0d3b-5ac4-44a6-9251-013bfe70feaf')
            ->build();

        $product->changeCategory($newCategoryId = '4b70d1ac-15b2-4ab6-b9a8-eb41f9b801a1');

        self::assertEquals($newCategoryId, $product->getCategoryId());
    }

    public function testChangeCategorySame(): void
    {
        $product = new ProductBuilder()
            ->withCategoryId('9bae0d3b-5ac4-44a6-9251-013bfe70feaf')
            ->build();

        $product->changeCategory('9bae0d3b-5ac4-44a6-9251-013bfe70feaf');

        self::assertEquals('9bae0d3b-5ac4-44a6-9251-013bfe70feaf', $product->getCategoryId());
    }

    public function testChangeCategoryActive(): void
    {
        $product = new ProductBuilder()
            ->withCategoryId('9bae0d3b-5ac4-44a6-9251-013bfe70feaf')
            ->active()
            ->build();

        self::expectException(DomainException::class);
        self::expectExceptionMessage('Can not change category an active product.');

        $product->changeCategory('4b70d1ac-15b2-4ab6-b9a8-eb41f9b801a1');
    }
}
