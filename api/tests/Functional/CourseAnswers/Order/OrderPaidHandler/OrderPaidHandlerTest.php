<?php

declare(strict_types=1);

namespace Tests\Functional\CourseAnswers\Order\OrderPaidHandler;

use App\CourseAnswers\Entity\Order\OrderRepository;
use App\CourseAnswers\Entity\Recipient\RecipientId;
use App\CourseAnswers\Entity\Recipient\RecipientRepository;
use App\CourseAnswers\Event\Order\OrderPaid;
use App\CourseAnswers\Event\Recipient\RecipientCreated;
use App\CourseAnswers\MessageHandlers\Order\OrderPaidHandler;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;
use Tests\Functional\FixturesLoader;

final class OrderPaidHandlerTest extends KernelTestCase
{
    private readonly ContainerInterface $container;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->container = self::getContainer();

        $fixtureLoader = new FixturesLoader($this->container);
        $fixtureLoader->loadFixtures([RequestFixture::class]);
    }

    public function testSuccess(): void
    {
        /** @var InMemoryTransport $transport */
        $transport = $this->container->get('messenger.transport.async_outbox');
        $transport->reset();

        $handler = $this->container->get(OrderPaidHandler::class);
        $event = new OrderPaid(
            RequestFixture::ORDER_ID,
            RequestFixture::RECIPIENT_EMAIL
        );

        $handler($event);


        self::assertCount(1, $transport->getSent());
        $message = $transport->getSent()[0]->getMessage();

        self::assertInstanceOf(RecipientCreated::class, $message);

        self::assertEquals(RequestFixture::ORDER_ID, $message->orderId);
        self::assertEquals(RequestFixture::RECIPIENT_EMAIL, $message->email);
        self::assertNotNull($message->recipientId);

    }


}
