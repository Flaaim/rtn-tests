<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Category\Rename;

use App\CourseAnswers\Entity\Category\CategoryId;
use App\CourseAnswers\Entity\Category\CategoryRepository;
use App\CourseAnswers\Service\SlugGenerator\CategorySlugGeneratorInterface;
use App\Infrastructure\Doctrine\Flusher;
use DomainException;

final readonly class Handler
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private CategoryRepository $categories,
        private CategorySlugGeneratorInterface $slugGenerator,
        private Flusher $flusher
    ) {}

    public function handle(Command $command): void
    {
        $newSlug = $this->slugGenerator->generate($command->name);

        $currentCategory = $this->categories->getById(new CategoryId($command->id));

        if ($this->categories->hasBySlug($newSlug) && $currentCategory->getSlug() !== $newSlug) {
            throw new DomainException('Category with this slug already exists.');
        }

        $currentCategory->rename($command->name, $newSlug);

        $this->flusher->flush();
    }
}
