<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Order\GetPaginated;

final readonly class OrderDTO
{
    public function __construct(
        public string $id,
        public string $email,
        public string $status,
        public string $createdAt,
        public ?string $userId = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            email: $data['email'],
            status: $data['status'],
            createdAt: $data['created_at'],
        );
    }
}
