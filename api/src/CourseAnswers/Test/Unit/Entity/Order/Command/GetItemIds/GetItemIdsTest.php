<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Order\Command\GetItemIds;

use App\CourseAnswers\Entity\Order\Order;
use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderItem;
use App\CourseAnswers\Entity\Recipient\Email;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

/**
 * @internal
 * @coversNothing
 */
final class GetItemIdsTest extends TestCase
{
    public function testGetItemIds(): void
    {
        $item1 = new OrderItem('7d1a8ea8-8419-4e7c-9682-1cf109bd3d62', '450.00');
        $item2 = new OrderItem('d51c46a5-77fc-46c5-8430-bbb819692a10', '350.00');
        $order = new Order(
            new OrderId(Uuid::uuid4()->toString()),
            [$item1, $item2],
            new Email('test@email.ru'),
            new DateTimeImmutable('now'),
        );

        $ids = $order->getItemIds();

        self::assertCount(2, $ids);
        self::assertEquals($item1->getItemId(), $ids[0]);
        self::assertEquals($item2->getItemId(), $ids[1]);
    }
}
