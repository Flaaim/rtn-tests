<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\Course\Course\RenderToFile;

use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class ProductFixture extends AbstractFixture
{
    public const string PRODUCT_ID_ACTIVE = 'b0cf090c-8f57-443b-ba21-0d88b94eaa1c';

    public function load(ObjectManager $manager): void
    {
        $activeProduct = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ID_ACTIVE))
            ->withCourseId(RequestFixture::COURSE_ID_ACTIVE)
            ->withCipher('ОТ 201.3')
            ->withSlug('123')
            ->active()
            ->build();

        $manager->persist($activeProduct);

        $manager->flush();
    }
}
