<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Cart\Add;

use App\CourseAnswers\Entity\Cart\Cart;
use App\CourseAnswers\Entity\Cart\CartId;
use App\CourseAnswers\Entity\Cart\CartRepositoryInterface;
use App\CourseAnswers\Entity\Cart\Item;
use App\Infrastructure\Doctrine\Flusher;

final readonly class Handler
{
    public function __construct(
        private CartRepositoryInterface $carts,
        private Flusher $flusher
    ) {}

    public function handle(Command $command): void
    {
        $cart = $this->carts->find(new CartId($command->cartId), $command->userId);
        $item = new Item($command->itemId);

        if (null === $cart) {
            $cartId = new CartId($command->cartId);
            $cart = new Cart(
                $cartId,
                [$item],
                $command->userId,
            );
            $this->carts->add($cart);
        } else {
            if (null !== $command->userId && null === $cart->getUserId()) {
                $cart->attachUser($command->userId);
            }
            $cart->addItem($item);
        }

        $this->flusher->flush();
    }
}
