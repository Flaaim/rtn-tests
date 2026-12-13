<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Product\Rename;

use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Entity\Product\ProductRepository;
use App\CourseAnswers\Service\SlugGenerator\ProductSlugGeneratorInterface;
use App\Infrastructure\Doctrine\Flusher;
use DomainException;

final readonly class Handler
{
    public function __construct(
        private ProductRepository $products,
        private ProductSlugGeneratorInterface $slugGenerator,
        private Flusher $flusher
    ) {}

    public function handle(Command $command): void
    {
        $newSlug = $this->slugGenerator->generate($command->name, $command->cipher);

        $currentProduct = $this->products->get(new ProductId($command->id));

        if ($this->products->hasBySlug($newSlug) && $currentProduct->getSlug() !== $newSlug) {
            throw new DomainException('Product with this slug already exists.');
        }

        $currentProduct->rename($command->name, $command->cipher, $newSlug);

        $this->flusher->flush();
    }
}
