<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Category\GetOne;

use App\CourseAnswers\Query\Category\CategoryFetcherInterface;
use DomainException;

final readonly class QueryHandler
{
    /** @psalm-suppress PossiblyUnusedMethod  */
    public function __construct(
        private CategoryFetcherInterface $fetcher
    ) {}

    public function handle(Query $query): CategoryDTO
    {
        $row = $this->fetcher->getOneById($query->id);

        if (empty($row)) {
            throw new DomainException('Category not found.');
        }

        return CategoryDTO::fromArray($row);
    }
}
