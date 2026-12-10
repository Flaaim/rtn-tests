<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\GetOne;

final readonly class CategoryDTO
{
    public function __construct(
        public string $categoryId,
        public string $name,
    ) {}
}
