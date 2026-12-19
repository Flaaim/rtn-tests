<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\GetBySlug;

use App\CourseAnswers\Query\Product\ProductFetcherInterface;
use DomainException;

final readonly class QueryHandler
{
    /** @psalm-suppress PossiblyUnusedMethod  */
    public function __construct(
        private ProductFetcherInterface $products
    ) {}

    public function handle(Query $query): ProductDTO
    {
        $product = $this->products->getBySlug($query->slug);

        if (empty($product)) {
            throw new DomainException('No product with slug ' . $query->slug);
        }

        return ProductDTO::fromArray($product);
    }
}
