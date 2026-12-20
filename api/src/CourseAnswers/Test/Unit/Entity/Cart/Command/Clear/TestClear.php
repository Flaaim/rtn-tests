<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Cart\Command\Clear;

use App\CourseAnswers\Entity\Cart\Cart;
use App\CourseAnswers\Entity\Cart\CartId;
use App\CourseAnswers\Entity\Cart\Item;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

/**
 * @internal
 * @coversNothing
 */
final class TestClear extends TestCase
{
    public function testClear(): void
    {
        $item1 = new Item(Uuid::uuid4()->toString());

        $cart = new Cart(new CartId(Uuid::uuid4()->toString()), [$item1], Uuid::uuid4()->toString());

        $cart->clear();

        self::assertEmpty($cart->getItems());
    }
}
