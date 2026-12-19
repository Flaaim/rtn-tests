<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Cart;

use Webmozart\Assert\Assert;

final class Item
{
    public function __construct(
        private string $value,
    ) {
        Assert::uuid($value);
        $this->value = mb_strtolower($value);
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(self $item): bool
    {
        return $this->value === $item->getValue();
    }
}
