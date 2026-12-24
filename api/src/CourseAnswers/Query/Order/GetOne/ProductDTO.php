<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Order\GetOne;

final readonly class ProductDTO
{
    public function __construct(
        public string $productId,
        public string $name,
        public string $cipher,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            productId: $data['product_id'],
            name: $data['name'],
            cipher: $data['cipher'],
        );
    }
}
