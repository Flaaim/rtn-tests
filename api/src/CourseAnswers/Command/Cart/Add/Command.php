<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Cart\Add;

final readonly class Command
{
    public function __construct(
        public string $itemId,
        public string $cartId,
        public string $userId
    ) {}
}
