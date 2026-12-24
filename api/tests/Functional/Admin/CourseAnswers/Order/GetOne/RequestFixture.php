<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\CourseAnswers\Order\GetOne;

use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderItem;
use App\CourseAnswers\Entity\Product\Amount;
use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Test\Builder\OrderBuilder;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

final class RequestFixture extends AbstractFixture implements DependentFixtureInterface
{
    public const string ORDER_ID = '2a733565-c927-41b1-80e3-aeed3d4398e1';
    public const string ORDER_NOT_FOUND_ID = '2ed628a1-7b2c-4679-809b-b7d711f1d110';
    public const string RECIPIENT_EMAIL = 'test@mail.ru';
    public const string PRODUCT_ID = 'b0cf090c-8f57-443b-ba21-0d88b94eaa1c';
    public const string PRODUCT_CIPHER = 'ОТ 201.1';
    public const string PRODUCT_FILEPATH = 'file/test.pdf';
    public const string PRODUCT_AMOUNT = '450.00';
    public const string COURSE_ID = 'd81b39f0-321c-40fa-9bbc-88b444839d93';

    public function load(ObjectManager $manager): void
    {
        $product = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ID))
            ->withCourseId(self::COURSE_ID)
            ->withFilePath(self::PRODUCT_FILEPATH)
            ->withAmount(new Amount(self::PRODUCT_AMOUNT))
            ->withCipher(self::PRODUCT_CIPHER)
            ->build();
        $manager->persist($product);

        $order = new OrderBuilder()
            ->withOrderId(new OrderId(self::ORDER_ID))
            ->withEmail(new Email(self::RECIPIENT_EMAIL))
            ->withOrderItems([new OrderItem(self::PRODUCT_ID, self::PRODUCT_AMOUNT)])
            ->build();

        $manager->persist($order);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            RoleFixture::class,
        ];
    }
}
