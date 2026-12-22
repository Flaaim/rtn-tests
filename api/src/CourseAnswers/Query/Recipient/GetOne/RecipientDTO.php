<?php

declare(strict_types=1);

namespace App\CourseAnswers\Query\Recipient\GetOne;

final readonly class RecipientDTO
{
    public function __construct(
        public string $recipientId,
        public string $email,
        public string $status,
        public OrderDTO $order,
        /** @var ProductDTO[] $products */
        public array $products,
        public string $createdAt,
        public ?string $failedReason = null,
        public ?string $sendAt = null,
    ) {}

    public static function fromArray(array $data): self
    {
        $order = OrderDTO::fromArray($data['order']);
        $products = array_map(static fn (array $product): ProductDTO => ProductDTO::fromArray($product), $data['products']);

        return new self(
            recipientId: $data['recipientId'],
            email: $data['email'],
            status: $data['status'],
            order: $order,
            products: $products,
            createdAt: $data['createdAt'],
            failedReason: $data['failedReason'],
            sendAt: $data['sendAt'],
        );
    }
}
