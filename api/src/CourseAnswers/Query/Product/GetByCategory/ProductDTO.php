<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\GetByCategory;

final readonly class ProductDTO
{
    public function __construct(
        public string $productId,
        public string $name,
        public string $cipher,
        public string $amount,
        public string $addedAt,
        public string $slug,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            productId: $data['product_id'],
            name: $data['name'],
            cipher: $data['cipher'],
            amount: $data['amount'],
            addedAt: $data['added_at'],
            slug: $data['slug']
        );
    }
}
