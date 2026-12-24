<?php

declare(strict_types=1);

namespace App\Http\Action\V1\CourseAnswers\Order\Create;

use App\CourseAnswers\Command\Order\Create\Command as CreateOrderCommand;
use App\CourseAnswers\Command\Order\Create\Handler as CreateOrderHandler;
use App\CourseAnswers\Command\Payment\Create\Command as CreatePaymentCommand;
use App\CourseAnswers\Command\Payment\Create\Handler as CreatePaymentHandler;
use App\Infrastructure\Http\Validator\Validator;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RequestAction
{
    public function __construct(
        private CreateOrderHandler $createOrderHandler,
        private CreatePaymentHandler $createPaymentHandler,
        private Validator $validator,
        private Security $security,
    ) {}

    #[Route('/v1/answers/orders', name: 'answers.orders.create', methods: ['POST'])]
    public function __invoke(Request $request): Response
    {
        $userId = $this->security->getUser()?->getUserIdentifier();
        $body = $request->toArray();
        $email = $body['email'] ?? '';
        $items = $body['items'] ?? [];
        $returnUrl = (string)($body['returnUrl'] ?? '');
        $orderId = Uuid::uuid4()->toString();

        $orderCommand = new CreateOrderCommand($orderId, $items, $email, $userId);
        $paymentCommand = new CreatePaymentCommand($orderId, $returnUrl);

        $this->validator->validate($orderCommand);
        $this->validator->validate($paymentCommand);

        $this->createOrderHandler->handle($orderCommand);
        $paymentResult = $this->createPaymentHandler->handle($paymentCommand);

        return new JsonResponse([
            'orderId' => $orderId,
            'paymentId' => $paymentResult['paymentId'],
            'confirmationUrl' => $paymentResult['confirmationUrl'],
        ], Response::HTTP_CREATED);
    }
}
