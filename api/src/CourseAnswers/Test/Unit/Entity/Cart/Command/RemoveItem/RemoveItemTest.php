<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Cart\Command\RemoveItem;

use App\CourseAnswers\Entity\Cart\Cart;
use App\CourseAnswers\Entity\Cart\CartId;
use App\CourseAnswers\Entity\Cart\Item;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

/**
 * @internal
 * @coversNothing
 */
final class RemoveItemTest extends TestCase
{
    public function testRemoveItem(): void
    {
        $item1 = new Item(Uuid::uuid4()->toString());
        $cart = new Cart(new CartId(Uuid::uuid4()->toString()), [$item1], Uuid::uuid4()->toString());

        $cart->removeItem($item1);

        self::assertEmpty($cart->getItems());
    }

    public function testRemoveNotExistingItem(): void
    {
        $item1 = new Item(Uuid::uuid4()->toString());
        $item2 = new Item(Uuid::uuid4()->toString());

        $cart = new Cart(new CartId(Uuid::uuid4()->toString()), [$item1], Uuid::uuid4()->toString());

        $cart->removeItem($item2);
        self::assertCount(1, $cart->getItems());
    }
}
