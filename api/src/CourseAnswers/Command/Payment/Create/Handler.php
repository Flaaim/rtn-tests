<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Payment\Create;

use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderRepository;
use App\CourseAnswers\Entity\Payment\Amount;
use App\CourseAnswers\Entity\Payment\Payment;
use App\CourseAnswers\Entity\Payment\PaymentId;
use App\CourseAnswers\Entity\Payment\PaymentRepository;
use App\CourseAnswers\Entity\Payment\PaymentStatus;
use App\Infrastructure\Doctrine\Flusher;
use App\Infrastructure\Payment\PaymentGatewayInterface;
use App\Infrastructure\Payment\PaymentType;
use DomainException;

final readonly class Handler
{
    public function __construct(
        private PaymentGatewayInterface $paymentGateway,
        private PaymentRepository $payments,
        private OrderRepository $orders,
        private Flusher $flusher
    ) {}

    public function handle(Command $command): array
    {
        $paymentId = PaymentId::generate();
        $orderId = $command->orderId;

        $order = $this->orders->get(new OrderId($orderId));
        if (!$order->getStatus()->isPending()) {
            throw new DomainException('Order status is not pending.');
        }

        $email = $order->getEmail()->getValue();
        $totalAmount = $order->getTotalAmount();

        if ($totalAmount <= 0) {
            throw new DomainException('Order total amount is zero.');
        }

        $totalAmount = number_format($totalAmount, 2, '.', '');

        $status = PaymentStatus::PENDING;

        $returnUrl = $this->appendQueryParameter(
            $command->returnUrl,
            'paymentId',
            $paymentId->getValue(),
        );

        $gatewayResult = $this->paymentGateway->createPayment(
            $email,
            $totalAmount,
            $returnUrl,
            ['payment_type' => PaymentType::ORDER->value, 'payment_description' => 'Оплата заказа'],
        );

        $payment = new Payment(
            $paymentId,
            $email,
            $orderId,
            $gatewayResult->externalId,
            $status,
            new Amount($totalAmount),
        );

        $this->payments->add($payment);

        $this->flusher->flush();

        return [
            'paymentId' => $payment->getId()->getValue(),
            'confirmationUrl' => $gatewayResult->confirmationUrl,
        ];
    }

    private function appendQueryParameter(string $url, string $key, string $value): string
    {
        $separator = str_contains($url, '?') ? '&' : '?';

        return $url . $separator . rawurlencode($key) . '=' . rawurlencode($value);
    }
}
