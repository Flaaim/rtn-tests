<?php

declare(strict_types=1);

namespace App\Frontend;

use App\Course\Service\ImageOptimizer\ImageOptimizerInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/** @psalm-suppress UnusedClass */
final class ImageOptimizeTwigExtension extends AbstractExtension
{
    public function __construct(
        private readonly ImageOptimizerInterface $imageOptimizer,
    ) {}

    public function getFunctions(): array
    {
        return [
            new TwigFunction('image_optimize', [$this, 'optimize']),
        ];
    }

    public function optimize(string $imagePath, int $width, int $height): string
    {
        return $this->imageOptimizer->optimize($imagePath, $width, $height);
    }
}
