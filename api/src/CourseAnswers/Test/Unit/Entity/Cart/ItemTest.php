<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Cart;

use App\CourseAnswers\Entity\Cart\Item;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

/**
 * @internal
 * @coversNothing
 */
final class ItemTest extends TestCase
{
    public function testSuccess(): void
    {
        $id = new Item($value = Uuid::uuid4()->toString());

        self::assertEquals($value, $id->getValue());
    }

    public function testCase(): void
    {
        $value = Uuid::uuid4()->toString();

        $id = new Item(mb_strtoupper($value));

        self::assertEquals($value, $id->getValue());
    }

    public function testIncorrect(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Item('12345');
    }

    public function testEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Item('');
    }

    public function testEquals(): void
    {
        $item1 = new Item(Uuid::uuid4()->toString());
        $item2 = new Item(Uuid::uuid4()->toString());

        self::assertFalse($item1->equals($item2));
    }
}
