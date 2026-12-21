<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Order;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;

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
}
