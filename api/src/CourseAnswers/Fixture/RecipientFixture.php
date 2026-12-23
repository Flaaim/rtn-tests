<?php

declare(strict_types=1);

namespace App\CourseAnswers\Fixture;

use App\CourseAnswers\Entity\Recipient\Email;
use App\CourseAnswers\Entity\Recipient\RecipientId;
use App\CourseAnswers\Test\Builder\RecipientBuilder;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class RecipientFixture extends AbstractFixture
{
    public const string RECIPIENT_ID = '249fe90b-f617-4ef0-92e9-267a54958014';
    public const string RECIPIENT_EMAIL = 'test@mail.ru';

    public function load(ObjectManager $manager): void
    {
        $recipient = new RecipientBuilder()
            ->withEmail(new Email(self::RECIPIENT_EMAIL))
            ->withOrderId(OrderFixture::ORDER_ID)
            ->withRecipientId(new RecipientId(self::RECIPIENT_ID))
            ->sent()
            ->build();
        $manager->persist($recipient);

        $manager->flush();
    }
}
