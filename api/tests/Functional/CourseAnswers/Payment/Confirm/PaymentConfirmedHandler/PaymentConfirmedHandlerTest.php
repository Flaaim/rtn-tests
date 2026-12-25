<?php

declare(strict_types=1);

namespace Tests\Functional\CourseAnswers\Payment\Confirm\PaymentConfirmedHandler;

use App\CourseAnswers\Entity\Order\OrderId;
use App\CourseAnswers\Entity\Order\OrderRepository;
use App\CourseAnswers\Event\Order\OrderPaid;
use App\CourseAnswers\Event\Payment\PaymentConfirmed;
use App\CourseAnswers\MessageHandlers\PaymentConfirmedHandler;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;
use Tests\Functional\FixturesLoader;

/**
 * @internal
 * @coversNothing
 */
final class PaymentConfirmedHandlerTest extends KernelTestCase
{
    private readonly ContainerInterface $container;
    private readonly OrderRepository $orders;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->container = self::getContainer();

        /** @var EntityManagerInterface $em */
        $em = $this->container->get(EntityManagerInterface::class);
        $this->orders = new OrderRepository($em);

        $fixtureLoader = new FixturesLoader($this->container);
        $fixtureLoader->loadFixtures([RequestFixture::class]);
    }

    public function testSuccess(): void
    {
        /** @var InMemoryTransport $transport */
        $transport = $this->container->get('messenger.transport.async_outbox');
        $transport->reset();

        $handler = $this->container->get(PaymentConfirmedHandler::class);
        $event = new PaymentConfirmed(
            RequestFixture::RECIPIENT_EMAIL,
            RequestFixture::ORDER_ID
        );
        $handler($event);

        $order = $this->orders->get(new OrderId(RequestFixture::ORDER_ID));

        self::assertTrue($order->getStatus()->isPaid());

        self::assertCount(1, $transport->getSent());
        $message = $transport->getSent()[0]->getMessage();

        self::assertInstanceOf(OrderPaid::class, $message);
        self::assertEquals(RequestFixture::ORDER_ID, $message->orderId);
        self::assertEquals(RequestFixture::RECIPIENT_EMAIL, $message->email);
    }
}
