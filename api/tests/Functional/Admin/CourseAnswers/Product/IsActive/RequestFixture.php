<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\CourseAnswers\Product\IsActive;

use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class RequestFixture extends AbstractFixture
{
    public const string PRODUCT_ID_ACTIVE = 'b0cf090c-8f57-443b-ba21-0d88b94eaa1c';
    public const string COURSE_ID_ACTIVE = '4a51451f-2af8-45a4-9f1f-53eb87332da8';

    public const string PRODUCT_ID_INACTIVE = '82cf5107-b8be-4757-aa0d-80c42f8e1ec2';
    public const string COURSE_ID_INACTIVE = 'da120ad6-8673-4270-9137-005e34681950';

    public function load(ObjectManager $manager): void
    {
        $activeProduct = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ID_ACTIVE))
            ->withCourseId(self::COURSE_ID_ACTIVE)
            ->withCipher('ОТ 201.3')
            ->withSlug('123')
            ->active()
            ->build();

        $manager->persist($activeProduct);

        $inactiveProduct = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ID_INACTIVE))
            ->withCourseId(self::COURSE_ID_INACTIVE)
            ->withCipher('ОТ 301.3')
            ->withSlug('456')
            ->build();
        $manager->persist($inactiveProduct);

        $manager->flush();
    }
}
