<?php

declare(strict_types=1);

namespace App\CourseAnswers\Event\Payment;

final readonly class PaymentCreated
{
    public function __construct(
        public string $paymentId,
        public string $orderId,
        public string $email,
        public string $amount,
    ) {}
}
