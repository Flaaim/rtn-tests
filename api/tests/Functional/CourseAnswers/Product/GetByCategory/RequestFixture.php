<?php

declare(strict_types=1);

namespace Tests\Functional\CourseAnswers\Product\GetByCategory;

use App\CourseAnswers\Entity\Product\Amount;
use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

final class RequestFixture extends AbstractFixture implements DependentFixtureInterface
{
    public const string PRODUCT_INACTIVE_ID = 'd3220f6a-e0a3-403d-96bb-157ea4cffce9';
    public const string PRODUCT_ACTIVE_ID = '9ce1d872-9ae2-48e0-a9ab-d5ec4379cd99';
    public const string PRODUCT_NAME = 'Оказание первой помощи';
    public const string PRODUCT_CIPHER = 'ОТ 201.1';
    public const string PRODUCT_FILEPATH = 'file/test.pdf';
    public const string PRODUCT_AMOUNT = '450.00';

    public function load(ObjectManager $manager): void
    {
        $activeProduct = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ACTIVE_ID))
            ->withName(self::PRODUCT_NAME)
            ->withCourseId('8eeb40ee-6175-43bd-bae0-973ccce225e0')
            ->withFilePath(self::PRODUCT_FILEPATH)
            ->withAmount(new Amount(self::PRODUCT_AMOUNT))
            ->withCipher(self::PRODUCT_CIPHER)
            ->withCategoryId(CategoryFixture::CATEGORY_ID)
            ->withSlug('active-product')
            ->active()
            ->build();
        $manager->persist($activeProduct);

        $inactiveProduct = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_INACTIVE_ID))
            ->withName(self::PRODUCT_NAME)
            ->withCourseId('297411ef-24bb-4b0c-97b2-edcf8085e8ba')
            ->withFilePath(self::PRODUCT_FILEPATH)
            ->withAmount(new Amount(self::PRODUCT_AMOUNT))
            ->withCipher(self::PRODUCT_CIPHER)
            ->withCategoryId(CategoryFixture::CATEGORY_ID)
            ->withSlug('inactive-product')
            ->build();
        $manager->persist($inactiveProduct);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixture::class,
        ];
    }
}
