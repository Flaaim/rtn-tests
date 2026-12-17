<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Product\Remove;

use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Entity\Product\ProductRepository;
use App\CourseAnswers\Service\Downloader\DirectoryCleanerInterface;
use App\Infrastructure\Doctrine\Flusher;
use App\SharedDomain\Filesystem\FileSystemPathInterface;
use DomainException;

final readonly class Handler
{
    public function __construct(
        private ProductRepository $products,
        private DirectoryCleanerInterface $cleaner,
        private FileSystemPathInterface $coursePath,
        private Flusher $flusher
    ) {}

    public function handle(Command $command): void
    {
        $product = $this->products->get(new ProductId($command->productId));

        if ($product->getStatus()->isActive()) {
            throw new DomainException('Can not remove active product.');
        }

        $productDir = $this->coursePath->getValue() . \DIRECTORY_SEPARATOR . $product->getCourseId();

        $this->cleaner->cleanDirectory($productDir);

        $this->products->remove($product);

        $this->flusher->flush();
    }
}
