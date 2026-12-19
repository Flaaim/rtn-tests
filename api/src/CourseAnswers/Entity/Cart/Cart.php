<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Cart;

use App\SharedDomain\AggregateRoot;
use App\SharedDomain\Event\EventTrait;

final class Cart implements AggregateRoot
{
    use EventTrait;

    public function __construct(
        private CartId $id,
        private array $items,
    ) {}

    public function getId(): CartId
    {
        return $this->id;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getAggregateId(): string
    {
        return $this->id->getValue();
    }
}
