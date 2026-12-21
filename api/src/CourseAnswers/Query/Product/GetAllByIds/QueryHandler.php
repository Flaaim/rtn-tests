<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\GetAllByIds;

use App\CourseAnswers\Query\Product\ProductFetcherInterface;

final readonly class QueryHandler
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private ProductFetcherInterface $fetcher
    ) {}

    public function handle(Query $query): array
    {
        $rows = $this->fetcher->getAllByIds($query->ids);

        return array_map(static fn (array $row): ProductDTO => ProductDTO::fromArray($row), $rows);
    }
}
