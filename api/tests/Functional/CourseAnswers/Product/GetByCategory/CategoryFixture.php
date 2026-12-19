<?php

declare(strict_types=1);

namespace Tests\Functional\CourseAnswers\Product\GetByCategory;

use App\CourseAnswers\Entity\Category\Category;
use App\CourseAnswers\Entity\Category\CategoryId;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class CategoryFixture extends AbstractFixture
{
    public const string CATEGORY_ID = '753ac2cb-6f03-4c7d-a68c-f14646503c67';
    public const string CATEGORY_PARENT_ID = '1d655786-d282-4b08-ae39-257408dd7ed9';
    public const string CATEGORY_PARENT_SLUG = 'category-parent';
    public const string CATEGORY_SLUG = 'category-slug';
    public const string CATEGORY_NAME = 'Охрана труда';
    public const string CATEGORY_PARENT_NAME = 'Другое название';

    public function load(ObjectManager $manager): void
    {
        $parent = new Category(
            new CategoryId(self::CATEGORY_PARENT_ID),
            self::CATEGORY_PARENT_NAME,
            'Category description',
            self::CATEGORY_PARENT_SLUG,
        );
        $manager->persist($parent);

        $child = new Category(
            new CategoryId(self::CATEGORY_ID),
            self::CATEGORY_NAME,
            'Category description',
            self::CATEGORY_SLUG,
            $parent->getId()->getValue(),
        );
        $manager->persist($child);

        $manager->flush();
    }
}
