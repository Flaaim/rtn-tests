<?php

declare(strict_types=1);

namespace App\Testing\Query\Test\GetPaginated;

use App\Testing\Query\Test\Filter;
use App\Testing\Query\Test\TestFetcherInterface;

final readonly class QueryHandler
{
    public function __construct(
        private TestFetcherInterface $tests
    ) {}

    public function handle(Query $query): ListTestDTO
    {
        $safeLimit = max(1, $query->limit);

        $filter = new Filter(
            search: $query->search,
            categoryId: $query->categoryId,
            status: $query->status
        );

        $result = $this->tests->getPaginated(
            $filter,
            $query->page,
            $query->limit,
        );

        $items = array_map(
            static fn (array $row): TestDTO => TestDTO::fromArray($row),
            $result['items']
        );

        $totalCount = $result['totalCount'];

        $totalPages = $totalCount > 0 ? (int)ceil($totalCount / $safeLimit) : 0;

        return new ListTestDTO(
            items: $items,
            totalCount: $totalCount,
            totalPages: $totalPages,
        );
    }
}
