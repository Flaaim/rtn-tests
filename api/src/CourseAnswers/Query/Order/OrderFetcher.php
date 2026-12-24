<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Order;

use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;

final readonly class OrderFetcher implements OrderFetcherInterface
{
    public function __construct(
        private Connection $connection,
    ) {}

    public function getOneById(string $id): array
    {
        $qb = $this->connection->createQueryBuilder();
        $result = $qb->select('
            o.id,
            o.email,
            o.status,
            o.created_at,
            o.user_id,
            o.items,
            o.paid_at
        ')->from('orders', 'o')
            ->where('o.id = :id')
            ->setParameter('id', $id)
            ->executeQuery()
            ->fetchAssociative();

        if (false === $result) {
            return [];
        }
        $order = [
            'id' => $result['id'],
            'email' => $result['email'],
            'status' => $result['status'],
            'createdAt' => $result['created_at'],
            'userId' => $result['user_id'],
            'paidAt' => $result['paid_at'],
        ];

        $items = json_decode($result['items'], true, flags: JSON_THROW_ON_ERROR);
        $productIds = \is_array($items) ? array_column($items, 'itemId') : [];

        if (!empty($items)) {
            $qbProducts = $this->connection->createQueryBuilder();

            $products = $qbProducts->select('p.product_id, p.name, p.cipher')
                ->from('products', 'p')
                ->where($qbProducts->expr()->in('p.product_id', ':productIds'))
                ->setParameter('productIds', $productIds, ArrayParameterType::STRING)
                ->executeQuery()
                ->fetchAllAssociative();

            $order['products'] = $products;
        } else {
            $order['products'] = [];
        }
        return $order;
    }

    public function getPaginated(string $search, int $page = 1, int $limit = 15): array
    {
        // TODO: Implement getPaginated() method.
    }
}
