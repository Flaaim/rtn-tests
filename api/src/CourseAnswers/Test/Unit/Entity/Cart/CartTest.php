<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Cart;

use App\CourseAnswers\Entity\Cart\Cart;
use App\CourseAnswers\Entity\Cart\CartId;
use App\CourseAnswers\Entity\Cart\Item;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

/**
 * @internal
 * @coversNothing
 */
final class CartTest extends TestCase
{
    public function testCart(): void
    {
        $cart = new Cart(
            $cartId = new CartId('2d9bfba8-7243-4b13-8e58-0201f9bbdf47'),
            $items = [new Item(Uuid::uuid4()->toString())],
            $userId = Uuid::uuid4()->toString()
        );

        self::assertEquals($cartId, $cart->getId());
        self::assertEquals($items, $cart->getItems());
        self::assertEquals($userId, $cart->getUserId());
    }
}
