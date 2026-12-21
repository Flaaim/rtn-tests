<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Order\Create;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class Command
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Uuid]
        public string $orderId,
        #[Assert\Count(min: 1)]
        #[Assert\All(
            new Assert\Uuid()
        )]
        public array $items,
        #[Assert\NotBlank]
        #[Assert\Email]
        public string $email,
        public ?string $userId = null,
    ) {}
}
