<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Product\GetOne;

use DateTimeImmutable;

final readonly class ProductDTO
{
    public function __construct(
        public string $productId,
        public string $name,
        public string $cipher,
        public string $courseId,
        public string $amount,
        public string $currency,
        public string $filePath,
        public string $addedAt,
        public ?CategoryDTO $category = null,
    ) {}

    public static function fromArray(array $data): self
    {
        $category = null;
        if (isset($data['category'])) {
            $category = new CategoryDTO(
                $data['category']['categoryId'],
                $data['category']['name']
            );
        }

        return new self(
            productId: $data['productId'],
            name: $data['name'],
            cipher: $data['cipher'],
            courseId: $data['courseId'],
            amount: $data['amount'],
            currency: $data['currency'],
            filePath: $data['filePath'],
            addedAt: new DateTimeImmutable($data['addedAt'])->format('Y-m-d'),
            category: $category
        );
    }
}
