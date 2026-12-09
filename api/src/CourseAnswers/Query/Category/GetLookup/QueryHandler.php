<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Category\GetLookup;

use App\CourseAnswers\Query\Category\CategoryFetcherInterface;

final readonly class QueryHandler
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private CategoryFetcherInterface $fetcher
    ) {}

    public function handle(): array
    {
        $result = $this->fetcher->getLookupList();

        return array_map(
            static fn (array $data): CategoryDTO => CategoryDTO::fromArray($data),
            $result
        );
    }
}
