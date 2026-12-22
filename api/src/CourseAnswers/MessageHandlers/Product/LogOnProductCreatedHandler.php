<?php

declare(strict_types=1);

namespace App\CourseAnswers\MessageHandlers\Product;

use App\CourseAnswers\Event\Product\ProductCreated;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/** @psalm-suppress UnusedClass */
#[AsMessageHandler]
final readonly class LogOnProductCreatedHandler
{
    public function __construct(
        private LoggerInterface $logger,
    ) {}

    public function __invoke(ProductCreated $event): void
    {
        $this->logger->info('Product created.', ['productId' => $event->productId, 'name' => $event->name]);
    }
}
