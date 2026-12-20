<?php

declare(strict_types=1);

namespace App\Http\Action\V1\CourseAnswers\Category\GetTree;

use App\CourseAnswers\Query\Category\GetAll\QueryHandler;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RequestAction
{
    public function __construct(
        private QueryHandler $handler,
    ) {}

    #[Route('/v1/answers/categories', name: 'answers.categories.get.tree', methods: ['GET'])]
    public function __invoke(): Response
    {
        $result = $this->handler->handle();

        return new JsonResponse($result, Response::HTTP_OK);
    }
}
