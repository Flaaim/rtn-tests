<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Order;

final readonly class OrderItem
{
    public function __construct(
        private string $itemId,
        private string $amount,
    ) {}

    public function getItemId(): string
    {
        return $this->itemId;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }
}
