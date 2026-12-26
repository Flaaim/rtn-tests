<?php

declare(strict_types=1);

namespace Tests\Functional\CourseAnswers\Order\OrderPaidHandler;

use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Test\Builder\OrderBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class RequestFixture extends AbstractFixture
{
    public const string ORDER_ID = '78675e92-b75d-41ea-82c5-d3aeaec15d76';
    public const string RECIPIENT_EMAIL = 'test@email.ru';

    public function load(ObjectManager $manager): void
    {
        $order = new OrderBuilder()
            ->withOrderId(new OrderId(self::ORDER_ID))
            ->withEmail(new Email(self::RECIPIENT_EMAIL))
            ->paid()
            ->build();

        $manager->persist($order);

        $manager->flush();
    }
}
