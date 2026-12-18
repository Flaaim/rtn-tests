<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\CourseAnswers\Product\ChangeCategory;

use App\Auth\Entity\User\Email;
use App\Auth\Entity\User\Role;
use App\Auth\Test\Builder\UserBuilder;
use App\CourseAnswers\Entity\Product\Amount;
use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class RequestFixture extends AbstractFixture
{
    public const string PRODUCT_ID = 'b0cf090c-8f57-443b-ba21-0d88b94eaa1c';
    public const string PRODUCT_ACTIVE_ID = 'd3220f6a-e0a3-403d-96bb-157ea4cffce9';
    public const string COURSE_ID = 'd81b39f0-321c-40fa-9bbc-88b444839d93';
    public const string PRODUCT_CIPHER = 'ОТ 201.1';
    public const string PRODUCT_FILEPATH = 'file/test.pdf';
    public const string PRODUCT_AMOUNT = '450.00';
    public const string CATEGORY_ID = '13849dd1-6385-4ddb-8c8f-a7212aa835c7';
    public const string NEW_CATEGORY_ID = 'e5c497e7-7087-4fc4-827c-a1a427ae09ec';

    public const string ADMIN_EMAIL = 'admin@mail.ru';
    public const string ADMIN_PASSWORD = 'admin';

    public const string USER_EMAIL = 'user@mail.ru';
    public const string USER_PASSWORD = 'user';

    public const string PRODUCT_NOT_FOUND_ID = '4b004d3c-6d5a-4ad5-9d26-969abf3afe65';

    public function load(ObjectManager $manager): void
    {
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

        $product = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ID))
            ->withCourseId(self::COURSE_ID)
            ->withFilePath(self::PRODUCT_FILEPATH)
            ->withAmount(new Amount(self::PRODUCT_AMOUNT))
            ->withCipher(self::PRODUCT_CIPHER)
            ->withCategoryId(self::CATEGORY_ID)
            ->build();
        $manager->persist($product);

        $activeProduct = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ACTIVE_ID))
            ->withName('Активный продукт')
            ->withCourseId('76001a7a-a4f8-4866-aba8-1ae216f5c7dd')
            ->withAmount(new Amount(self::PRODUCT_AMOUNT))
            ->withCipher('ОТ 203.1')
            ->withSlug('active-product')
            ->active()
            ->build();
        $manager->persist($activeProduct);

        $manager->flush();
    }
}
