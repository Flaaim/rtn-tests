<?php

declare(strict_types=1);

namespace Tests\Functional\CourseAnswers\Payment\Confirm;

use App\CourseAnswers\Entity\Order\Order;
use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderItem;
use App\CourseAnswers\Entity\Product\Amount;
use App\CourseAnswers\Entity\Product\ProductId;
use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Test\Builder\ProductBuilder;
use DateTimeImmutable;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class ProductFixture extends AbstractFixture
{
    public const string PRODUCT_ID = 'b0cf090c-8f57-443b-ba21-0d88b94eaa1c';
    public const string COURSE_ID = 'd81b39f0-321c-40fa-9bbc-88b444839d93';
    public const string PRODUCT_CIPHER = 'ОТ 201.1';
    public const string PRODUCT_FILEPATH = 'file/test.pdf';
    public const string PRODUCT_AMOUNT = '450.00';
    public const string ORDER_ID = '2a733565-c927-41b1-80e3-aeed3d4398e1';
    public const string RECIPIENT_EMAIL = 'test@email.ru';

    public function load(ObjectManager $manager): void
    {
        $order = new Order(
            new OrderId(self::ORDER_ID),
            [new OrderItem(self::PRODUCT_ID, self::PRODUCT_AMOUNT)],
            new Email(self::RECIPIENT_EMAIL),
            new DateTimeImmutable(),
        );
        $manager->persist($order);

        $product = new ProductBuilder()
            ->withProductId(new ProductId(self::PRODUCT_ID))
            ->withCourseId(self::COURSE_ID)
            ->withFilePath(self::PRODUCT_FILEPATH)
            ->withAmount(new Amount(self::PRODUCT_AMOUNT))
            ->withCipher(self::PRODUCT_CIPHER)
            ->build();
        $manager->persist($product);

        $manager->flush();
    }
}
