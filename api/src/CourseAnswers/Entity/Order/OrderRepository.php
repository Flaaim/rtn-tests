<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Order;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use DomainException;

final class OrderRepository
{
    private EntityRepository $repo;

    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private EntityManagerInterface $em
    ) {
        $this->repo = $em->getRepository(Order::class);
    }

    public function add(Order $order): void
    {
        $this->em->persist($order);
    }

    public function get(OrderId $orderId): Order
    {
        $order = $this->repo->find($orderId);
        if (null === $order) {
            throw new DomainException('Order not found.');
        }
        return $order;
    }

    public function hasById(OrderId $orderId): bool
    {
        return $this->repo->count(['orderId' => $orderId->getValue()]) > 0;
    }
}
