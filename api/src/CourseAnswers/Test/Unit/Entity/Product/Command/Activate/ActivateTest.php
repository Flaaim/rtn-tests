<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product\Command\Activate;

use App\CourseAnswers\Entity\Product\Amount;
use App\CourseAnswers\Entity\Product\Product;
use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use DateTimeImmutable;
use DomainException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class ActivateTest extends TestCase
{
    public function testActivate(): void
    {
        $product = new ProductBuilder()
            ->withAmount(new Amount('100.00'))
            ->build();

        $product->activate();

        self::assertTrue($product->getStatus()->isActive());
    }

    public function testActivateWithOutAmount(): void
    {
        $product = new Product(
            ProductId::generate(),
            'Оказание первой помощи пострадавщим',
            'ОТ 201.1',
            '16ededf8-9cc1-42a2-a978-8d64024796f4',
            'test/file',
            'product-test-slug',
            new DateTimeImmutable('now'),
        );

        self::expectException(DomainException::class);
        self::expectExceptionMessage('Can not activate product without amount.');
        $product->activate();
    }

    public function testActivateWithOutCategory(): void
    {
        $product = new Product(
            ProductId::generate(),
            'Оказание первой помощи пострадавщим',
            'ОТ 201.1',
            '16ededf8-9cc1-42a2-a978-8d64024796f4',
            'test/file',
            'product-test-slug',
            new DateTimeImmutable('now'),
            new Amount('100.00')
        );

        self::expectException(DomainException::class);
        self::expectExceptionMessage('Can not activate product without category.');
        $product->activate();
    }

    public function testActivateAlready(): void
    {
        $product = new ProductBuilder()
            ->withAmount(new Amount('100.00'))
            ->active()
            ->build();

        $product->activate();
    }
}
