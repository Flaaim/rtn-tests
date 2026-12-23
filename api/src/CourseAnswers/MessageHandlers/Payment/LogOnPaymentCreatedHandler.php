<?php

declare(strict_types=1);

namespace App\CourseAnswers\MessageHandlers\Payment;

use App\CourseAnswers\Event\Payment\PaymentCreated;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/** @psalm-suppress UnusedClass */
#[AsMessageHandler]
final readonly class LogOnPaymentCreatedHandler
{
    public function __construct(
        private LoggerInterface $logger,
    ) {}

    public function __invoke(PaymentCreated $event): void
    {
        $this->logger->info('Payment created', ['paymentId' => $event->paymentId]);
    }
}
