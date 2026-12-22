<?php

declare(strict_types=1);

namespace App\CourseAnswers\MessageHandlers;

use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderRepository;
use App\CourseAnswers\Event\Payment\PaymentConfirmed;
use App\Infrastructure\Doctrine\Flusher;
use DateTimeImmutable;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/** @psalm-suppress UnusedClass */
#[AsMessageHandler]
final readonly class PaymentConfirmedHandler
{
    public function __construct(
        private OrderRepository $orders,
        private Flusher $flusher,
    ) {}

    public function __invoke(PaymentConfirmed $event): void
    {
        $order = $this->orders->get(new OrderId($event->orderId));

        $order->markAsPaid(new DateTimeImmutable());

        $this->flusher->flush();
    }
}
