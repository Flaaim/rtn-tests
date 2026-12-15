<?php

declare(strict_types=1);

namespace App\Course\Test\Unit\Entity\Course;

use App\Course\Entity\Course\Status;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class StatusTest extends TestCase
{
    public function testProcessing(): void
    {
        $status = new Status(Status::PROCESSING);

        self::assertEquals(Status::PROCESSING, $status->getValue());

        self::assertTrue($status->isProcessing());
        self::assertFalse($status->isCreated());
    }

    public function testInvalid(): void
    {
        self::expectException(InvalidArgumentException::class);
        new Status('invalid');
    }

    public function testCreated(): void
    {
        $status = new Status(Status::CREATED);
        self::assertEquals(Status::CREATED, $status->getValue());

        self::assertTrue($status->isCreated());
        self::assertFalse($status->isProcessing());
    }

    public function testCompleted(): void
    {
        $status = new Status(Status::COMPLETED);
        self::assertEquals(Status::COMPLETED, $status->getValue());

        self::assertTrue($status->isCompleted());
        self::assertFalse($status->isCreated());
    }

    public function testRendering(): void
    {
        $status = new Status(Status::RENDERING);

        self::assertEquals(Status::RENDERING, $status->getValue());

        self::assertTrue($status->isRendering());
    }
}
