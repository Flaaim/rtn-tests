<?php

declare(strict_types=1);

namespace App\CourseAnswers\MessageHandlers\Course;

use App\Course\Event\CourseRendered;
use App\CourseAnswers\Entity\Payment\Amount;
use App\CourseAnswers\Entity\Product\Product;
use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Entity\Product\ProductRepository;
use App\CourseAnswers\Service\SlugGenerator\ProductSlugGeneratorInterface;
use App\Infrastructure\Doctrine\Flusher;
use DateTimeImmutable;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/** @psalm-suppress UnusedClass */
#[AsMessageHandler]
final readonly class CourseRenderedHandler
{
    public function __construct(
        private ProductRepository $products,
        private Flusher $flusher,
        private ProductSlugGeneratorInterface $slugGenerator,
    ) {}

    public function __invoke(CourseRendered $event): void
    {
        $product = $this->products->findByCourseId($event->courseId);

        if (null !== $product) {
            $product->edit(
                $event->name,
                $event->cipher,
                new Amount($event->amount, 'RUB'),
                $event->filePath,
                $this->slugGenerator->generate($event->name, $event->cipher),
                new DateTimeImmutable()
            );
        } else {
            $product = new Product(
                ProductId::generate(),
                $event->name,
                $event->cipher,
                $event->courseId,
                new Amount($event->amount, 'RUB'),
                $event->filePath,
                $this->slugGenerator->generate($event->name, $event->cipher),
                new DateTimeImmutable(),
            );
            $this->products->add($product);
        }

        $this->flusher->flush();
    }
}
