<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\GetAllByIds;

final readonly class ProductDTO
{
    public function __construct(
        public string $productId,
        public string $amount,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            productId: $data['product_id'],
            amount: $data['amount'],
        );
    }
}
