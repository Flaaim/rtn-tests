<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\CourseAnswers\Product\Activate;

use App\Auth\Entity\User\Email;
use App\Auth\Entity\User\Role;
use App\Auth\Test\Builder\UserBuilder;
use App\CourseAnswers\Entity\Product\Amount;
use App\CourseAnswers\Entity\Product\Product;
use App\CourseAnswers\Entity\Product\ProductId;
use DateTimeImmutable;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class RequestFixture extends AbstractFixture
{
    public const string PRODUCT_WITHOUT_AMOUNT_ID = 'b0cf090c-8f57-443b-ba21-0d88b94eaa1c';
    public const string PRODUCT_WITHOUT_CATEGORY_ID = '9f08c623-028f-47f2-bf8e-c07dc7ac3ac3';
    public const string PRODUCT_ID = 'ac674cc6-23d0-4d98-be8f-fc7a08ba2e5d';
    public const string PRODUCT_NOT_FOUND_ID = '76001a7a-a4f8-4866-aba8-1ae216f5c7dd';

    public const string CATEGORY_ID = 'da120ad6-8673-4270-9137-005e34681950';
    public const string PRODUCT_NAME = 'Оказание первой помощи';
    public const string PRODUCT_FILEPATH = 'file/test.pdf';
    public const string PRODUCT_AMOUNT = '450.00';

    public const string ADMIN_EMAIL = 'admin@mail.ru';
    public const string ADMIN_PASSWORD = 'admin';

    public const string USER_EMAIL = 'user@mail.ru';
    public const string USER_PASSWORD = 'user';

    public function load(ObjectManager $manager): void
    {
        $productWithOutAmount = new Product(
            productId: new ProductId(self::PRODUCT_WITHOUT_AMOUNT_ID),
            name: self::PRODUCT_NAME,
            cipher: 'ОТ 201.1',
            courseId: '569df3f3-cded-46d7-9889-deeebab6d561',
            filePath: self::PRODUCT_FILEPATH,
            slug: 'product-without-amount',
            addedAt: new DateTimeImmutable(),
            categoryId: self::CATEGORY_ID,
        );
        $manager->persist($productWithOutAmount);

        $product = new Product(
            productId: new ProductId(self::PRODUCT_ID),
            name: self::PRODUCT_NAME,
            cipher: 'ОТ 202.1',
            courseId: 'ed42b363-22ed-4aed-bfbb-e19c144d9696',
            filePath: self::PRODUCT_FILEPATH,
            slug: 'product',
            addedAt: new DateTimeImmutable(),
            amount: new Amount(self::PRODUCT_AMOUNT),
            categoryId: self::CATEGORY_ID,
        );
        $manager->persist($product);

        $productWithOutCategory = new Product(
            productId: new ProductId(self::PRODUCT_WITHOUT_CATEGORY_ID),
            name: self::PRODUCT_NAME,
            cipher: 'ОТ 203.1',
            courseId: '15505646-c9c2-4044-98bf-9d46a76409c2',
            filePath: self::PRODUCT_FILEPATH,
            slug: 'product-without-category',
            addedAt: new DateTimeImmutable(),
            amount: new Amount(self::PRODUCT_AMOUNT),
        );
        $manager->persist($productWithOutCategory);

        $admin = new UserBuilder()
            ->withEmail(new Email(self::ADMIN_EMAIL))
            ->withPassword(self::ADMIN_PASSWORD)
            ->withRole(Role::admin())
            ->active()
            ->build();
        $manager->persist($admin);

        $user = new UserBuilder()
            ->withEmail(new Email(self::USER_EMAIL))
            ->withPassword(self::USER_PASSWORD)
            ->active()
            ->build();
        $manager->persist($user);

        $manager->flush();
    }
}
