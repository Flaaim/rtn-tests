<?php

declare(strict_types=1);

namespace App\CourseAnswers\Fixture;

use App\CourseAnswers\Entity\Category\Category;
use App\CourseAnswers\Entity\Category\CategoryId;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class CategoryFixture extends AbstractFixture
{
    public const string CHILD_CATEGORY_ID = '54401337-7133-4fbc-b74e-dbce507d4490';

    public function load(ObjectManager $manager): void
    {
        $parentCategory = new Category(
            new CategoryId('89ce3363-07f5-4d2a-8a21-ae2d0b3cdedd'),
            'Охрана труда',
            'Охрана труда категория',
            'ohrana-truda',
        );
        $manager->persist($parentCategory);

        $childCategory = new Category(
            new CategoryId(self::CHILD_CATEGORY_ID),
            'Работы на высоте',
            'Работы на высоте описание',
            'raboty-na-vysote',
            $parentCategory->getId()->getValue()
        );
        $manager->persist($childCategory);

        $manager->flush();
    }
}
