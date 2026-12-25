<?php

declare(strict_types=1);

namespace App\CourseAnswers\Event\Order;

final readonly class OrderPaid
{
    public function __construct(
        public string $orderId,
        public string $email
    ) {}
}
