<?php

declare(strict_types=1);

namespace App\CourseAnswers\Event\Product;

final readonly class ProductReRendered
{
    public function __construct(
        public string $productId,
        public string $name
    ) {}
}
