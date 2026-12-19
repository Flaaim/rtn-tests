<?php

declare(strict_types=1);

namespace App\Http\Action\V1\CourseAnswers\Product\GetBySlug;

use App\CourseAnswers\Query\Product\GetBySlug\Query;
use App\CourseAnswers\Query\Product\GetBySlug\QueryHandler;
use App\Infrastructure\Http\Validator\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final readonly class RequestAction
{
    public function __construct(
        private QueryHandler $handler,
        private Validator $validator
    ) {}

    #[Route('/v1/answers/products/{slug}', name: 'answers.products.getBySlug', methods: ['GET'])]
    public function __invoke(string $slug): Response
    {
        $query = new Query($slug);

        $this->validator->validate($query);

        $result = $this->handler->handle($query);

        return new JsonResponse($result, Response::HTTP_OK);
    }
}
