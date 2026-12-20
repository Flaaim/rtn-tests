<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Cart;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use DomainException;

#[ORM\Entity]
#[ORM\Table(name: 'carts')]
final class Cart
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(name: 'cart_id', type: 'cart_id', length: 36)]
        private CartId $id,
        #[ORM\Column(type: Types::JSON, options: ['jsonb' => true])]
        /** @var Item[] $items */
        private array $items,
        #[ORM\Column(type: 'string', length: 36)]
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
