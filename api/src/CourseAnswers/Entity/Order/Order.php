<?php

declare(strict_types=1);

namespace App\CourseAnswers\Entity\Order;

use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Event\Order\OrderCreated;
use App\CourseAnswers\Event\Order\OrderPaid;
use App\SharedDomain\AggregateRoot;
use App\SharedDomain\Event\EventTrait;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use DomainException;

#[ORM\Entity]
#[ORM\Table(name: 'orders')]
final class Order implements AggregateRoot
{
    use EventTrait;
    #[ORM\Column(type: 'order_status')]
    private Status $status;
    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?DateTimeImmutable $paidAt = null;

    public function __construct(
        #[ORM\Id]
        #[ORM\Column(name: 'id', type: 'order_id')]
        private OrderId $id,
        /** @var OrderItem[] $items */
        #[ORM\Column(type: 'order_items', options: ['jsonb' => true])]
        private array $items,
        #[ORM\Column(type: 'recipient_email')]
        private Email $email,
        #[ORM\Column(type: 'datetime_immutable')]
        private DateTimeImmutable $createdAt,
        #[ORM\Column(type: 'string', nullable: true)]
        private ?string $userId = null,
    ) {
        if (empty($items)) {
            throw new DomainException('Order must contain at least one item.');
        }
        foreach ($items as $item) {
            if (!$item instanceof OrderItem) {
                throw new DomainException('Order must contain OrderItem objects.');
            }
        }
        $this->items = array_values($items);
        $this->status = Status::pending();

        $this->recordEvent(new OrderCreated($this->id->getValue(), $this->email->getValue()));
    }

    public function getId(): OrderId
    {
        return $this->id;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getItemIds(): array
    {
        return array_map(static fn (OrderItem $item): string => $item->getItemId(), $this->items);
    }

    /** @psalm-suppress PossiblyUnusedMethod */
    public function getPaidAt(): ?DateTimeImmutable
    {
        return $this->paidAt;
    }

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function getUserId(): ?string
    {
        return $this->userId;
    }

    public function getTotalAmount(): float
    {
        return array_sum(array_map(
            static fn (OrderItem $item): float => (float)$item->getAmount(),
            $this->items,
        ));
    }

    public function markAsPaid(DateTimeImmutable $paidAt): void
    {
        if ($this->status->isPaid()) {
            return;
        }
        if (!$this->status->isPending()) {
            throw new DomainException('Only pending order can be paid.');
        }

        $this->status = Status::Paid();
        $this->paidAt = $paidAt;
        $this->recordEvent(new OrderPaid($this->id->getValue(), $this->email->getValue()));
    }

    public function reject(): void
    {
        if ($this->status->isRejected()) {
            return;
        }
        if (!$this->status->isPending()) {
            throw new DomainException('Only pending order can be rejected.');
        }
        $this->status = Status::rejected();
    }

    public function getAggregateId(): string
    {
        return $this->id->getValue();
    }
}
