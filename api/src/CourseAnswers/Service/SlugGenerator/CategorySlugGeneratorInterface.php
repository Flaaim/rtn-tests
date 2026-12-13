<?php

declare(strict_types=1);

namespace App\CourseAnswers\Service\SlugGenerator;

interface CategorySlugGeneratorInterface
{
    public function generate(string $value): string;
}
