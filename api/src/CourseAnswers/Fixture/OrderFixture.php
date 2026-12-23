<?php

declare(strict_types=1);

namespace App\CourseAnswers\Fixture;

use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderItem;
use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Test\Builder\OrderBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class OrderFixture extends AbstractFixture
{
    public const string ORDER_ID = '2a733565-c927-41b1-80e3-aeed3d4398e1';

    public function load(ObjectManager $manager): void
    {
        $order = new OrderBuilder()
            ->withOrderId(new OrderId(self::ORDER_ID))
            ->withOrderItems([new OrderItem(ProductFixture::PRODUCT_ID, ProductFixture::PRODUCT_AMOUNT)])
            ->withEmail(new Email(RecipientFixture::RECIPIENT_EMAIL))
            ->build();
        $manager->persist($order);

        $manager->flush();
    }
}
