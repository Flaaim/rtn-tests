<?php

declare(strict_types=1);

namespace App\Http\Action\V1\Admin\CourseAnswers\Product\ChangeCategory;

use App\CourseAnswers\Command\Product\ChangeCategory\Command;
use App\CourseAnswers\Command\Product\ChangeCategory\Handler;
use App\Infrastructure\Http\Validator\Validator;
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

    #[Route('/v1/admin/answers/products/{id}/change-category', name: 'admin.product.change.category', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function __invoke(Request $request, string $id): Response
    {
        $body = $request->toArray();

        $categoryId = (string)($body['categoryId'] ?? '');

        $command = new Command($id, $categoryId);

        $this->validator->validate($command);

        $this->handler->handle($command);

        return new Response(null, Response::HTTP_NO_CONTENT);
    }
}
