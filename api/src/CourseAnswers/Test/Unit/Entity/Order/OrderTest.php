<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Order;

use App\CourseAnswers\Entity\Order\Order;
use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderItem;
use App\CourseAnswers\Entity\Order\Status;
use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Event\Order\OrderCreated;
use DateTimeImmutable;
use DomainException;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

/**
 * @internal
 * @coversNothing
 */
final class OrderTest extends TestCase
{
    public function testOrder(): void
    {
        $order = new Order(
            $id = new OrderId(Uuid::uuid4()->toString()),
            $items = [new OrderItem('7d1a8ea8-8419-4e7c-9682-1cf109bd3d62', '450.00')],
            $email = new Email('test@email.ru'),
            $createdAt = new DateTimeImmutable('now'),
        );

        self::assertEquals($id->getValue(), $order->getId()->getValue());
        self::assertEquals($items[0], $order->getItems()[0]);
        self::assertEquals($email, $order->getEmail());
        self::assertEquals($createdAt, $order->getCreatedAt());
        self::assertEquals(Status::pending(), $order->getStatus());
        self::assertNull($order->getUserId());

        $messages = $order->releaseEvents();
        self::assertCount(1, $messages);

        $message = end($messages);

        self::assertInstanceOf(OrderCreated::class, $message);
    }

    public function testEmptyItems(): void
    {
        self::expectException(DomainException::class);
        self::expectExceptionMessage('Order must contain at least one item.');
        new Order(
            new OrderId(Uuid::uuid4()->toString()),
            [],
            new Email('test@email.ru'),
            new DateTimeImmutable('now'),
        );
    }
}
