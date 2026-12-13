<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Service;

use App\CourseAnswers\Service\SlugGenerator\ProductSlugGenerator;
use DomainException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class ProductSlugGeneratorTest extends TestCase
{
    public function testSlug(): void
    {
        $productSlugGenerator = new ProductSlugGenerator();

        $slug = $productSlugGenerator->generate('продукт', 'ОТ123');

        self::assertEquals('produkt-ot123', $slug);
    }

    #[DataProvider('provideDifferentSlugsCases')]
    public function testDifferentSlugs(string $name, string $cipher, string $expected): void
    {
        $generator = new ProductSlugGenerator();
        self::assertEquals($expected, $generator->generate($name, $cipher));
    }

    public static function provideDifferentSlugsCases(): iterable
    {
        return [
            ['СИЗ', 'ЕИСОТ', 'siz-eisot'],
            ['СИЗ', 'ЕИСОТ..', 'siz-eisot'],
            ['Минстрой', 'МНСТР-00', 'minstroj-mnstr-00'],
        ];
    }

    public function testEmpty(): void
    {
        $productSlugGenerator = new ProductSlugGenerator();

        self::expectException(DomainException::class);
        $productSlugGenerator->generate('', '');
    }
}
