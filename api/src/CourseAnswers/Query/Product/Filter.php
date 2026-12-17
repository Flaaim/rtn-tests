<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product;

final class Filter
{
    public ?string $search;

    public function __construct(
        ?string $search = null,
        public ?string $categoryId = null,
        public bool $onlyWithoutCategory = false,
        public ?string $status = null,
    ) {
        $trimmed = null !== $search ? trim($search) : '';
        $this->search = '' !== $trimmed ? $trimmed : null;
    }
}
