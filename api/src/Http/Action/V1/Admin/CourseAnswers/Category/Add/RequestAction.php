<?php

declare(strict_types=1);

namespace App\Http\Action\V1\Admin\CourseAnswers\Category\Add;

use App\CourseAnswers\Command\Category\Add\Command;
use App\CourseAnswers\Command\Category\Add\Handler;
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

    #[Route('/v1/admin/answers/categories', name: 'admin.answers.categories.add', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function __invoke(Request $request): Response
    {
        $body = $request->toArray();
        $name = $body['name'] ?? '';
        $description = $body['description'] ?? '';
        $parentId = $body['parentId'] ?? null;

        $command = new Command($name, $description, $parentId);

        $this->validator->validate($command);

        $this->handler->handle($command);

        return new JsonResponse(null, Response::HTTP_CREATED);
    }
}
