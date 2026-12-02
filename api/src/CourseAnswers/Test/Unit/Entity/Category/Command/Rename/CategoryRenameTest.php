<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Category\Command\Rename;

use App\CourseAnswers\Entity\Category\Category;
use App\CourseAnswers\Entity\Category\CategoryId;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class CategoryRenameTest extends TestCase
{
    public function testRename(): void
    {
        $cat = new Category(
            CategoryId::generate(),
            'name',
            'description',
            'name',
        );

        $cat->rename('newName', 'newSlug');

        self::assertEquals('newName', $cat->getName());
        self::assertEquals('newSlug', $cat->getSlug());
    }
}
