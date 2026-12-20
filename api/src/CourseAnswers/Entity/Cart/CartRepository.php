<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Cart;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;

final readonly class CartRepository
{
    private EntityRepository $repo;

    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private EntityManagerInterface $em
    ) {
        $this->repo = $em->getRepository(Cart::class);
    }

    public function add(Cart $cart): void
    {
        $this->em->persist($cart);
    }

    public function find(CartId $cartId, ?string $userId): ?Cart
    {
        if (null !== $userId) {
            $cart = $this->repo->findOneBy(['userId' => $userId]);

            if (null !== $cart) {
                return $cart;
            }
        }

        return $this->em->find(Cart::class, $cartId);
    }
}
