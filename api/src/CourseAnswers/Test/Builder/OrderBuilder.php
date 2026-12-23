<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Builder;

use App\CourseAnswers\Entity\Order\Order;
use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderItem;
use App\CourseAnswers\Entity\Order\Status;
use App\CourseAnswers\Entity\Recipient\Email;
use DateTimeImmutable;

final class OrderBuilder
{
    private OrderId $orderId;
    private array $orderItems;
    private Email $email;
    private DateTimeImmutable $createdAt;
    private ?string $userId = null;
    private Status $status;

    public function __construct()
    {
        $this->orderId = new OrderId('3bdd9d72-291d-4e0c-97da-fbe9351d43a9');
        $this->orderItems = [new OrderItem('f53ecb57-16bb-47e1-9fa4-5e6c173125c0', '450.00')];
        $this->email = new Email('test@email.ru');
        $this->createdAt = new DateTimeImmutable('now');
        $this->userId = null;
        $this->status = Status::pending();
    }

    public function withOrderId(OrderId $orderId): self
    {
        $clone = clone $this;
        $clone->orderId = $orderId;
        return $clone;
    }

    public function withOrderItems(array $orderItems): self
    {
        $clone = clone $this;
        $clone->orderItems = $orderItems;
        return $clone;
    }

    public function withEmail(Email $email): self
    {
        $clone = clone $this;
        $clone->email = $email;
        return $clone;
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function withUserId(string $userId): self
    {
        $clone = clone $this;
        $clone->userId = $userId;
        return $clone;
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function paid(): self
    {
        $clone = clone $this;
        $clone->status = Status::paid();
        return $clone;
    }

    public function build(): Order
    {
        $order = new Order(
            $this->orderId,
            $this->orderItems,
            $this->email,
            $this->createdAt,
            $this->userId,
        );

        if ($this->status->isPaid()) {
            $order->markAsPaid(new DateTimeImmutable());
        }

        return $order;
    }
}
