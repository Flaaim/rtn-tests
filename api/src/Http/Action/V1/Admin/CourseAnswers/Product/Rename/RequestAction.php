<?php

declare(strict_types=1);

namespace App\Http\Action\V1\Admin\CourseAnswers\Product\Rename;

use App\CourseAnswers\Command\Product\Rename\Command;
use App\CourseAnswers\Command\Product\Rename\Handler;
use App\Infrastructure\Http\Validator\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final readonly class RequestAction
{
    public function __construct(
        private Handler $handler,
        private Validator $validator
    ) {}

    #[Route('/v1/admin/answers/products/{id}/rename', name: 'admin.products.rename', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function __invoke(string $id, Request $request): Response
    {
        $body = $request->toArray();
        $name = (string)($body['name'] ?? '');
        $cipher = (string)($body['cipher'] ?? '');

        $command = new Command($id, $name, $cipher);

        $this->validator->validate($command);

        $this->handler->handle($command);

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
