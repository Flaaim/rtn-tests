<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product;

use App\CourseAnswers\Entity\Product\Product;
use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Entity\Product\Status;
use App\CourseAnswers\Event\Product\ProductCreated;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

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
            $filePath = 'test/file',
            $slug = 'product-test-slug',
            $addedAt = new DateTimeImmutable('now'),
        );

        self::assertEquals($id, $product->getId());
        self::assertEquals($name, $product->getName());
        self::assertEquals($cipher, $product->getCipher());
        self::assertEquals($courseId, $product->getCourseId());
        self::assertEquals($filePath, $product->getFilePath());
        self::assertEquals($slug, $product->getSlug());
        self::assertEquals($addedAt, $product->getAddedAt());
        self::assertEquals(Status::draft(), $product->getStatus());

        $messages = $product->releaseEvents();

        self::assertCount(1, $messages);

        $message = end($messages);

        self::assertInstanceOf(ProductCreated::class, $message);
    }
}
