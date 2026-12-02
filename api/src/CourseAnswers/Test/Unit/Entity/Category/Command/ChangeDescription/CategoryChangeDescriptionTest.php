<?php

declare(strict_types=1);

namespace App\CourseAnswers\Test\Unit\Entity\Category\Command\ChangeDescription;

use App\CourseAnswers\Entity\Category\Category;
use App\CourseAnswers\Entity\Category\CategoryId;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class CategoryChangeDescriptionTest extends TestCase
{
    public function testChangeDescription(): void
    {
        $cat = new Category(
            CategoryId::generate(),
            'name',
            'description',
            'name',
        );

        $cat->changeDescription('newDescription');

        self::assertEquals('newDescription', $cat->getDescription());
    }
}
