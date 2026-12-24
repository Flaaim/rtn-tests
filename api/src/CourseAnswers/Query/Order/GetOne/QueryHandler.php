<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Order\GetOne;

use App\CourseAnswers\Query\Order\OrderFetcherInterface;
use DomainException;

final readonly class QueryHandler
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private OrderFetcherInterface $fetcher,
    ) {}

    public function handle(Query $query): OrderDTO
    {
        $order = $this->fetcher->getOneById($query->id);

        if (empty($order)) {
            throw new DomainException('Order not found.');
        }

        return OrderDTO::fromArray($order);
    }
}
