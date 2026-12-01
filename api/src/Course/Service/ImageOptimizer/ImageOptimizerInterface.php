<?php

declare(strict_types=1);

namespace App\Course\Service\ImageOptimizer;

interface ImageOptimizerInterface
{
    public function optimize(array $questions): void;
}
