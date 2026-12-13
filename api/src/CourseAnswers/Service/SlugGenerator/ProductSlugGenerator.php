<?php

declare(strict_types=1);

namespace App\CourseAnswers\Service\SlugGenerator;

use DomainException;
use Symfony\Component\String\Slugger\AsciiSlugger;

final class ProductSlugGenerator implements ProductSlugGeneratorInterface
{
    public function generate(string $name, string $cipher): string
    {
        $slugger = new AsciiSlugger();

        $nameSlug = $slugger->slug($name)->lower()->toString();

        $cipherSlug = preg_replace('/\..*/', '', $cipher);

        if (null === $cipherSlug) {
            throw new DomainException('Cipher slug cannot be null');
        }

        $cipherSlug = $slugger->slug($cipherSlug)->lower()->toString();

        if ('' === $cipherSlug || '' === $nameSlug) {
            throw new DomainException('Cannot generate slug from the given cipher.');
        }

        return $nameSlug . '-' . $cipherSlug;
    }
}
