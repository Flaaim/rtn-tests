<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Cart;

use DomainException;

final class Cart
{
    public function __construct(
        private CartId $id,
        /** @var Item[] $items */
        private array $items,
        private ?string $userId = null
    ) {}

    public function getId(): CartId
    {
        return $this->id;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getUserId(): string
    {
        return $this->userId;
    }

    public function attachUser(string $userId): void
    {
        $this->userId = $userId;
    }

    public function addItem(Item $newItem): void
    {
        if (array_any($this->items, static fn (Item $item): bool => $item->equals($newItem))) {
            throw new DomainException('Item is already added.');
        }
        $this->items[] = $newItem;
    }

    public function removeItem(Item $existingItem): void
    {
        $key = array_find_key($this->items, static fn (Item $item): bool => $item->equals($existingItem));
        if (null !== $key) {
            unset($this->items[$key]);
            $this->items = array_values($this->items);
        }
    }

    public function clear(): void
    {
        if (empty($this->items)) {
            return;
        }
        $this->items = [];
    }
}
