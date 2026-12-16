<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\IsActive;

use App\CourseAnswers\Query\Product\ProductFetcherInterface;

final readonly class QueryHandler
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private ProductFetcherInterface $fetcher,
    ) {}

    public function handle(Query $query): bool
    {
        return $this->fetcher->isActive($query->courseId);
    }
}
