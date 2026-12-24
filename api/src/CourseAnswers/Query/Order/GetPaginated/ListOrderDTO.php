<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Order\GetPaginated;

final readonly class ListOrderDTO
{
    public function __construct(
        /** @var OrderDTO[] $items */
        public array $items,
        public int $totalCount,
        public int $totalPages,
    ) {}
}
