<?php

declare(strict_types=1);

namespace App\Course\Query\Course\GetOne;

final readonly class ProductDTO
{
    public function __construct(
        public string $filePath,
        public string $addedAt,
        public ?string $amount = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            filePath: $data['filePath'],
            addedAt: $data['addedAt'],
            amount: $data['amount'],
        );
    }
}
