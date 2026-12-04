<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Category\Remove;

use App\CourseAnswers\Entity\Category\CategoryId;
use App\CourseAnswers\Entity\Category\CategoryRepository;
use App\CourseAnswers\Entity\Product\ProductRepository;
use App\Infrastructure\Doctrine\Flusher;
use DomainException;

final readonly class Handler
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private CategoryRepository $categories,
        private ProductRepository $products,
        private Flusher $flusher
    ) {}

    public function handle(Command $command): void
    {
        $category = $this->categories->getById(new CategoryId($command->id));

        if ($this->categories->hasChildren($category->getId()->getValue())) {
            throw new DomainException('Невозможно удалить категорию: она содержит подкатегории.');
        }

        if ($this->products->hasByCategoryId($category->getId()->getValue())) {
            throw new DomainException('Невозможно удалить категорию: к ней привязаны продукты.');
        }
        $this->categories->remove($category);

        $this->flusher->flush();
    }
}
