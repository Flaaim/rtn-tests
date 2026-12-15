<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product;

use App\CourseAnswers\Entity\Product\Status;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class StatusTest extends TestCase
{
    public function testDraft(): void
    {
        $status = new Status(Status::DRAFT);

        self::assertEquals(Status::DRAFT, $status->getValue());

        self::assertTrue($status->isDraft());
    }

    public function testInvalid(): void
    {
        self::expectException(InvalidArgumentException::class);
        new Status('invalid');
    }

    public function testActive(): void
    {
        $status = new Status(Status::ACTIVE);
        self::assertEquals(Status::ACTIVE, $status->getValue());

        self::assertTrue($status->isActive());
    }

    public function testArchived(): void
    {
        $status = new Status(Status::ARCHIVED);
        self::assertEquals(Status::ARCHIVED, $status->getValue());

        self::assertTrue($status->isArchived());
    }
}
