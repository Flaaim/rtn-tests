<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Order;

interface OrderFetcherInterface
{
    public function getOneById(string $id): array;

    public function getPaginated(string $search, int $page = 1, int $limit = 15): array;
}
