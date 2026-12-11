<?php

declare(strict_types=1);

namespace App\Http\Action\V1\Admin\CourseAnswers\Category\GetOne;

use App\CourseAnswers\Query\Category\GetOne\Query;
use App\CourseAnswers\Query\Category\GetOne\QueryHandler;
use App\Infrastructure\Http\Validator\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final readonly class RequestAction
{
    public function __construct(
        private QueryHandler $handler,
        private Validator $validator
    ) {}

    #[Route(
        '/v1/admin/answers/categories/{id}',
        name: 'admin.answers.categories.get.one',
        requirements: ['id' => Requirement::UUID],
        methods: ['GET']
    )]
    #[IsGranted('ROLE_ADMIN')]
    public function __invoke(string $id): Response
    {
        $command = new Query($id);

        $this->validator->validate($command);

        $result = $this->handler->handle($command);

        return new JsonResponse($result, Response::HTTP_OK);
    }
}
