<?php

declare(strict_types=1);

namespace App\Testing\Query\Test\GetPaginated;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class Query
{
    public function __construct(
        #[Assert\GreaterThan(0)]
        public int $page = 1,
        #[Assert\GreaterThan(0)]
        public int $limit = 15,
        public ?string $search = null,
        public ?string $categoryId = null,
        public ?string $status = null,
    ) {}
}
