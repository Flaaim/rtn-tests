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
        public string $currency,
        public string $addedAt,
    ) {}
}
