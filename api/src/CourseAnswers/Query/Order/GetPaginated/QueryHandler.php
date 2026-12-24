<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Order\GetPaginated;

use App\CourseAnswers\Query\Order\OrderFetcherInterface;

final readonly class QueryHandler
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private OrderFetcherInterface $fetcher
    ) {}

    public function handle(Query $query): ListOrderDTO
    {
        $safeLimit = max(1, $query->limit);

        $result = $this->fetcher->getPaginated(
            $query->page,
            $safeLimit,
            $query->search,
        );

        $items = array_map(
            static fn (array $item): OrderDTO => OrderDTO::fromArray($item),
            $result['items']
        );

        $totalCount = $result['totalCount'];

        $totalPages = $totalCount > 0 ? (int)ceil($totalCount / $safeLimit) : 0;

        return new ListOrderDTO(
            items: $items,
            totalCount: $totalCount,
            totalPages: $totalPages,
        );
    }
}
