<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Category\GetLookup;

final readonly class CategoryDTO
{
    public function __construct(
        public string $categoryId,
        public string $name,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            categoryId: $data['id'],
            name: $data['name'],
        );
    }
}
