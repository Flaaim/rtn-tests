<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product;

interface ProductFetcherInterface
{
    public function getOneById(string $id): array;

    public function getPaginated(Filter $filter, int $page = 1, int $limit = 15): array;

    public function getOneByCourseId(string $courseId): array;

    public function getProducts(): array;

    public function getAllByCourseIds(array $courseIds): array;

    public function isActive(string $courseId): bool;

    public function getByCategory(string $slug): array;

    public function getBySlug(string $slug): array;

    public function getAllByIds(array $ids): array;
}
