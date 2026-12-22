<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Order\Command\MarkAsPaid;

use App\CourseAnswers\Entity\Order\Order;
use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderItem;
use App\CourseAnswers\Entity\Order\Status;
use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Event\Order\OrderPaid;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

/**
 * @internal
 * @coversNothing
 */
final class MarkAsPaidTest extends TestCase
{
    public function testMarkAsPaid(): void
    {
        $item1 = new OrderItem('7d1a8ea8-8419-4e7c-9682-1cf109bd3d62', '450.00');
        $order = new Order(
            $orderId = new OrderId(Uuid::uuid4()->toString()),
            [$item1],
            new Email('test@email.ru'),
            new DateTimeImmutable('now'),
        );
        $order->releaseEvents();

        $order->markAsPaid(new DateTimeImmutable('now'));

        self::assertEquals(Status::paid(), $order->getStatus());

        $messages = $order->releaseEvents();
        self::assertCount(1, $messages);

        $message = end($messages);

        self::assertInstanceOf(OrderPaid::class, $message);
        self::assertEquals($orderId->getValue(), $message->orderId);
    }
}
