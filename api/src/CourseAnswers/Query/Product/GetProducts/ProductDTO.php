<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\GetProducts;

use DateTimeImmutable;

final readonly class ProductDTO
{
    public function __construct(
        public string $productId,
        public string $cipher,
        public string $courseId,
        public string $addedAt,
        public ?string $amount = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            productId: $data['product_id'],
            cipher: $data['cipher'],
            courseId: $data['course_id'],
            addedAt: new DateTimeImmutable($data['added_at'])->format('Y-m-d'),
            amount: $data['amount'],
        );
    }
}
