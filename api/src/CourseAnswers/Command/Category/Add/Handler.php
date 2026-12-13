<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Category\Add;

use App\CourseAnswers\Entity\Category\Category;
use App\CourseAnswers\Entity\Category\CategoryId;
use App\CourseAnswers\Entity\Category\CategoryRepository;
use App\CourseAnswers\Service\SlugGenerator\CategorySlugGeneratorInterface;
use App\Infrastructure\Doctrine\Flusher;
use DomainException;

final readonly class Handler
{
    public function __construct(
        private CategoryRepository $categories,
        private CategorySlugGeneratorInterface $slugGenerator,
        private Flusher $flusher
    ) {}

    public function handle(Command $command): void
    {
        $slug = $this->slugGenerator->generate($command->name);
        if ($this->categories->hasBySlug($slug)) {
            throw new DomainException("Category with slug {$slug} already exists.");
        }

        $parentCategory = null;
        if (null !== $command->parentId) {
            $parentCategory = $this->categories->getById(new CategoryId($command->parentId));
        }

        $category = new Category(
            CategoryId::generate(),
            $command->name,
            $command->description,
            $slug,
            $parentCategory?->getId()->getValue(),
        );

        $this->categories->add($category);

        $this->flusher->flush();
    }
}
