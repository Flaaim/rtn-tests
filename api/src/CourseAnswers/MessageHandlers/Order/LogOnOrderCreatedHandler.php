<?php

declare(strict_types=1);

namespace App\CourseAnswers\MessageHandlers\Order;

use App\CourseAnswers\Event\Order\OrderCreated;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/** @psalm-suppress UnusedClass */
#[AsMessageHandler]
final readonly class LogOnOrderCreatedHandler
{
    public function __construct(
        private LoggerInterface $logger,
    ) {}

    public function __invoke(OrderCreated $event): void
    {
        $this->logger->info('Order created.', ['productId' => $event->orderId, 'email' => $event->email]);
    }
}
