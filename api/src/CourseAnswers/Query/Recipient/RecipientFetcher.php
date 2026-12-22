<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Recipient;

use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;

final readonly class RecipientFetcher implements RecipientFetcherInterface
{
    public function __construct(
        private Connection $connection,
    ) {}

    public function getOneById(string $id): array
    {
        $qb = $this->connection->createQueryBuilder();

        $result = $qb->select(
            '
            r.recipient_id,
            r.email,
            r.status,
            r.send_at,
            r.created_at,
            r.failed_reason,
            o.id as order_id,
            o.status as order_status,
            o.paid_at,
            o.items'
        )
            ->from('product_recipients', 'r')
            ->join('r', 'orders', 'o', 'o.id = r.order_id')
            ->where('r.recipient_id = :id')
            ->setParameter('id', $id)
            ->orderBy('r.created_at', 'DESC')
            ->executeQuery();

        $row = $result->fetchAssociative();
        if (false === $row) {
            return [];
        }

        $recipient = [
            'recipientId' => $row['recipient_id'],
            'email' => $row['email'],
            'status' => $row['status'],
            'sendAt' => $row['send_at'],
            'createdAt' => $row['created_at'],
            'failedReason' => $row['failed_reason'],
            'order' => [
                'orderId' => $row['order_id'],
                'status' => $row['order_status'],
                'paidAt' => $row['paid_at'],
            ],
        ];

        $items = json_decode($row['items'], true, JSON_THROW_ON_ERROR);
        $productIds = \is_array($items) ? array_column($items, 'itemId') : [];

        if (!empty($items)) {
            $qbProducts = $this->connection->createQueryBuilder();

            $products = $qbProducts->select('p.product_id, p.name, p.cipher')
                ->from('products', 'p')
                ->where($qbProducts->expr()->in('p.product_id', ':productIds'))
                ->setParameter('productIds', $productIds, ArrayParameterType::STRING)
                ->executeQuery()
                ->fetchAllAssociative();

            $recipient['products'] = $products;
        } else {
            $recipient['products'] = [];
        }
        return $recipient;
    }

    public function getPaginated(int $page = 1, int $limit = 15, ?string $search = null): array
    {
        $page = max(1, $page);
        $limit = min(max(1, $limit), 100);
        $offset = ($page - 1) * $limit;

        $qb = $this->connection->createQueryBuilder();

        $qb->select('r.recipient_id, r.status, r.email, r.created_at, r.failed_reason')
            ->from('product_recipients', 'r');

        $normalizedSearch = null !== $search ? trim($search) : '';

        if (null !== $search && '' !== trim($search)) {
            $qb->andWhere($qb->expr()->eq('r.email', ':search'))
                ->setParameter('search', '%' . $normalizedSearch . '%');
        }

        $countQb = clone $qb;

        $totalCount = (int)$countQb->select('COUNT(r.recipient_id)')
            ->executeQuery()
            ->fetchOne();

        $rows = $qb->select('r.recipient_id, r.status, r.email, r.created_at, r.failed_reason')
            ->orderBy('r.created_at', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->executeQuery()
            ->fetchAllAssociative();

        return [
            'items' => $rows,
            'totalCount' => $totalCount,
        ];
    }
}
