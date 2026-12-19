<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\GetByCategory;

use App\CourseAnswers\Query\Product\ProductFetcherInterface;

final readonly class QueryHandler
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private ProductFetcherInterface $products
    ) {}

    public function handle(Query $query): array
    {
        $rows = $this->products->getByCategory($query->slug);

        return array_map(static fn (array $data): ProductDTO => ProductDTO::fromArray($data), $rows);
    }
}
