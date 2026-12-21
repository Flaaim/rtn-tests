<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\GetAllByIds;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class Query
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        #[Assert\Count(min: 1)]
        #[Assert\All(
            new Assert\Uuid()
        )]
        public array $ids
    ) {}
}
