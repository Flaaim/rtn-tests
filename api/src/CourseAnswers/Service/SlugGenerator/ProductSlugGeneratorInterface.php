<?php

declare(strict_types=1);

namespace App\CourseAnswers\Service\SlugGenerator;

interface ProductSlugGeneratorInterface
{
    public function generate(string $name, string $cipher): string;
}
