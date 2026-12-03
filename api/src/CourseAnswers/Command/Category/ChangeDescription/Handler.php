<?php

declare(strict_types=1);

namespace App\CourseAnswers\Command\Category\ChangeDescription;

use App\CourseAnswers\Entity\Category\CategoryId;
use App\CourseAnswers\Entity\Category\CategoryRepository;
use App\Infrastructure\Doctrine\Flusher;

final readonly class Handler
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private CategoryRepository $categories,
        private Flusher $flusher
    ) {}

    public function handle(Command $command): void
    {
        $category = $this->categories->getById(new CategoryId($command->id));

        $category->changeDescription($command->description);

        $this->flusher->flush();
    }
}
