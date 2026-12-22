<?php

declare(strict_types=1);

namespace App\CourseAnswers\MessageHandlers\Product;

use App\CourseAnswers\Event\Product\ProductReRendered;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/** @psalm-suppress UnusedClass */
#[AsMessageHandler]
final readonly class LogOnProductReRenderedHandler
{
    public function __construct(
        private LoggerInterface $logger,
    ) {}

    public function __invoke(ProductReRendered $event): void
    {
        $this->logger->info('Product rerendered.', ['productId' => $event->productId, 'name' => $event->name]);
    }
}
