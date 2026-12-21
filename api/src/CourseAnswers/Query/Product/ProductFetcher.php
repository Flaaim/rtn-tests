<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product;

use App\CourseAnswers\Entity\Product\Status;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;

final readonly class ProductFetcher implements ProductFetcherInterface
{
    public function __construct(
        private Connection $connection,
    ) {}

    public function getOneById(string $id): array
    {
        $qb = $this->connection->createQueryBuilder();
        $result = $qb->select(
            '
            p.product_id,
            p.name,
            p.cipher,
            p.course_id,
            p.amount,
            p.file_path,
            p.added_at,
            p.status,
            pc.name as category_name,
            pc.id as category_id'
        )
            ->from('products', 'p')
            ->leftJoin('p', 'product_categories', 'pc', 'pc.id = p.category_id')
            ->where('p.product_id = :id')
            ->setParameter('id', $id)
            ->executeQuery();

        $row = $result->fetchAssociative();

        if (false === $row) {
            return [];
        }

        return [
            'productId' => $row['product_id'],
            'name' => $row['name'],
            'cipher' => $row['cipher'],
            'courseId' => $row['course_id'],
            'amount' => $row['amount'],
            'filePath' => $row['file_path'],
            'addedAt' => $row['added_at'],
            'status' => $row['status'],
            'category' => $row['category_id'] ? [
                'categoryId' => $row['category_id'],
                'name' => $row['category_name'],
            ] : null,
        ];
    }

    public function getPaginated(Filter $filter = new Filter(), int $page = 1, int $limit = 15): array
    {
        $page = max(1, $page);
        $limit = min(max(1, $limit), 100);
        $offset = ($page - 1) * $limit;

        $qb = $this->connection->createQueryBuilder();

        $qb->select('p.product_id, p.name, p.cipher, p.amount, p.added_at, p.status, pc.name as category_name')
            ->leftJoin('p', 'product_categories', 'pc', 'p.category_id = pc.id')
            ->from('products', 'p');

        if ($filter->onlyWithoutCategory) {
            $qb->andWhere($qb->expr()->isNull('p.category_id'));
        } elseif (null !== $filter->categoryId) {
            $qb->andWhere('p.category_id = :categoryId')
                ->setParameter('categoryId', $filter->categoryId);
        }

        if (null !== $filter->status) {
            $qb->andWhere('p.status = :status')
                ->setParameter('status', $filter->status);
        }

        if (null !== $filter->search) {
            $qb->andWhere(
                $qb->expr()->or(
                    $qb->expr()->like('p.cipher', ':search'),
                    $qb->expr()->like('p.name', ':search')
                )
            )
                ->setParameter('search', '%' . $filter->search . '%');
        }

        $countQb = clone $qb;

        $totalCount = (int)$countQb->select('COUNT(p.product_id)')
            ->executeQuery()
            ->fetchOne();

        $rows = $qb->select('p.product_id, p.name, p.cipher, p.amount, p.added_at, p.status, pc.name as category_name')
            ->orderBy('p.added_at', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->executeQuery()
            ->fetchAllAssociative();

        return [
            'items' => $rows,
            'totalCount' => $totalCount,
        ];
    }

    public function getOneByCourseId(string $courseId): array
    {
        $qb = $this->connection->createQueryBuilder();
        $result = $qb->select(
            '
            p.product_id,
            p.name,
            p.amount,
            p.file_path,
            p.added_at'
        )
            ->from('products', 'p')
            ->where('p.course_id = :id')
            ->setParameter('id', $courseId)
            ->executeQuery();

        $row = $result->fetchAssociative();

        if (false === $row) {
            return [];
        }

        return $row;
    }

    public function getProducts(): array
    {
        $qb = $this->connection->createQueryBuilder();

        return $qb->select(
            '
            p.product_id,
            p.cipher,
            p.amount,
            p.course_id,
            p.added_at'
        )->from('products', 'p')
            ->executeQuery()
            ->fetchAllAssociative();
    }

    public function getAllByCourseIds(array $courseIds): array
    {
        $qb = $this->connection->createQueryBuilder();

        $result = $qb->select(
            'p.product_id,
            p.name,
            p.amount,
            p.added_at'
        )->from('products', 'p')
            ->where('p.course_id IN (:courseIds)')
            ->setParameter('courseIds', $courseIds, ArrayParameterType::STRING)
            ->executeQuery()
            ->fetchAllAssociative();

        $products = [];
        foreach ($result as $row) {
            $products[] = [
                'productId' => $row['product_id'],
                'name' => $row['name'],
                'amount' => $row['amount'],
                'addedAt' => $row['added_at'],
            ];
        }
        return $products;
    }

    public function isActive(string $courseId): bool
    {
        $result = $this->connection->createQueryBuilder()
            ->select('1')
            ->from('products', 'p')
            ->where('p.course_id = :id')
            ->andWhere('p.status = :status')
            ->setParameter('id', $courseId)
            ->setParameter('status', Status::ACTIVE)
            ->setMaxResults(1)
            ->executeQuery()
            ->fetchOne();

        return false !== $result;
    }

    public function getByCategory(string $slug): array
    {
        $qb = $this->connection->createQueryBuilder();

        return $qb->select(
            '
            p.product_id,
            p.name,
            p.cipher,
            p.amount,
            p.slug,
            p.added_at'
        )
            ->from('products', 'p')
            ->innerJoin('p', 'product_categories', 'c', 'p.category_id = c.id')
            ->where('c.slug = :slug')
            ->andWhere('p.status = :status')
            ->setParameter('slug', $slug)
            ->setParameter('status', Status::ACTIVE)
            ->orderBy('p.name', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();
    }

    public function getBySlug(string $slug): array
    {
        $qb = $this->connection->createQueryBuilder();

        $result = $qb->select(
            '
            p.product_id,
            p.name,
            p.cipher,
            p.added_at,
            p.amount
            ',
        )->from('products', 'p')
            ->leftJoin('p', 'product_categories', 'c', 'p.category_id = c.id')
            ->where('p.slug = :slug')
            ->andWhere('p.status = :status')
            ->setParameter('slug', $slug)
            ->setParameter('status', Status::ACTIVE)
            ->executeQuery();

        $row = $result->fetchAssociative();

        $product = [];
        if (false !== $row) {
            $product = [
                'productId' => $row['product_id'],
                'name' => $row['name'],
                'amount' => $row['amount'],
                'addedAt' => $row['added_at'],
                'cipher' => $row['cipher'],
            ];
        }

        return $product ?: [];
    }

    public function getAllByIds(array $ids): array
    {
        $qb = $this->connection->createQueryBuilder();

        return $qb->select('p.product_id, p.amount')
            ->from('products', 'p')
            ->where('p.product_id IN (:ids)')
            ->andWhere('p.status = :status')
            ->setParameter('status', Status::ACTIVE)
            ->setParameter('ids', $ids, ArrayParameterType::STRING)
            ->executeQuery()
            ->fetchAllAssociative();
    }
}
