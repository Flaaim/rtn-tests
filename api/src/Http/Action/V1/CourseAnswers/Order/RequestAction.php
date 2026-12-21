<?php

declare(strict_types=1);

namespace App\Http\Action\V1\CourseAnswers\Order;

use App\CourseAnswers\Command\Order\Create\Command;
use App\CourseAnswers\Command\Order\Create\Handler;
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
        private Handler $handler,
        private Validator $validator,
        private Security $security,
    ) {}

    #[Route('/v1/answers/orders', name: 'answers.orders.create', methods: ['POST'])]
    public function __invoke(Request $request): Response
    {
        $userId = $this->security?->getUser();

        $body = $request->toArray();
        $email = $body['email'] ?? '';
        $items = $body['items'] ?? [];
        $orderId = Uuid::uuid4()->toString();

        $command = new Command($orderId, $items, $email, $userId);

        $this->validator->validate($command);

        $this->handler->handle($command);

        return new JsonResponse(['orderId' => $orderId], Response::HTTP_CREATED);
    }
}
