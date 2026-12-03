<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product\Command\ChangeCategory;

use App\CourseAnswers\Test\Builder\ProductBuilder;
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
}
