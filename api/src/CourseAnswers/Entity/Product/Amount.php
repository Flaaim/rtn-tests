<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Product;

use Webmozart\Assert\Assert;

final class Amount
{
    public function __construct(
        private ?string $value = null,
    ) {
        if (null !== $value) {
            Assert::regex($value, '/^\d+\.\d{2}$/', 'Amount must have two decimal places, e.g. 490.00');
        }
    }

    public function getValue(): ?string
    {
        return $this->value;
    }
}
