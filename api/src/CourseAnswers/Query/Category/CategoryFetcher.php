<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Category;

use Doctrine\DBAL\Connection;

final readonly class CategoryFetcher implements CategoryFetcherInterface
{
    public function __construct(
        private Connection $connection
    ) {}

    public function getLookupList(): array
    {
        $qb = $this->connection->createQueryBuilder();
        return $qb->select('name, id')
            ->from('product_categories')
            ->where($qb->expr()->isNotNull('parent_id'))
            ->executeQuery()
            ->fetchAllAssociative();
    }

    public function getALl(): array
    {
        $qb = $this->connection->createQueryBuilder();
        return $qb->select('id, name, description, slug, parent_id')
            ->from('product_categories')
            ->orderBy('name', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();
    }
}
