<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Recipient\GetOne;

final readonly class OrderDTO
{
    public function __construct(
        public string $orderId,
        public string $status,
        public ?string $paidAt = null
    ) {}

    public static function fromArray(array $order): self
    {
        return new self(
            orderId: $order['orderId'],
            status: $order['status'],
            paidAt: $order['paidAt']
        );
    }
}
