<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Product\Send;

use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Entity\Product\ProductRepository;
use App\CourseAnswers\Service\ProductSender;
use App\SharedDomain\Filesystem\FileSystemPathInterface;
use Psr\Log\LoggerInterface;
use Throwable;

final readonly class Handler
{
    public function __construct(
        private ProductRepository $products,
        private FileSystemPathInterface $coursePath,
        private ProductSender $sender,
        private LoggerInterface $logger,
    ) {}

    public function handle(Command $command): void
    {
        $product = $this->products->get(new ProductId($command->productId));

        $filePath = $this->coursePath->getValue() . \DIRECTORY_SEPARATOR . $product->getFilePath();

        if (!file_exists($filePath)) {
            $this->logger->critical('File not found: ' . $filePath);
            return;
        }

        try {
            $this->sender->send(
                $command->email,
                [$filePath],
                $product->getCipher()
            );
        } catch (Throwable $throwable) {
            $this->logger->error('Failed to send product: ' . $throwable->getMessage(), [
                'exception' => $throwable,
                'email' => $command->email,
            ]);
        }
    }
}
