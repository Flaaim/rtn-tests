<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Cart;

use App\SharedDomain\AggregateRoot;
use App\SharedDomain\Event\EventTrait;
use DomainException;

final class Cart implements AggregateRoot
{
    use EventTrait;

    public function __construct(
        private CartId $id,
        /** @var Item[] $items */
        private array $items,
        private string $userId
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

    public function addItem(Item $newItem): void
    {
        if (array_filter($this->items, static fn (Item $item): bool => $item->equals($newItem))) {
            throw new DomainException('Item is already added.');
        }
        $this->items[] = $newItem;
    }

    public function removeItem(Item $existingItem): void
    {
        $key = array_find_key($this->items, static fn (Item $item): bool => $item->equals($existingItem));
        if (null !== $key) {
            unset($this->items[$key]);
        }
    }

    public function getAggregateId(): string
    {
        return $this->id->getValue();
    }
}
