<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Category;

interface CategoryFetcherInterface
{
    public function getLookupList(): array;

    public function getALl(): array;

    public function getOneById(string $id): array;
}
