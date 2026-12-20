<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Order;

use App\CourseAnswers\Entity\Order\Status;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class StatusTest extends TestCase
{
    public function testPaid(): void
    {
        $status = new Status(Status::PAID);

        self::assertEquals(Status::PAID, $status->getValue());

        self::assertTrue($status->isPaid());
    }

    public function testPending(): void
    {
        $status = new Status(Status::PENDING);

        self::assertEquals(Status::PENDING, $status->getValue());

        self::assertTrue($status->isPending());
    }

    public function testRejected(): void
    {
        $status = new Status(Status::REJECTED);

        self::assertEquals(Status::REJECTED, $status->getValue());

        self::assertTrue($status->isRejected());
    }

    public function testInvalid(): void
    {
        self::expectException(InvalidArgumentException::class);
        new Status('invalid');
    }

    public function testEmpty(): void
    {
        self::expectException(InvalidArgumentException::class);
        new Status('');
    }
}
