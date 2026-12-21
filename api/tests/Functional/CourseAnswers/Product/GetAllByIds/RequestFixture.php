<?php

declare(strict_types=1);

namespace Tests\Functional\CourseAnswers\Product\GetAllByIds;

use App\CourseAnswers\Entity\Product\Amount;
use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class RequestFixture extends AbstractFixture
{
    public const string PRODUCT_ID_ONE = 'b0cf090c-8f57-443b-ba21-0d88b94eaa1c';
    public const string PRODUCT_NAME_ONE = 'Оказание первой помощи';
    public const string PRODUCT_NAME_TWO = 'Работы на высоте';
    public const string PRODUCT_ID_TWO = 'b9be2492-8746-4588-bed7-a5e41e463055';
    public const array PRODUCT_IDS = ['b0cf090c-8f57-443b-ba21-0d88b94eaa1c', 'b9be2492-8746-4588-bed7-a5e41e463055'];

    public const string PRODUCT_FILEPATH = 'file/test.pdf';
    public const string PRODUCT_AMOUNT = '450.00';

    public function load(ObjectManager $manager): void
    {
        $oneProduct = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ID_ONE))
            ->withName(self::PRODUCT_NAME_ONE)
            ->withCourseId('9ff33b95-ca98-49d9-a07e-1866442bdd81')
            ->withFilePath(self::PRODUCT_FILEPATH)
            ->withAmount(new Amount(self::PRODUCT_AMOUNT))
            ->withCipher('ОТ 201.1')
            ->withSlug('product-slug-1')
            ->active()
            ->build();
        $manager->persist($oneProduct);

        $secondProduct = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ID_TWO))
            ->withName(self::PRODUCT_NAME_TWO)
            ->withCourseId('cbdb3df6-f3d8-44f7-917f-cc1b96262c9e')
            ->withFilePath(self::PRODUCT_FILEPATH)
            ->withAmount(new Amount(self::PRODUCT_AMOUNT))
            ->withCipher('ОТ 301.1')
            ->withSlug('product-slug-2')
            ->active()
            ->build();
        $manager->persist($secondProduct);

        $manager->flush();
    }
}
