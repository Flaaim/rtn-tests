<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\CourseAnswers\Product\GetPaginated;

use App\CourseAnswers\Entity\Category\Category;
use App\CourseAnswers\Entity\Category\CategoryId;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;
use DomainException;
use Symfony\Component\String\Slugger\AsciiSlugger;

final class CategoryFixture extends AbstractFixture
{
    public const string CATEGORY_ID = '57b1bc3b-c64e-4a66-ae38-8837ed8d3df7';
    public const string CATEGORY_NAME = 'Охрана труда';

    public function load(ObjectManager $manager): void
    {
        $category = new Category(
            new CategoryId(self::CATEGORY_ID),
            self::CATEGORY_NAME,
            'Category description',
            $this->generateSlug(self::CATEGORY_NAME),
        );
        $manager->persist($category);

        $manager->flush();
    }

    private function generateSlug(string $value): string
    {
        $slugger = new AsciiSlugger();

        $slug = $slugger->slug($value)->lower()->toString();

        if ('' === $slug) {
            throw new DomainException('Cannot generate slug from the given name.');
        }

        return $slug;
    }
}
