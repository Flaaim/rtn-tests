<?php

declare(strict_types=1);

namespace App\Course\Command\Course\RenderToFile;

use App\Course\Entity\Course\CourseId;
use App\Course\Entity\Course\CourseRepository;
use App\Course\Interfaces\ProductInterface;
use App\Infrastructure\Doctrine\Flusher;
use DomainException;

final readonly class Handler
{
    /** @psalm-suppress PossiblyUnusedMethod */
    public function __construct(
        private CourseRepository $courses,
        private ProductInterface $product,
        private Flusher $flusher,
    ) {}

    public function handle(Command $command): void
    {
        if ($this->product->isActive($command->courseId)) {
            throw new DomainException('Can not render to a file active product.');
        }

        $course = $this->courses->get(new CourseId($command->courseId));

        $course->renderToFile();

        $this->flusher->flush();
    }
}
