<?php

declare(strict_types=1);

namespace App\Course\Service\ImageOptimizer;

interface ImageOptimizerInterface
{
    public function optimize(string $imagePath, int $width, int $height): string;
}
