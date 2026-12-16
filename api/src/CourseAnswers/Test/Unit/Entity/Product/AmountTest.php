<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Product;

use App\CourseAnswers\Entity\Product\Amount;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class AmountTest extends TestCase
{
    public function testSuccess(): void
    {
        $amount = new Amount('10.00');
        self::assertEquals('10.00', $amount->getValue());
    }

    public function testNullValue(): void
    {
        $amount = new Amount(null);
        self::assertNull($amount->getValue());
    }

    #[DataProvider('provideInvalidCases')]
    public function testInvalid(string $arg): void
    {
        self::expectException(InvalidArgumentException::class);
        self::expectExceptionMessage('Amount must have two decimal places, e.g. 490.00');

        new Amount($arg);
    }

    public static function provideInvalidCases(): iterable
    {
        return [
            [''],
            ['1000'],
            ['10.0'],
            ['10.000'],
        ];
    }
}
