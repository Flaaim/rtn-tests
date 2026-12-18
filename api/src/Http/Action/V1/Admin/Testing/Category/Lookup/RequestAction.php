<?php

declare(strict_types=1);

namespace App\Http\Action\V1\Admin\Testing\Category\Lookup;

use App\Testing\Query\Category\GetLookup\QueryHandler;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final readonly class RequestAction
{
    public function __construct(
        private QueryHandler $handler,
    ) {}

    #[Route('/v1/admin/testing/categories/lookup', name: 'admin.testing.categories.lookup', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function __invoke(): Response
    {
        $result = $this->handler->handle();

        return new JsonResponse($result);
    }
}
