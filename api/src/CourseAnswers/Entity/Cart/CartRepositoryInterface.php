<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Cart;

interface CartRepositoryInterface
{
    public function add(Cart $cart): void;

    public function find(CartId $cartId, string $userId): ?Cart;
}
