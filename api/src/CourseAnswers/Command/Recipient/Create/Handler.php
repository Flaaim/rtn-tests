<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Recipient\Create;

use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderRepository;
use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Entity\Recipient\Recipient;
use App\CourseAnswers\Entity\Recipient\RecipientId;
use App\CourseAnswers\Entity\Recipient\RecipientRepository;
use App\Infrastructure\Doctrine\Flusher;
use DateTimeImmutable;
use DomainException;

final readonly class Handler
{
    public function __construct(
        private OrderRepository $orders,
        private RecipientRepository $recipients,
        private Flusher $flusher
    ) {}

    public function handle(Command $command): void
    {
        if (!$this->orders->hasById(new OrderId($command->orderId))) {
            throw new DomainException('Order not found.');
        }

        $recipient = new Recipient(
            RecipientId::generate(),
            $command->orderId,
            new Email($command->email),
            new DateTimeImmutable(),
        );

        $this->recipients->add($recipient);

        $this->flusher->flush();
    }
}
