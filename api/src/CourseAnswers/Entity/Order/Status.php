<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Order;

use Webmozart\Assert\Assert;

final class Status
{
    public const string PAID = 'paid';
    public const string PENDING = 'pending';
    public const string REJECTED = 'rejected';

    private string $value;

    public function __construct(string $value)
    {
        Assert::oneOf($value, [self::PAID, self::PENDING, self::REJECTED]);
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public static function paid(): self
    {
        return new self(self::PAID);
    }

    public static function pending(): self
    {
        return new self(self::PENDING);
    }

    public function isPaid(): bool
    {
        return self::PAID === $this->value;
    }

    public function isPending(): bool
    {
        return self::PENDING === $this->value;
    }

    public static function rejected(): self
    {
        return new self(self::REJECTED);
    }

    public function isRejected(): bool
    {
        return self::REJECTED === $this->value;
    }
}
