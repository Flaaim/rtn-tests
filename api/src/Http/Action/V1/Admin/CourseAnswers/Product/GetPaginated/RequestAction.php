<?php

declare(strict_types=1);

namespace App\Http\Action\V1\Admin\CourseAnswers\Product\GetPaginated;

use App\CourseAnswers\Query\Product\GetPaginated\Query;
use App\CourseAnswers\Query\Product\GetPaginated\QueryHandler;
use App\Infrastructure\Http\Validator\Validator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RequestAction
{
    public function __construct(
        private readonly QueryHandler $handler,
        private readonly Validator $validator,
    ) {}

    #[Route('/v1/admin/answers/products', name: 'admin.product.get.paginated', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function __invoke(Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 15);
        $search = $request->query->getString('search') ?: null;
        $categoryId = $request->query->getString('categoryId') ?: null;
        $status = $request->query->getString('status') ?: null;

        $onlyWithoutCategory = false;
        if ('none' === $categoryId) {
            $onlyWithoutCategory = true;
            $categoryId = null;
        }

        $query = new Query(
            $page,
            $limit,
            $search,
            $categoryId,
            $onlyWithoutCategory,
            $status
        );

        $this->validator->validate($query);

        $courses = $this->handler->handle($query);

        return new JsonResponse($courses, Response::HTTP_OK);
    }
}
