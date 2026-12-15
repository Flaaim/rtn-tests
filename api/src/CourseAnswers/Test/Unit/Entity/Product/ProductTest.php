<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product;

use App\CourseAnswers\Entity\Product\Amount;
use App\CourseAnswers\Entity\Product\Product;
use App\CourseAnswers\Entity\Product\ProductId;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

/**
 * @internal
 * @coversNothing
 */
final class ProductTest extends TestCase
{
    public function testProduct(): void
    {
        $product = new Product(
            $id = ProductId::generate(),
            $name = 'Оказание первой помощи пострадавщим',
            $cipher = 'ОТ 201.1',
            $courseId = '16ededf8-9cc1-42a2-a978-8d64024796f4',
            $amount = new Amount('100.00', 'RUB'),
            $filePath = 'test/file',
            $slug = 'product-test-slug',
            $addedAt = new DateTimeImmutable('now'),
            $categoryId = Uuid::uuid4()->toString(),
        );

        self::assertEquals($id, $product->getId());
        self::assertEquals($name, $product->getName());
        self::assertEquals($cipher, $product->getCipher());
        self::assertEquals($courseId, $product->getCourseId());
        self::assertEquals($amount, $product->getAmount());
        self::assertEquals($filePath, $product->getFilePath());
        self::assertEquals($slug, $product->getSlug());
        self::assertEquals($addedAt, $product->getAddedAt());
        self::assertEquals($categoryId, $product->getCategoryId());
    }

    public function testEditProduct(): void
    {
        $product = new Product(
            ProductId::generate(),
            'Оказание первой помощи',
            'ОТ 201.1',
            '16ededf8-9cc1-42a2-a978-8d64024796f4',
            new Amount('100.00', 'RUB'),
            'test/file',
            'product-test-slug',
            new DateTimeImmutable('now'),
            Uuid::uuid4()->toString(),
        );

        $product->edit(
            $name = 'Основы промышленной безопасности',
            $cipher = 'ОТ 201.2',
            $amount = new Amount('105.00', 'RUB'),
            $filePath = 'test/file1',
            $slug = 'product-test-slug1',
            new DateTimeImmutable('now'),
        );

        self::assertEquals($name, $product->getName());
        self::assertEquals($cipher, $product->getCipher());
        self::assertEquals($amount, $product->getAmount());
        self::assertEquals($slug, $product->getSlug());
        self::assertEquals($filePath, $product->getFilePath());
    }
}
