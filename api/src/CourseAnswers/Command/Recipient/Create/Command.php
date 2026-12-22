<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Recipient\Create;

final readonly class Command
{
    public function __construct(
        public string $orderId,
        public string $email
    ) {}
}
