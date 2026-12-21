<?php

declare(strict_types=1);

namespace App\Infrastructure\Payment\Webhook;

use App\CourseAnswers\Command\Payment\Confirm\Command as ConfirmOrderCommand;
use App\CourseAnswers\Command\Payment\Fail\Command as FailOrderCommand;
use App\Subscription\Command\ConfirmPayment\Command as ConfirmSubscriptionCommand;
use App\Subscription\Command\FailPayment\Command as FailSubscriptionCommand;

final class WebhookCommandFactory
{
    public function create(string $paymentType, string $event, string $externalId): ?object
    {
        return match ([$paymentType, $event]) {
            ['subscription', 'payment.succeeded'],
            ['subscription', 'payment.waiting_for_capture'] => new ConfirmSubscriptionCommand($externalId),

            ['subscription', 'payment.canceled']  => new FailSubscriptionCommand($externalId),

            ['order', 'payment.succeeded'],
            ['order', 'payment.waiting_for_capture'] => new ConfirmOrderCommand($externalId),
            ['order', 'payment.canceled']       => new FailOrderCommand($externalId),
            default => null,
        };
    }
}
