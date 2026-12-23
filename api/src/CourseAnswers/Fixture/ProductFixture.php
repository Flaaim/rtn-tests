<?php

declare(strict_types=1);

namespace App\CourseAnswers\Fixture;

use App\CourseAnswers\Entity\Product\Amount;
use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class ProductFixture extends AbstractFixture
{
    public const string PRODUCT_ID = '57b1bc3b-c64e-4a66-ae38-8837ed8d3df7';
    public const string PRODUCT_NAME = 'Пожароопасные работы';
    public const string PRODUCT_CIPHER = 'ЕИСОТ 505.2';
    public const string PRODUCT_AMOUNT = '500.00';

    public function load(ObjectManager $manager): void
    {
        $product = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ID))
            ->withCipher(self::PRODUCT_CIPHER)
            ->withName(self::PRODUCT_NAME)
            ->withAmount(new Amount(self::PRODUCT_AMOUNT))
            ->withCategoryId(CategoryFixture::CHILD_CATEGORY_ID)
            ->withCourseId('99e6405b-e165-4d3d-a0cc-3c78e34d1b38')
            ->active()
            ->build();
        $manager->persist($product);

        $manager->flush();
    }
}
