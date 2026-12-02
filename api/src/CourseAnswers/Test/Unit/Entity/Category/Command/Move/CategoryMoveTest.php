<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Category\Command\Move;

use App\CourseAnswers\Entity\Category\Category;
use App\CourseAnswers\Entity\Category\CategoryId;
use DomainException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class CategoryMoveTest extends TestCase
{
    public function testMove(): void
    {
        $cat = new Category(
            CategoryId::generate(),
            'name',
            'description',
            'name',
        );

        $parentCat = new Category(
            CategoryId::generate(),
            'parent',
            'parent',
            'parent',
        );

        $id = $parentCat->getId()->getValue();
        $cat->move($id);

        self::assertNotNull($cat->getParentId());
    }

    public function testParentItself(): void
    {
        $cat = new Category(
            CategoryId::generate(),
            'name',
            'description',
            'name',
        );
        $id = $cat->getId()->getValue();

        self::expectException(DomainException::class);
        self::expectExceptionMessage('Category cannot be a parent of itself.');
        $cat->move($id);
    }
}
