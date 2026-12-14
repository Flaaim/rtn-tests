<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Category\GetLookup;

final class CategoryDTO
{
    public function __construct(
        public string $categoryId,
        public string $name,
        public ?string $parentId = null,
        public array $children = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            categoryId: $data['id'],
            name: $data['name'],
            parentId: $data['parent_id']
        );
    }
}
