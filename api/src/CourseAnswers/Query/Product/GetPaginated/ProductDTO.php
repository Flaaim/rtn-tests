<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\GetPaginated;

use DateTimeImmutable;

final readonly class ProductDTO
{
    public const string DEFAULT_CATEGORY_NAME = 'Отсутствует';

    public function __construct(
        public string $productId,
        public string $name,
        public string $cipher,
        public string $amount,
        public string $currency,
        public string $addedAt,
        public string $categoryName,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            productId: $data['product_id'],
            name: $data['name'],
            cipher: $data['cipher'],
            amount: $data['amount'],
            currency: $data['currency'],
            addedAt: new DateTimeImmutable($data['added_at'])->format('Y-m-d'),
            categoryName: $data['category_name'] ?? self::DEFAULT_CATEGORY_NAME,
        );
    }
}
