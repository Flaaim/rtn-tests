<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Service;

use App\CourseAnswers\Service\SlugGenerator\CategorySlugGenerator;
use DomainException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class CategorySlugGeneratorTest extends TestCase
{
    public function testSlugGenerator(): void
    {
        $generator = new CategorySlugGenerator();
        $slug = $generator->generate('Охрана труда');

        self::assertEquals('ohrana-truda', $slug);
    }

    #[DataProvider('provideDifferentSlugsCases')]
    public function testDifferentSlugs(string $slug, string $expected): void
    {
        $generator = new CategorySlugGenerator();
        self::assertEquals($expected, $generator->generate($slug));
    }

    public static function provideDifferentSlugsCases(): iterable
    {
        return [
            ['ЕИСОТ', 'eisot'],
            ['ЕИСОТ..', 'eisot'],
        ];
    }

    public function testEmpty(): void
    {
        $generator = new CategorySlugGenerator();

        self::expectException(DomainException::class);
        self::expectExceptionMessage('Cannot generate slug from the given name.');
        $generator->generate('');
    }
}
