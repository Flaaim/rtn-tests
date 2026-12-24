<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Order\GetOne;

final readonly class OrderDTO
{
    public function __construct(
        public string $id,
        public string $email,
        public string $createdAt,
        public string $status,
        public ?string $paidAt = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            email: $data['email'],
            createdAt: $data['createdAt'],
            status: $data['status'],
            paidAt: $data['paidAt'],
        );
    }
}
