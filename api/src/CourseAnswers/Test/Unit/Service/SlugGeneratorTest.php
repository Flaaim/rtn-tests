<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Service;

use App\CourseAnswers\Service\SlugGenerator\SlugGeneratorByName;
use DomainException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class SlugGeneratorTest extends TestCase
{
    public function testSlugGenerator(): void
    {
        $generator = new SlugGeneratorByName();
        $slug = $generator->generate('Охрана труда');

        self::assertEquals('ohrana-truda', $slug);
    }

    #[DataProvider('provideDifferentSlugsCases')]
    public function testDifferentSlugs(string $slug, string $expected): void
    {
        $generator = new SlugGeneratorByName();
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
        $generator = new SlugGeneratorByName();

        self::expectException(DomainException::class);
        self::expectExceptionMessage('Cannot generate slug from the given name.');
        $generator->generate('');
    }
}
