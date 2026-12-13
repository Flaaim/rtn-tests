<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Category\Rename;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class Command
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Uuid]
        public string $id,
        #[Assert\NotBlank]
        public string $name,
        #[Assert\NotBlank]
        public string $cipher
    ) {}
}
