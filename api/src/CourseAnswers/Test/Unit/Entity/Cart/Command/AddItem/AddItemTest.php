<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Cart\Command\AddItem;

use App\CourseAnswers\Entity\Cart\Cart;
use App\CourseAnswers\Entity\Cart\CartId;
use App\CourseAnswers\Entity\Cart\Item;
use DomainException;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

/**
 * @internal
 * @coversNothing
 */
final class AddItemTest extends TestCase
{
    public function testAddItem(): void
    {
        $item1 = new Item(Uuid::uuid4()->toString());

        $cart = new Cart(new CartId(Uuid::uuid4()->toString()), [], Uuid::uuid4()->toString());

        $cart->addItem($item1);

        self::assertEquals($item1, $cart->getItems()[0]);
    }

    public function testAddItemAlready(): void
    {
        $item1 = new Item(Uuid::uuid4()->toString());
        $cart = new Cart(new CartId(Uuid::uuid4()->toString()), [$item1], Uuid::uuid4()->toString());

        self::expectException(DomainException::class);
        self::expectExceptionMessage('Item is already added.');
        $cart->addItem($item1);
    }
}
