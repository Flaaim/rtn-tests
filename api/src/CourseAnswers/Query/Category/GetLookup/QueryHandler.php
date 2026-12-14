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

        $categories = array_map(
            static fn (array $data): CategoryDTO => CategoryDTO::fromArray($data),
            $result
        );

        return $this->buildTree($categories);
    }

    private function buildTree(array $elements, ?string $parentId = null): array
    {
        $branch = [];
        /** @var CategoryDTO $element */
        foreach ($elements as $element) {
            if ($element->parentId === $parentId) {
                $children = $this->buildTree($elements, $element->categoryId);

                $element->children = $children ?: [];
                $branch[] = $element;
            }
        }
        return $branch;
    }
}
