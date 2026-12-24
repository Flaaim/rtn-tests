<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\CourseAnswers\Order\GetOne;

use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Test\Builder\OrderBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

final class RequestFixture extends AbstractFixture implements DependentFixtureInterface
{
    public const string ORDER_ID = '2a733565-c927-41b1-80e3-aeed3d4398e1';
    public const string ORDER_NOT_FOUND_ID = '2ed628a1-7b2c-4679-809b-b7d711f1d110';
    public const string RECIPIENT_EMAIL = 'test@mail.ru';

    public function load(ObjectManager $manager): void
    {
        $order = new OrderBuilder()
            ->withOrderId(new OrderId(self::ORDER_ID))
            ->withEmail(new Email(self::RECIPIENT_EMAIL))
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
