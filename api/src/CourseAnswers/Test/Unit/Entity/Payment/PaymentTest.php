<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Payment;

use App\CourseAnswers\Entity\Payment\Amount;
use App\CourseAnswers\Entity\Payment\Payment;
use App\CourseAnswers\Entity\Payment\PaymentId;
use App\CourseAnswers\Entity\Payment\PaymentStatus;
use App\CourseAnswers\Event\Payment\PaymentCreated;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class PaymentTest extends TestCase
{
    public function testPayment(): void
    {
        $payment = new Payment(
            $id = PaymentId::generate(),
            $email = 'email@test.ru',
            $orderId = 'ec9d23c1-bacf-45aa-a597-64edcb714b0e',
            $externalId = '3b96a7d0-88a4-43cd-aee2-88b4fa81b7ef',
            $status = PaymentStatus::PENDING,
            $amount = new Amount('100.00'),
        );

        self::assertEquals($id, $payment->getId());
        self::assertEquals($email, $payment->getEmail());
        self::assertEquals($orderId, $payment->getOrderId());
        self::assertEquals($externalId, $payment->getExternalId());
        self::assertEquals($status, $payment->getStatus());
        self::assertEquals($amount, $payment->getAmount());

        $messages = $payment->releaseEvents();
        self::assertCount(1, $messages);

        $message = end($messages);

        self::assertInstanceOf(PaymentCreated::class, $message);
        self::assertEquals($payment->getId()->getValue(), $message->paymentId);
        self::assertEquals($payment->getOrderId(), $message->orderId);
        self::assertEquals($payment->getEmail(), $message->email);
        self::assertEquals($payment->getAmount()->getValue(), $message->amount);
    }
}
