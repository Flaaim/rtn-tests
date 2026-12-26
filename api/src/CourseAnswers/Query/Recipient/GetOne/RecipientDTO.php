<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Recipient\GetOne;

final readonly class RecipientDTO
{
    public function __construct(
        public string $recipientId,
        public string $email,
        public string $status,
        /** @var ProductDTO[] $products */
        public array $products,
        public string $createdAt,
        public ?OrderDTO $order = null,
        public ?string $failedReason = null,
        public ?string $sendAt = null,
    ) {}

    public static function fromArray(array $data): self
    {
        $order = isset($data['order']) ? OrderDTO::fromArray($data['order']) : null;
        $products = array_map(
            static fn (array $product): ProductDTO => ProductDTO::fromArray($product),
            $data['products'] ?? []
        );

        return new self(
            recipientId: $data['recipientId'],
            email: $data['email'],
            status: $data['status'],
            products: $products,
            createdAt: $data['createdAt'],
            order: $order,
            failedReason: $data['failedReason'],
            sendAt: $data['sendAt'],
        );
    }
}
