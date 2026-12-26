<?php

declare(strict_types=1);

namespace App\CourseAnswers\MessageHandlers\Order;

use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Entity\Recipient\Recipient;
use App\CourseAnswers\Entity\Recipient\RecipientId;
use App\CourseAnswers\Entity\Recipient\RecipientRepository;
use App\CourseAnswers\Event\Order\OrderPaid;
use App\Infrastructure\Doctrine\Flusher;
use DateTimeImmutable;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/** @psalm-suppress UnusedClass */
#[AsMessageHandler]
final readonly class OrderPaidHandler
{
    public function __construct(
        private RecipientRepository $recipients,
        private Flusher $flusher
    ) {}

    public function __invoke(OrderPaid $event): void
    {
        $orderId = $event->orderId;
        $email = $event->email;

        $recipient = new Recipient(
            new RecipientId(Uuid::uuid4()->toString()),
            $orderId,
            new Email($email),
            new DateTimeImmutable(),
        );

        $this->recipients->add($recipient);

        $this->flusher->flush();
    }
}
